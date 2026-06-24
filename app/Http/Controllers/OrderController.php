<?php

namespace App\Http\Controllers;

use App\Mail\OrderFinish;
use App\Mail\PaymentGenerate;
use App\Models\Order;
use App\Models\OrderImage;
use App\Models\Payment;
use App\Models\Plan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;


class OrderController extends Controller
{
    public function index(): View
    {
        $plans = Plan::all();
        return view('home', compact('plans'));
    }

    public function create(string $plan_id): View|RedirectResponse
    {
        $plan = Plan::where('plan_id', $plan_id)->first();
        if (!$plan) {
            return abort(404, 'Plan not found');
        }
        return view('create', compact('plan'));
    }
    
    public function store(Request $request)
    {
        try {
            $request->validate(
                [
                    'customer_name' => 'required|string|max:255',
                    'plan_id' => 'required|string|max:255',
                    'email' => 'required|email|max:255',
                    'phone' => 'required|string|max:20',
                    'address' => 'required|string|max:255',
                    'number' => 'required|string|max:10',
                    'images' => 'required|array|min:1',
                    'images.*' => 'required|image|mimes:jpeg,png,jpg,webp',
                    'notes' => 'nullable|string|max:1000',  
                ]
            );
            $plan = Plan::where('plan_id', $request->plan_id)->first();
            if (!$plan) {
                return back()->withErrors(['error' => 'Invalid plan selected'])->withInput();
            }
            DB::beginTransaction();

            //VERIFICAR SE EXISTE PEDIDO PENDENTE PARA O MESMO EMAIL E PLANO
            
            $existingOrder = Order::where('email', $request->email)->where('plan_id', $request->plan_id)->where('status', 'pending')->first();
            if ($existingOrder) {
                $existingPayment = Payment::where('order_id', $existingOrder->id)->first();
                if ($existingPayment) {
                    return view('payment', [
                        'payment' => json_decode($existingPayment->payload, true),
                        'order' => $existingOrder,
                        'error' => 'Já existe um pedido pendente para este email e plano. Por favor, finalize o pagamento do pedido existente ou aguarde a expiração do mesmo para criar um novo pedido.',
                    ]);
                }
            }

            //CRIA O PEDIDO
            $completeAddress = $request->address.', '.$request->number;
            $order = Order::create([
                'document' => $request->document,
                'unique_id' => (string) Str::uuid(), 
                'customer_name' => $request->customer_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $completeAddress,
                'plan_id' => $request->plan_id,
                'status' => 'pending',
                'notes' => $request->notes,
            ]);

            //SALVA AS IMAGENS DO PEDIDO
            
            $images = [];
            foreach ($request->file('images') as $image) {
                $pathName = $image->hashName();
                $path = $image->storeAs('orders', $pathName, 'public');
                OrderImage::create([
                    'order_id' => $order->id,
                    'file_name' => $pathName,
                    'file_path' => $path,
                    'mime_type' => $image->getClientMimeType(),
                    'file_size' => $image->getSize(),
                ]);
                $images[] = $path;
            }
            DB::commit();

            //PROCESSA O PAGAMENTO

            $payment = $this->proccessPayment($order);
            if(!$payment || !isset($payment['id'])) {
                throw new \Exception('Failed to process payment');
            }
            Payment::create([
                'order_id' => $order->id,
                'cakto_payment_id' => $payment['id'] ?? null,
                'cakto_ref_id' => $payment['refId'] ?? null,
                'product_id' => $payment['product']['id'] ?? null,
                'payment_method' => $payment['paymentMethod'] ?? 'pix',
                'amount' => $payment['amount'] ?? 0,
                'status' => $payment['status'] ?? 'waiting_payment',
                'pix_code' => $payment['pix']['qrCode'] ?? null,
                'payload' => json_encode($payment),
            ]);
            return view('payment', compact('payment', 'order'));
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to create order: ' . $th->getMessage()], 500);
        }
    }

    public function proccessPayment(Order $order)
    {
        try {
            //VERIFICA SE O TOKEN ESTÁ EM CACHE, SE NÃO ESTIVER, SOLICITA UM NOVO TOKEN E ARMAZENA NO CACHE COM O TEMPO DE EXPIRAÇÃO RETORNADO PELA API
            $cakto_access_token = Cache::get('cakto_access_token');
            if (!$cakto_access_token) {
                $data = $this->getCaktoAccessToken();
                if (!isset($data['access_token']) || !isset($data['expires_in'])) {
                    Log::error('Invalid Cakto token response', ['response' => $data]);
                    return response()->json(['error' => 'Failed to get access token'], 500);
                }
                Cache::put('cakto_access_token', $data['access_token'], $data['expires_in']);
                $cakto_access_token = $data['access_token'];
            }

            //CRIA O PAGAMENTO NA CAKTO

            $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $cakto_access_token,
                    'X-Idempotency-Key' => (string) $order->unique_id,
                ])
                ->post('https://api.cakto.com.br/public_api/payments/', [
                    // 'productId' => 'ccdd6b9f-5070-4054-924f-28839feaf7e0',
                    'paymentMethod' => 'pix',

                    'customer' => [
                        'name' => $order->customer_name,
                        'email' => $order->email,
                        'phone' => $order->phone,
                        'fingerprint' => 'fp_2f8c1e5e-1aa8-4d4d-b9d4-19f7e5e0e1ab',
                        'docType' => 'cpf',
                        'docNumber' => $order->document,
                    ],

                    'items' => [
                        [
                            'offerId' => $order->plan_id,
                            'quantity' => 1,
                            'offerType' => 'main',
                        ]
                    ],

                    'pixExpiresIn' => 3600,

                    'metadata' => [
                        'sck' => $order->unique_id,
                    ],
                ]);

