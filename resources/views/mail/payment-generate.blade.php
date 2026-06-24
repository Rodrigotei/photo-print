<!DOCTYPE html>

<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagamento Confirmado - Photo_Print</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 20px auto; background-color: #ffffff; border-radius: 40px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
        .header { background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); padding: 40px 20px; text-align: center; }
        .logo { font-size: 28px; font-weight: 900; color: #ffffff; text-transform: uppercase; letter-spacing: -1px; text-decoration: none; }
        .content { padding: 40px; text-align: center; color: #1e293b; }
        .title { font-size: 26px; font-weight: 800; color: #2563eb; margin-bottom: 15px; }
        .text { font-size: 16px; line-height: 1.7; color: #64748b; margin-bottom: 25px; }
        .success-box { background-color: #ecfdf5; border: 1px solid #10b981; border-radius: 25px; padding: 25px; margin-bottom: 30px; }
        .success-icon { font-size: 42px; margin-bottom: 10px; }
        .order-box { background-color: #f8fafc; border-radius: 25px; padding: 20px; margin-bottom: 30px; border: 1px solid #e2e8f0; text-align: left; }
        .order-row { margin-bottom: 10px; }
        .highlight { color: #2563eb; font-weight: bold; }
        .button { display: inline-block; padding: 18px 40px; background-color: #2563eb; color: #ffffff !important; text-decoration: none; font-weight: bold; border-radius: 20px; box-shadow: 0 10px 20px rgba(37,99,235,0.2); }
        .footer { padding: 30px; text-align: center; font-size: 12px; color: #94a3b8; background-color: #f8f9fa; }
    </style>
</head>
<body>

<div class="container">
<div class="header">
    <a href="#" class="logo">PHOTO_PRINT</a>
</div>

<div class="content">

    <div class="success-box">
        <div class="success-icon">✅</div>

        <h1 class="title">
            Pagamento Confirmado!
        </h1>

        <p class="text" style="margin-bottom:0;">
            Recebemos seu pagamento com sucesso e seu pedido já está em processamento.
        </p>
    </div>

    <p class="text">
        Olá, <strong>{{ $order->customer_name }}</strong>!
    </p>

    <p class="text">
        Suas fotos foram recebidas e seu pagamento foi aprovado.
        Nossa equipe iniciará a preparação e impressão do seu pedido em breve.
    </p>

    <div class="order-box">

        <div class="order-row">
            <strong>Pedido:</strong>
            <span class="highlight">#{{ $order->id }}</span>
        </div>

        <div class="order-row">
            <strong>Quantidade de fotos:</strong>
            {{ $imagesCount }}
        </div>

        <div class="order-row">
            <strong>Valor pago:</strong>
            R$ {{ number_format($payment->amount, 2, ',', '.') }}
        </div>

        <div class="order-row">
            <strong>Endereço de entrega:</strong>
            {{ $order->address }}
        </div>
    </div>

    <p class="text">
        Agora é só aguardar. Assim que houver uma atualização no status do pedido,
        você será notificado por e-mail ou Whatsapp.
    </p>

    <a href="https://wa.me/5579996820727?text=Ola%20,%20gostaria%20de%20saber%20mais%20sobre%20o%20meu%20pedido." class="button">
        Entrar em contato
    </a>

    <p style="margin-top:30px; font-size:13px; color:#94a3b8;">
        Guarde este e-mail como comprovante da confirmação do seu pedido.
    </p>

</div>

<div class="footer">
    <p><strong>Photo_Print</strong></p>
    <p>Imprima suas melhores lembranças com praticidade e qualidade.</p>
    <p style="margin-top:15px;">
        &copy; {{ date('Y') }} Photo_Print. Todos os direitos reservados.
    </p>
</div>

</div>

</body>
</html>
