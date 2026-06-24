<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Pedido Recebido - Photo_Print</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; margin: 0; padding: 0; }
        .container { max-width: 700px; margin: 20px auto; background-color: #ffffff; border-radius: 40px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
        .header { background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); padding: 40px 20px; text-align: center; }
        .logo { font-size: 28px; font-weight: 900; color: #ffffff; text-transform: uppercase; letter-spacing: -1px; text-decoration: none; }
        .content { padding: 40px; color: #1e293b; }
        .title { font-size: 26px; font-weight: 800; color: #2563eb; margin-bottom: 15px; text-align: center; }
        .text { font-size: 16px; line-height: 1.7; color: #64748b; margin-bottom: 25px; }
        .alert-box { background-color: #eff6ff; border: 1px solid #2563eb; border-radius: 25px; padding: 25px; margin-bottom: 30px; text-align: center; }
        .alert-icon { font-size: 42px; margin-bottom: 10px; }

        .section {
            background-color: #f8fafc;
            border-radius: 25px;
            padding: 20px;
            margin-bottom: 25px;
            border: 1px solid #e2e8f0;
        }

        .section-title {
            font-size: 18px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 15px;
        }

        .row {
            margin-bottom: 10px;
            line-height: 1.6;
        }

        .label {
            font-weight: bold;
        }

        .highlight {
            color: #2563eb;
            font-weight: bold;
        }

        .photo-list {
            padding-left: 20px;
            margin: 0;
        }

        .photo-list li {
            margin-bottom: 10px;
            word-break: break-all;
        }

        .photo-link {
            color: #2563eb;
            text-decoration: none;
        }

        .photo-link:hover {
            text-decoration: underline;
        }

        .footer {
            padding: 30px;
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
            background-color: #f8f9fa;
        }
    </style>

</head>
<body>

<div class="container">

<div class="header">
    <a href="{{ config('app.url') }}" class="logo">PHOTO_PRINT</a>
</div>

<div class="content">

    <div class="alert-box">
        <div class="alert-icon">📦</div>

        <h1 class="title">
            Novo Pedido Recebido
        </h1>

        <p class="text" style="margin-bottom:0;">
            Um novo pedido foi pago e está pronto para produção.
        </p>
    </div>

    <div class="section">
        <div class="section-title">Dados do Pedido</div>

        <div class="row">
            <span class="label">Pedido:</span>
            <span class="highlight">#{{ $order->id }}</span>
        </div>

        <div class="row">
            <span class="label">Código:</span>
            {{ $order->unique_id }}
        </div>

        <div class="row">
            <span class="label">Quantidade de Fotos:</span>
            {{ $imagesCount }}
        </div>

        <div class="row">
            <span class="label">Valor Pago:</span>
            R$ {{ number_format($payment->amount, 2, ',', '.') }}
        </div>

        <div class="row">
            <span class="label">Forma de Pagamento:</span>
            {{ strtoupper($payment->payment_method) }}
        </div>

        <div class="row">
            <span class="label">Data do Pagamento:</span>
            {{ optional($payment->paid_at)->format('d/m/Y H:i') }}
        </div>
    </div>

    <div class="section">
        <div class="section-title">Dados do Cliente</div>

        <div class="row">
            <span class="label">Nome:</span>
            {{ $order->customer_name }}
        </div>

        <div class="row">
            <span class="label">E-mail:</span>
            {{ $order->email }}
        </div>

        <div class="row">
            <span class="label">Telefone:</span>
            {{ $order->phone }}
        </div>

        <div class="row">
            <span class="label">Endereço:</span>
            {{ $order->address }}
        </div>

        @if($order->notes)
            <div class="row">
                <span class="label">Observações:</span>
                {{ $order->notes }}
            </div>
        @endif
    </div>

    <div class="section">
        <div class="section-title">
            Fotos para Impressão ({{ $imagesCount }})
        </div>

        <ol class="photo-list">
            @foreach($order->images as $image)
                <li>
                    <a
                        class="photo-link"
                        href="{{ asset('storage/'.$image->file_path) }}"
                        target="_blank"
                    >
                        {{ asset('storage/'.$image->file_path) }}
                    </a>
                </li>
            @endforeach
        </ol>
    </div>

</div>

<div class="footer">
    <p><strong>Photo_Print</strong></p>
    <p>Novo pedido aguardando impressão e envio.</p>
    <p style="margin-top:15px;">
        &copy; {{ date('Y') }} Photo_Print. Todos os direitos reservados.
    </p>
</div>

</div>

</body>
</html>
