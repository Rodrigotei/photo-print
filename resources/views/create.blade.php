<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enviar Fotos - Photo Print</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">
<header class="bg-white shadow">
    <div class="max-w-5xl mx-auto px-4 py-6">
        <a href="/" class="text-2xl font-bold">Photo Print</a>
        <p class="text-sm text-gray-500">Envie suas fotos para impressão</p>
    </div>
</header>
<main class="max-w-5xl mx-auto px-4 py-10">
    <form action="{{ route('orders.store') }}" method="POST" enctype="multipart/form-data" novalidate class="bg-white p-6 rounded-xl shadow space-y-6">
        @csrf
        <h2 class="text-xl font-bold">Plano selecionado</h2>
        <input type="hidden" name="plan_id" value="{{ $plan->plan_id }}">
        <input type="hidden" name="cakto_product_id" value="ccdd6b9f-5070-4054-924f-28839feaf7e0">
        <div class="bg-gray-50 border rounded-lg p-4">
            <p class="font-bold">Plano escolhido: {{ $plan->name }}</p>
            <p class="text-sm text-gray-600">{{ $plan->limite_images }} fotos - R$ {{ number_format($plan->price, 2, ',', '.') }}</p>
        </div>
        <h2 class="text-xl font-bold">Dados do cliente</h2>
        <div class="grid md:grid-cols-2 gap-4">
            <input type="text" name="customer_name" placeholder="Nome completo" required class="p-3 border rounded-lg">
            <input type="email" name="email" placeholder="E-mail" required class="p-3 border rounded-lg">
            <input type="text" name="phone" oninput="formatPhone(this)" placeholder="WhatsApp" class="p-3 border rounded-lg">
            <input type="text" name="document" oninput="formatDocument(this)" placeholder="CPF" class="p-3 border rounded-lg">
        </div>
        <div>
            <div class="flex items-center gap-2">
                <input type="text" id="cep" name="cep" oninput="formatZipCode(this)" placeholder="CEP" class="p-3 border rounded-lg">
                <button type="button" onclick="buscarCep()"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"  width="24" height="24"><circle cx="11" cy="11" r="7"></circle><line x1="16.65" y1="16.65" x2="21" y2="21"></line></svg></button>
            </div>
            <div id="containerZipCode"></div>
            <div class="flex gap-4 mt-2">
                <input type="text" style="width: 100%;" id="address" name="address" placeholder="Endereço" class="p-3 border rounded-lg">
                <input type="text" style="width: 100px;" name="number" placeholder="Número" class="p-3 border rounded-lg">
            </div>
        </div>
        <h2 class="text-xl font-bold">Upload das fotos</h2>
        <p class="text-sm text-gray-500">Máximo permitido: <strong>{{ $plan->limite_images }} fotos</strong></p>
        <input type="file" name="images[]" id="imagens" multiple accept="image/*" class="w-full p-3 border rounded-lg bg-gray-50">
        <div id="preview" class="grid grid-cols-3 md:grid-cols-6 gap-2 mt-3"></div>
        <textarea class="w-full border rounded-lg p-3 resize-none" name="notes" rows="5" placeholder="Observações (opcional)"></textarea>
        <button type="submit" onclick="this.disabled=true; this.form.submit();" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-semibold">Continuar</button>
    </form>
</main>

@error('error')
<div class="fixed bottom-5 right-5 z-[60] flex flex-col gap-3">
    <div class="message bg-white dark:bg-gray-900 border-l-4 border-red-500 shadow-2xl rounded-xl p-4 flex items-center min-w-[300px]">
        <div class="p-2 bg-red-100 dark:bg-red-500/20 rounded-full mr-3 text-red-600">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
        </div>
        <p class="text-sm font-bold text-slate-700 dark:text-gray-200">{{ $message }}</p>
    </div>
</div>
<script>
    setTimeout(() => {
        document.querySelectorAll('.message').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateX(20px)';
            el.style.transition = 'all 0.5s ease';
            setTimeout(() => el.remove(), 500);
        });
    }, 5000);
</script>
@enderror

<script>
const input = document.getElementById('imagens');
const preview = document.getElementById('preview');
const maxFiles = {{ $plan->limite_images }};
input.addEventListener('change', function () {

    preview.innerHTML = '';

    if (this.files.length > maxFiles) {
        alert("Este plano permite no máximo " + maxFiles + " fotos.");
        this.value = "";
        return;
    }

    [...this.files].forEach(file => {
        const reader = new FileReader();

        reader.onload = function (e) {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.className = "w-full h-20 object-cover rounded-lg border";
            preview.appendChild(img);
        }

        reader.readAsDataURL(file);
    });
});
function formatPhone(input){
    let value = input.value.replace(/\D/g, '');
    if(value.length > 11) value = value.slice(0,11);
    input.value = value
}
function formatDocument(input){
    let value = input.value.replace(/\D/g, '');
    if(value.length > 11) value = value.slice(0,11);
    input.value = value
}
function formatZipCode(input){
    let value = input.value.replace(/\D/g, '');
    if(value.length > 8) value = value.slice(0,8);
    input.value = value
}
 async function buscarCep(){
    const cep = document.querySelector('#cep').value;
    const address= document.querySelector('#address');
    const containerZipCode = document.querySelector('#containerZipCode');
    containerZipCode.innerHTML = '';

    if(!cep || cep.length != 8){
        return;
    }
    const response = await fetch(`https://viacep.com.br/ws/${cep}/json/`)
    const result = await response.json();
    
    if(!result.erro){
        address.value = result.logradouro + ' - ' + result.bairro;
    }else{
        address.value = '';

        const p = document.createElement('p');
        p.className = 'text-red-500 text-xs mb-2 ml-4';
        p.textContent = 'Cep inválido.'
        containerZipCode.appendChild(p); 
        setTimeout(() => {
            p.remove();
        }, 2000);   
    }

}
</script>

</body>
</html>