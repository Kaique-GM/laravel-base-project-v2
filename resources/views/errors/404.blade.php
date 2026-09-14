<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>404 — Página não encontrada</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: "Inter", sans-serif;
        }

        body {
            background: #f5f5f5;
        }

        .grid-bg {
            background-image:
                linear-gradient(rgba(0, 0, 0, 0.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 0, 0, 0.035) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        .float {
            animation: float 5s ease-in-out infinite;
        }

        .float-delay {
            animation: float 6s ease-in-out 1s infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0) rotate(0deg);
            }

            50% {
                transform: translateY(-12px) rotate(3deg);
            }
        }

        .blink {
            animation: blink 2s ease-in-out infinite;
        }

        @keyframes blink {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: .35;
            }
        }
    </style>
</head>

<body class="min-h-screen overflow-hidden text-neutral-950">

    <main class="grid-bg relative flex min-h-screen items-center justify-center px-6 py-12">

        <!-- Elementos decorativos -->
        <div class="float absolute left-[8%] top-[18%] hidden h-4 w-4 rounded-full bg-neutral-950 sm:block"></div>

        <div
            class="float-delay absolute right-[12%] top-[25%] hidden h-8 w-8 rounded-full border-4 border-neutral-950 sm:block">
        </div>

        <div
            class="float absolute bottom-[18%] left-[15%] hidden h-6 w-6 rotate-45 border-4 border-neutral-950 sm:block">
        </div>

        <div class="float-delay absolute bottom-[20%] right-[10%] hidden h-3 w-3 rounded-full bg-neutral-950 sm:block">
        </div>

        <!-- Conteúdo -->
        <div class="relative z-10 w-full max-w-3xl text-center">

            <!-- Badge -->
            <div
                class="mb-8 inline-flex items-center gap-2 rounded-full border-2 border-neutral-950 bg-white px-4 py-2 text-sm font-bold shadow-[4px_4px_0_#000]">
                <span class="blink h-2.5 w-2.5 rounded-full bg-red-500"></span>
                ERRO 404
            </div>

            <!-- Número -->
            <div class="relative mb-6">

                <h1 class="select-none text-[clamp(8rem,25vw,18rem)] font-black leading-[.75] tracking-[-0.08em]">
                    404
                </h1>
     
            </div>

            <!-- Texto -->
            <div class="mx-auto max-w-xl">

                <h2 class="mb-4 text-2xl font-extrabold tracking-tight sm:text-4xl">
                    Parece que você saiu da rota.
                </h2>

                <p class="mb-9 text-base leading-7 text-neutral-500 sm:text-lg">
                    A página que você está procurando não existe,
                    foi movida ou decidiu tirar um dia de folga.
                </p>

                <!-- Botões -->
                <div class="flex flex-col items-center justify-center gap-4 sm:flex-row">

                    <a href="/"
                        class="group inline-flex h-14 items-center justify-center gap-3 rounded-xl border-2 border-neutral-950 bg-neutral-950 px-7 text-sm font-bold text-white transition-all duration-200 hover:-translate-y-1 hover:bg-red-500 hover:shadow-[5px_5px_0_#000]">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2"
                            class="h-5 w-5 transition-transform duration-200 group-hover:-translate-x-1">
                            <path d="m15 18-6-6 6-6" />
                        </svg>

                        VOLTAR AO INÍCIO
                    </a>

                    <button onclick="history.back()"
                        class="inline-flex h-14 items-center justify-center gap-3 rounded-xl border-2 border-neutral-950 bg-white px-7 text-sm font-bold text-neutral-950 transition-all duration-200 hover:-translate-y-1 hover:shadow-[5px_5px_0_#000]">
                        VOLTAR À PÁGINA ANTERIOR
                    </button>

                </div>

            </div>

            <!-- Rodapé -->
            <div
                class="mt-14 flex items-center justify-center gap-3 text-xs font-semibold uppercase tracking-widest text-neutral-400">
                <span>404</span>
                <span class="h-1 w-1 rounded-full bg-red-500"></span>
                <span>Página não encontrada</span>
            </div>

        </div>

    </main>

</body>

</html>
