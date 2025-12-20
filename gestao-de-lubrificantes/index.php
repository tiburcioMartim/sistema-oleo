<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="/2_sistema-oleo/dist/output.css">
    <title>Controle de Veículo</title>
</head>
<body class="flex-col bg-[#29333C] text-white min-h-screen flex justify-center items-center">
    <header class="bg-[#181F27] flex justify-between items-center py-2 px-2 mb-8 w-full">
        <button class="m-4">
            <img src="assets/img/menu_hamburguer.svg" alt="Menu retratil">
        </button>
        <button class="bg-[#72c354] font-bold px-4 py-2 rounded-lg text-sm m-4">
            + Nova Troca
        </button>
    </header>

    <div class="w-full max-w-md flex flex-col gap-4 mb-8">
        <section class="bg-[#313D4E] p-8 rounded-3xl flex flex-col items-center text-center shadow-lg">
            <h2 class="text-2xl font-bold mb-4">Última troca</h2>
            <div class="flex items-center gap-4">
                <div class="p-3 rounded-xl">
                    <img src="assets/img/calendario.svg" alt="Icone de calendário">
                </div>
                <div class="text-left">
                    <time class="block text-lg">16/12/2025</time>
                    <p class="text-lg">9850.3 km</p>
                </div>
            </div>
        </section>

        <section class="bg-[#72c354] p-8 rounded-3xl flex flex-col items-center shadow-lg">
            <h2 class="text-3xl font-bold mb-4">Status</h2>
            <div class="flex items-center gap-3">
                <div class="p-3 rounded-xl">
                    <img src="assets/img/status_ok.svg" alt="Icone de status ok">
                </div>
                <p class="text-xl font-semibold">Em dia</p>
            </div>
        </section>

        <section class="bg-[#313D4E] p-8 rounded-3xl flex flex-col items-center text-center shadow-lg">
            <h2 class="text-2xl font-bold mb-4">Próxima troca</h2>
            <div class="flex items-center gap-4">
                <div class="p-3 rounded-xl">
                    <img src="assets/img/proxima_troca.svg" alt="Icone de próxima troca">
                </div>
                <div class="text-left">
                    <time class="block text-lg">16/03/2026</time>
                    <p class="text-lg">11850.3 km</p>
                </div>
            </div>
        </section>

        <div class="flex justify-center my-2">
            <button class="p-3 rounded-full shadow-lg">
                <img src="assets/img/seta_up.svg" alt="Icone de seta para cima" >
            </button>
        </div>

        <section class="mt-4">
            <h2 class="text-xl font-bold text-center mb-4">Veículos registrados</h2>
            <div class="overflow-hidden rounded-2xl flex">
                <div class="bg-[#b7b5ad] text-[#1a1f24] p-4 flex-1 flex flex-col gap-2 font-medium">
                    <p>Data</p>
                    <p>Veículo</p>
                    <p>Ano</p>
                    <p>Cor</p>
                </div>
                <div class="bg-white text-[#1a1f24] p-4 flex-[1.5] flex flex-col gap-2 font-bold">
                    <p>16/12/2025</p>
                    <p>CG Fan 160</p>
                    <p>2024</p>
                    <p>Vermelha</p>
                </div>
            </div>
        </section>
    </div>

    <footer class="bg-[#181F27] mt-auto py-6 border-t border-white/10 w-full">
        <p class="text-center text-[10px] font-bold uppercase tracking-wider">
            Desenvolvido por Martim Tiburcio - 2025
        </p>
    </footer>

</body>
</html>