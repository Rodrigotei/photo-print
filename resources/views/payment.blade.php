<!DOCTYPE html>
<html lang="pt-BR" x-data="{ copied:false }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagamento PIX | {{ config('app.name') }}</title>

    @vite('resources/css/app.css')

    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
</head>

<body class="bg-slate-50 min-h-screen py-10">

<div class="max-w-2xl mx-auto px-4">
    <div>
        <h2 class="text-center">{{ $error ?? 'Pagamento PIX' }}</h2>
    </div>
    <div class="bg-white rounded-3xl shadow-xl p-8">

        <div class="text-center mb-8">

            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="text-4xl">💸</span>
            </div>

            <h1 class="text-3xl font-black text-slate-900">
                Pagamento PIX
            </h1>

            <p class="text-slate-500 mt-2">
                Escaneie o QR Code ou copie o código PIX abaixo.
            </p>

        </div>

        {{-- Status --}}
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-6">

            <div class="flex justify-between">

                <span class="font-medium">
                    Status
                </span>

                <span class="font-bold text-yellow-700">
                    Aguardando pagamento
                </span>

            </div>

        </div>

        {{-- Resumo --}}
        <div class="bg-slate-50 rounded-2xl p-5 mb-8">

            <div class="flex justify-between mb-3">
                <span>Pedido</span>
                <span class="font-bold">
                    #{{ $order->id }}
                </span>
            </div>

            <div class="flex justify-between mb-3">
                <span>Referência</span>
                <span class="font-bold">
                    {{ $payment['refId'] }}
                </span>
            </div>

            <div class="flex justify-between">
                <span>Total</span>
                <span class="font-black text-2xl text-green-600">
                    R$ {{ number_format($payment['amount'], 2, ',', '.') }}
                </span>
            </div>

        </div>

        {{-- QR CODE --}}
        <div class="flex justify-center mb-8">

            <div id="qrcode" class="bg-white p-4 rounded-xl border"></div>

        </div>

        {{-- PIX Copia e Cola --}}
        <div class="mb-6">

            <label class="block text-sm font-semibold mb-2">
                PIX Copia e Cola
            </label>

            <textarea
                id="pixCode"
                readonly
                class="w-full h-32 border rounded-xl p-3 text-xs bg-slate-50"
            >{{ $payment['pix']['qrCode'] }}</textarea>

        </div>

        {{-- Botão copiar --}}
        <button
            @click="
                navigator.clipboard.writeText(document.getElementById('pixCode').value);
                copied=true;
                setTimeout(() => copied=false, 3000);
            "
            class="w-full bg-green-600 hover:bg-green-700 text-white py-4 rounded-2xl font-bold"
        >
            Copiar código PIX
        </button>

        <p
            x-show="copied"
            x-transition
            class="text-center text-green-600 mt-3 font-medium"
        >
            Código copiado com sucesso!
        </p>

        {{-- Expiração --}}
        <div class="mt-8 text-center text-sm text-slate-500">

            Expira em:

            <span class="font-bold">
                {{ \Carbon\Carbon::parse($payment['pix']['expirationDate'])->format('d/m/Y H:i') }}
            </span>

        </div>

        <div class="mt-8 border-t pt-6 text-center text-slate-500 text-sm">

            Após o pagamento, a confirmação é automática e seu pedido seguirá para produção.

        </div>

    </div>

</div>

<script>
new QRCode(document.getElementById("qrcode"), {
    text: @json($payment['pix']['qrCode']),
    width: 250,
    height: 250
});
</script>

</body>
</html>

{{-- 


<script>
    setInterval(async () => {
    const response = await fetch('/orders/{{ $order->id }}/status');
    const data = await response.json();

    if (data.status === 'paid') {
        window.location.href = '/pedido/{{ $order->id }}/sucesso';
    }
}, 5000);
</script> --}}