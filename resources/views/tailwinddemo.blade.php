<!doctype html>
<head>
    <title>Informatie van de Rijksoverheid | Rijksoverheid.nl</title>
    <link rel="icon" href="{{ asset('favicon.png') }}" type="favicon/png">
    @vite('resources/css/app.css')
</head>
<body class="grid [grid-template-rows:150px_80px_400px_400px_300px_300px_200px]">
    <img src="{{ asset('rijksoverheidlogo.png') }}" class="w-60 h-30 justify-self-center">
<div class="bg-[#18457A] p-4 text-white grid items-center [grid-template-columns:150px_200px_1fr_150px]">
    <a href="#" class="col-start-2 text-3xl justify-self-center w-18 hover:underline">Home</a>
    <nav class="col-start-3 text-xl tracking-wide items-center flex gap-6 justify-self-end">
        <a class="hover:underline" href="#">Actueel</a>
        <a class="hover:underline" href="#">Onderwerpen</a>
        <a class="hover:underline" href="#">Ministeries</a>
        <a class="hover:underline" href="#">Regering</a>
        <a class="hover:underline" href="#">Documenten</a>
</nav>
</div>
<div class="relative">
    <img src="{{ asset('images/schijnzelfstandigheid-3.jpg') }}" 
         alt="Profielfoto" 
         class="w-full h-[400px] object-cover">

<div class="absolute top-[45%] left-1/4 -translate-x-1/2 -translate-y-1/2 
            bg-white w-100 h-70 p-6 flex flex-col gap-4">
    <p class="text-black text-2xl">Veel bekeken</p>
    <ul class="space-y-2">
        <li class="flex items-center gap-2">
            <span class="text-rijksoverheid font-bold text-xl">›</span>
            <a href="#" class="text-rijksoverheid hover:underline">Het juiste contract: zzp ja of nee?</a>
        </li>
        <li class="flex items-center gap-2">
            <span class="text-[#18457A] font-bold text-xl">›</span>
            <a href="#" class="text-rijksoverheid hover:underline">Overzicht schoolvakanties 2025-2026</a>
        </li>
        <li class="flex items-center gap-2">
            <span class="text-rijksoverheid font-bold text-xl">›</span>
            <a href="#" class="text-rijksoverheid hover:underline">Wat is de WOZ-waarde van mijn huis?</a>
        </li>
        <li class="flex items-center gap-2">
            <span class="text-rijksoverheid font-bold text-xl">›</span>
            <a href="#" class="text-rijksoverheid hover:underline">Eisen aan de pasfoto voor paspoort of ID-kaart</a>
        </li>
        <li class="flex items-center gap-2">
            <span class="text-rijksoverheid font-bold text-xl">›</span>
            <a href="#" class="text-rijksoverheid hover:underline">Nieuwe vaccinatieronde corona</a>
        </li>
    </ul>
</div>




</div>

</body>
</html>