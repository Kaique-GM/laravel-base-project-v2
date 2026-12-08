<div id="privacyModal" class="hidden fixed inset-0 z-50 bg-black/70 justify-center items-end pb-5 px-2">

    <div id="privacyModalContent"
        class="relative bg-zinc-950 rounded-xl px-6 pt-14 pb-5 flex flex-col justify-center items-center gap-4 md:max-w-175">

        <!-- Tela inicial -->
        <div id="privacyModalInitial" class="flex flex-col justify-center items-center gap-4 w-full">

            <div class="flex flex-col gap-2 justify-center items-center w-full pb-2">
                <h2 id="privacyModalTitle" class="text-2xl md:text-[20px] text-white font-bold">
                    Política de Cookies & Privacidade
                </h2>
            </div>

            <div class="flex flex-col text-sm text-center">
                <p id="privacyModalDescription" class=" text-white">
                    Utilizamos cookies para garantir o funcionamento adequado do site,
                    melhorar sua experiência de navegação e analisar o tráfego.
                    Você pode aceitar todos os cookies, rejeitar os opcionais ou
                    personalizar suas preferências. Consulte nossa
                    <a href="{{ route('policy') }}" class="underline">
                        Política de Privacidade e Política de Cookies
                    </a>
                    para saber mais.
                </p>
            </div>

            <div class="flex flex-col md:flex-row justify-center items-center gap-3 w-full">

                <button id="acceptAllButton"
                    class="group h-10 flex justify-center items-center gap-2 text-white font-semibold text-base lg:text-lg bg-zinc-900 rounded-full px-8 cursor-pointer hover:scale-105 transition duration-300">
                    Aceitar todos
                </button>

                <button id="rejectOptionalButton"
                    class="group h-10 flex justify-center items-center gap-2 text-white font-semibold text-base lg:text-lg bg-zinc-900 rounded-full px-8 cursor-pointer hover:scale-105 transition duration-300">
                    Rejeitar opcionais
                </button>

                <button id="openOptionsButton"
                    class="h-10 flex justify-center items-center text-white font-semibold text-base rounded-full px-8 underline cursor-pointer">
                    Personalizar
                </button>

            </div>
        </div>

        <!-- Tela de opções -->
        <div id="privacyModalOptions" class="hidden flex-col gap-5 w-full">

            <div class="flex flex-col gap-2">
                <h2 class="text-xl text-white font-bold">
                    Preferências de cookies
                </h2>

                <p class="text-sm text-white">
                    Escolha quais categorias de cookies você permite utilizar.
                </p>
            </div>

            <!-- Cookies necessários -->
            <div class="flex justify-between items-center gap-4 border-b border-white/20 pb-4">
                <div class="flex flex-col gap-1">
                    <h3 class="font-semibold text-white">
                        Necessários
                    </h3>
                    <p class="text-sm text-white">
                        Essenciais para o funcionamento adequado do site.
                    </p>
                </div>

                <input type="checkbox" checked disabled class="size-5 accent-blue-300 cursor-not-allowed">
            </div>

            <!-- Cookies Analytics -->
            <div class="flex justify-between items-center gap-4 border-b border-white/20 pb-4">
                <div class="flex flex-col gap-1">
                    <h3 class="font-semibold text-white">
                        Analytics
                    </h3>
                    <p class="text-sm text-white">
                        Permitem analisar o tráfego e entender como os visitantes utilizam o site.
                    </p>
                </div>

                <input id="analyticsCheckbox" type="checkbox" class="size-5 accent-blue-300 cursor-pointer">
            </div>

            <!-- Cookies Marketing -->
            <div class="flex justify-between items-center gap-4">
                <div class="flex flex-col gap-1">
                    <h3 class="font-semibold text-white">
                        Marketing
                    </h3>
                    <p class="text-sm text-white">
                        Utilizados para publicidade e conteúdo personalizado.
                    </p>
                </div>

                <input id="marketingCheckbox" type="checkbox" class="size-5 accent-blue-300 cursor-pointer">
            </div>

            <!-- Salvar preferências -->
            <div class="flex justify-center items-center w-full pt-2">
                <button id="saveOptionsButton"
                    class="group h-10 flex justify-center items-center gap-2 text-white font-semibold text-base lg:text-lg bg-zinc-900 rounded-full px-8 cursor-pointer hover:scale-105 transition duration-300">
                    Salvar preferências
                </button>
            </div>
        </div>
    </div>

</div>
