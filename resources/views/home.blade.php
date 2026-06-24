<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Photo Print</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-800">
    <header class="bg-white shadow">
        <div class="max-w-6xl mx-auto px-4 py-6 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-900">Photo Print</h1>
            <span class="text-sm text-gray-500">Impressão de fotos online</span>
        </div>
    </header>
    <section class="max-w-6xl mx-auto px-4 py-16 text-center">
        <h2 class="text-4xl font-bold mb-4">Transforme suas memórias em fotos impressas</h2>
        <p class="text-gray-600 text-lg max-w-2xl mx-auto">Escolha um dos nossos planos, envie suas fotos e receba tudo impresso com qualidade profissional.Simples, rápido e acessível.</p>
    </section>
    <section class="max-w-6xl mx-auto px-4 pb-20">
        <h3 class="text-2xl font-bold text-center mb-10">Escolha seu plano</h3>
        <div class="grid md:grid-cols-3 gap-6">
           @foreach ($plans as $plan)
                <div class="bg-white rounded-xl shadow p-6 text-center border">
                    <h4 class="text-xl font-bold mb-2">{{ $plan->name }}</h4>

                    <div class="text-3xl font-bold mb-4">R$ {{ number_format($plan->price, 2, ',', '.') }}</div>

                    <p class="mb-6 text-gray-600">{{ $plan->description }}</p>

                    <a href="{{ route('orders.create', ['plan_id' => $plan->plan_id]) }}" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-3 rounded-lg">
                        Escolher plano
                    </a>
                </div>
           @endforeach
        </div>
    </section>
    <footer class="bg-white border-t py-6">
        <div class="text-center text-sm text-gray-500">
            © 2026 Photo Print. Todos os direitos reservados.
        </div>
    </footer>
</body>
</html>