            if ($response->failed()) {
                return response()->json([
                    'error' => true,
                    'message' => 'Erro ao criar pagamento',
                    'details' => $response->body(),
                ], 500);
            }
            return $response->json();
        } catch (\Throwable $th) {
            Log::error('Error processing payment', ['error' => $th->getMessage()]);
            return response()->json(['error' => 'Failed to process payment: ' . $th->getMessage()], 500);
        }
    }

    private function getCaktoAccessToken()
    {
        try {
            $response = Http::asForm()->post('https://api.cakto.com.br/public_api/token/', [
                'client_id' => config('services.checkout.client_id'),
                'client_secret' => config('services.checkout.client_secret'),
            ]);
            if ($response->failed()) {
                Log::error('Failed to get Cakto access token', ['response' => $response->body()]);
                throw new \Exception('Failed to get access token');
            }
            return $response->json();
        } catch (\Throwable $th) {
            Log::error('Error getting Cakto access token', ['error' => $th->getMessage()]);
            throw new \Exception('Failed to get access token: ' . $th->getMessage());
        }
    }

    public function paid(Request $request)
    {
        $secret = config('services.checkout.secret');

        if ($request->input('secret') !== $secret) {
            Log::warning('Webhook inválido - secret incorreto', $request->all());
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        Log::info('Webhook recebido', [
            'event' => $request->input('event'),
            'order_id' => $request->input('data.id'),
        ]);

        $event = $request->input('event');
        $data = $request->input('data');

        if (!$event || !$data) {
            return response()->json(['error' => 'Invalid payload'], 400);
        }

        try {
            switch ($event) {
                case 'purchase_approved':
                    $this->handlePurchaseApproved($data);
                    break;
                default:
                    Log::info('Evento não tratado', ['event' => $event]);
                    break;
            }

        } catch (\Exception $e) {
            Log::error('Erro no webhook', [
                'message' => $e->getMessage(),
                'data' => $data
            ]);

            return response()->json(['error' => 'Internal error'], 500);
        }
        $order = Order::with(['images', 'payment'])->where('unique_id', $data['sck'] ?? null)->first();
        if($order){
            Mail::to(config('mail.admin_email'))->send(new OrderFinish($order, count($order->images), $order->payment));
        }
        return response()->json(['status' => 'ok']);
    }

    private function handlePurchaseApproved(array $data)
    {
        try {
            $paymentId = $data['id'] ?? null;
            if (!$paymentId) {
                Log::warning('Webhook sem payment ID', $data);
                return;
            }
            $payment = Payment::with('order', 'order.images')->where('cakto_payment_id', $paymentId)->first();
             if (!$payment) {
                Log::warning('Pagamento não encontrado', ['payment_id' => $paymentId]);
                return response()->json(['status' => 'payment not found']);
            }
            if ($payment->status === 'paid') {
                Log::info('Pagamento já processado', ['payment_id' => $paymentId, 'order_id' => $payment->order_id]);
                return response()->json(['status' => 'already_processed']);
            }

            // $updated = Payment::where('id', $payment->id)
            //     ->where('status', '!=', 'paid')
            //     ->update([
            //         'status' => 'paid',
            //         'paid_at' => now(),
            //     ]);

            // if (!$updated) {
            //     Log::info('Pagamento já processado (race condition)', [
            //         'payment_id' => $paymentId
            //     ]);
            //     return;
            // }

            DB::transaction(function () use ($payment, $data) {

                $payment->update([
                    'status' => 'paid',
                    'paid_at' => now(),
                    'payload' => json_encode($data),
                ]);

                $order = $payment->order;

                $order->update([
                    'status' => 'paid',
                    'paid_at' => now(),
                ]);
            });

            Mail::to($payment->order->email)->send(new PaymentGenerate($payment->order, count($payment->order->images), $payment));
            
            Log::info('Pagamento confirmado com sucesso', [
                'payment_id' => $paymentId,
                'order_id' => $payment->order_id
            ]);

        } catch (\Throwable $th) {
            Log::error('Erro ao processar pagamento aprovado', [
                'error' => $th->getMessage(),
                'data' => $data
            ]);

            throw $th;
        }
    }
}
