

<?php $__env->startSection('title', 'IdeFarm | Inicio'); ?>
<?php $__env->startSection('hide_footer', '1'); ?>
<?php $__env->startSection('hide_navbar', '1'); ?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HighTech - IT Solutions Agency</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .bg-gradient-blue {
            background: linear-gradient(rgba(0, 29, 94, 0.8), rgba(0, 29, 94, 0.8));
        }

        .bg-main-green {
            background-color: #F2A93B;
        }

        .text-main-green {
            color: #F2A93B;
        }

        .btn-green {
            @apply bg-main-green text-white px-6 py-3 rounded-full hover:bg-opacity-90 transition;
        }
    </style>
</head>

<body class="font-sans text-gray-700">



    <nav class="bg-ideBlueDark text-white py-4 px-10 flex justify-between items-center sticky top-0 z-50">
        <h1 class="text-3xl font-bold text-main-green">Ide<span class="text-white">Farm</span></h1>
        <div class="hidden md:flex gap-8 items-center font-medium">
            <a href="#" class="text-main-green">Home</a>
            <a href="#" class="hover:text-main-green transition">About</a>
            <a href="#" class="hover:text-main-green transition">Services</a>
            <a href="#" class="hover:text-main-green transition">Projects</a>
            <div class="relative group">
                <a href="#" class="hover:text-main-green transition">Pages <i class="fas fa-chevron-down text-xs"></i></a>
            </div>
            <a href="#" class="hover:text-main-green transition">Contact</a>
        </div>
        <div class="flex items-center gap-6">
            <div class="hidden xl:flex items-center gap-3 border-l border-blue-500 pl-6">
                <i class="fas fa-phone-alt text-main-green text-xl"></i>
                <div class="text-xs">
                    <p class="text-gray-300">Have any questions?</p>
                    <p class="font-bold">Call: + 0123 456 7890</p>
                </div>
            </div>
            <i class="fas fa-search text-xl cursor-pointer"></i>
        </div>
    </nav>

    <header class="relative min-h-[650px] flex items-center justify-center text-center text-white overflow-hidden">
        <img src="https://images.unsplash.com/photo-1576602976047-174e57a47881?auto=format&fit=crop&w=1920&q=80"
            class="absolute inset-0 w-full h-full object-cover" alt="Hero">

        <div class="absolute inset-0 bg-black bg-opacity-80"></div>

        <div class="relative z-10 px-4 w-full max-w-5xl mx-auto">

            <h1 class="text-3xl sm:text-4xl lg:text-6xl font-extrabold text-white leading-tight mb-4">
                Encontre medicamentos em farmácias próximas com rapidez, clareza e confiança
            </h1>

            <p class="text-gray-200 max-w-3xl mx-auto mb-8 text-base lg:text-xl">
                Pesquise pelo nome do fármaco e veja disponibilidade, preço, horário de funcionamento
                e localização no mapa, sem precisar iniciar sessão.
            </p>

            <form id="homeSearchForm" action="<?php echo e(route('public.search')); ?>" method="GET" class="w-full max-w-3xl mx-auto">
                <div class="relative">
                    <div class="flex items-center bg-white rounded-full shadow-2xl overflow-hidden p-1">
                        <input
                            type="text"
                            name="q"
                            id="homeSearchInput"
                            value="<?php echo e(old('q')); ?>"
                            placeholder="Digite o nome do medicamento..."
                            class="w-full px-6 py-4 text-gray-800 focus:outline-none text-base"
                            required>

                        <button
                            type="submit"
                            class="bg-ideBlueDark text-white px-8 py-4 hover:bg-blue-700 transition rounded-full font-bold flex items-center justify-center gap-2">
                            <i class="bi bi-search"></i>
                            <span>Buscar</span>
                        </button>
                    </div>
                    <div id="homeSearchSuggestions" class="caixa-sugestoes-busca hidden text-gray-800" role="listbox"></div>
                </div>
            </form>

            <div class="mt-8">
                <p class="text-sm text-gray-300 mb-3">Mais pesquisados:</p>
                <div class="flex flex-wrap justify-center gap-2">
                    <?php $__currentLoopData = ($searchSuggestions ?? collect())->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $suggestion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button type="button"
                        class="quick-search px-4 py-2 rounded-full text-xs font-medium border border-white/40 text-white hover:bg-white hover:text-black transition backdrop-blur-sm"
                        data-medicine="<?php echo e($suggestion); ?>">
                        <?php echo e($suggestion); ?>

                    </button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

        </div>
    </header>
    <section class="bg-ideBlueDark py-12 shadow-inner">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-8 text-white text-center">
            <div>
                <div class="flex items-center justify-center gap-2 mb-1">
                    <i class="bi bi-houses text-2xl text-blue-300"></i>
                    <h3 class="text-4xl font-extrabold stat-value">25+</h3>
                </div>
                <p class="text-xs lg:text-sm text-blue-100 uppercase tracking-wider font-semibold">Farmácias Parceiras</p>
            </div>

            <div>
                <div class="flex items-center justify-center gap-2 mb-1">
                    <i class="bi bi-capsule text-2xl text-blue-300"></i>
                    <h3 class="text-4xl font-extrabold stat-value">5k+</h3>
                </div>
                <p class="text-xs lg:text-sm text-blue-100 uppercase tracking-wider font-semibold">Fármacos Listados</p>
            </div>

            <div>
                <div class="flex items-center justify-center gap-2 mb-1">
                    <i class="bi bi-clock-history text-2xl text-blue-300"></i>
                    <h3 class="text-4xl font-extrabold stat-value">15min</h3>
                </div>
                <p class="text-xs lg:text-sm text-blue-100 uppercase tracking-wider font-semibold">Economia Média de Tempo</p>
            </div>

            <div>
                <div class="flex items-center justify-center gap-2 mb-1">
                    <i class="bi bi-emoji-smile text-2xl text-blue-300"></i>
                    <h3 class="text-4xl font-extrabold stat-value">100%</h3>
                </div>
                <p class="text-xs lg:text-sm text-blue-100 uppercase tracking-wider font-semibold">Gratuito para Pesquisa</p>
            </div>
        </div>
    </section>

    <section class="py-20 max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
        <div class="relative pb-12 pr-6">
            <img src="https://images.unsplash.com/photo-1586015555751-63bb77f4322a?auto=format&fit=crop&w=800&q=80"
                class="rounded-2xl shadow-xl w-4/5 object-cover h-[400px]"
                alt="Farmácia Moderna IdeFarm">

            <img src="https://images.unsplash.com/photo-1576602976047-174e57a47881?auto=format&fit=crop&w=600&q=80"
                class="absolute -bottom-4 right-0 w-3/5 rounded-2xl border-8 border-white shadow-2xl object-cover h-[250px]"
                alt="Cuidado Farmacêutico">


        </div>
        <div>
            <h4 class="text-ideBlue font-bold uppercase mb-2 tracking-widest">Sobre Nós</h4>

            <h2 class="text-4xl lg:text-5xl font-extrabold text-ideBlueDark mb-6 leading-tight">
                IdeFarm: Inovação Digital para a <br class="hidden lg:block"> Saúde em Moçambique
            </h2>

            <p class="text-gray-600 mb-6 text-lg leading-relaxed">
                O IdeFarm foi criado para reduzir o tempo entre a prescrição e a aquisição do medicamento,
                conectando paciente, farmácia e gestão central em uma única jornada digital.
            </p>

            <p class="text-gray-600 mb-8 text-lg leading-relaxed">
                Nossa proposta combina uma experiência de uso moderna, dados geográficos e controle operacional
                para tornar a localização de fármacos mais eficiente, clara e confiável para todos.
            </p>

            <a href="<?php echo e(route('about')); ?>"
                class="inline-block bg-ideBlueDark text-white px-10 py-4 rounded-full font-bold hover:bg-ideBlue transition shadow-lg">
                Mais Detalhes
            </a>
        </div>
    </section>
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h4 class="text-ideBlue font-bold uppercase mb-2 tracking-widest">Nossos Serviços</h4>
            <h2 class="text-4xl font-extrabold text-yellow-500 mb-12">Soluções Pensadas para a Saúde Digital</h2>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white p-10 rounded-xl shadow-lg hover:-translate-y-2 transition duration-300 group border-b-4 border-transparent hover:border-ideBlue">
                    <div class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:bg-ideBlue transition">
                        <i class="bi bi-search text-3xl text-ideBlueDark group-hover:text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-yellow-500">Busca Inteligente</h3>
                    <p class="text-gray-500 mb-6 text-sm">Localize medicamentos por nome comercial ou genérico em segundos, com filtros de dosagem e proximidade geográfica.</p>
                    <a href="#como-funciona" class="text-ideBlue font-bold hover:underline">Saiba Mais</a>
                </div>

                <div class="bg-white p-10 rounded-xl shadow-lg hover:-translate-y-2 transition duration-300 group border-b-4 border-transparent hover:border-ideBlue">
                    <div class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:bg-ideBlue transition">
                        <i class="bi bi-geo-alt text-3xl text-ideBlueDark group-hover:text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-yellow-500">Geolocalização</h3>
                    <p class="text-gray-500 mb-6 text-sm">Visualize no mapa as farmácias mais próximas de si, incluindo distância em tempo real e rotas de acesso facilitadas.</p>
                    <a href="#como-funciona" class="text-ideBlue font-bold hover:underline">Ver Mapa</a>
                </div>

                <div class="bg-white p-10 rounded-xl shadow-lg hover:-translate-y-2 transition duration-300 group border-b-4 border-transparent hover:border-ideBlue">
                    <div class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:bg-ideBlue transition">
                        <i class="bi bi-graph-up-arrow text-3xl text-ideBlueDark group-hover:text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-yellow-500">Gestão de Estoque</h3>
                    <p class="text-gray-500 mb-6 text-sm">As farmácias gerem o seu catálogo de forma profissional, garantindo que o paciente veja apenas o que está disponível.</p>
                    <a href="<?php echo e(route('register.pharmacy')); ?>" class="text-ideBlue font-bold hover:underline">Painel de Gestão</a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 max-w-7xl mx-auto px-6">
        <div class="grid md:grid-cols-2 gap-10">
            <article class="card-pro p-8 bg-white border border-gray-100 shadow-sm rounded-2xl">
                <h3 class="text-2xl font-extrabold text-yellow-500 mb-6 flex items-center gap-3">
                    <i class="bi bi-eye text-ideBlue"></i> Transparência Total
                </h3>
                <ul class="space-y-4 text-gray-700">
                    <li class="flex items-start gap-3"><i class="bi bi-check2-circle text-[#F2A93B] text-lg"></i> <span>Farmácias com endereço e localização exata no mapa.</span></li>
                    <li class="flex items-start gap-3"><i class="bi bi-check2-circle text-[#F2A93B] text-lg"></i> <span>Horários de funcionamento atualizados para planear a sua visita.</span></li>
                    <li class="flex items-start gap-3"><i class="bi bi-check2-circle text-[#F2A93B] text-lg"></i> <span>Comparativo de preços e indicação de necessidade de receita.</span></li>
                </ul>
            </article>

            <article class="card-pro p-8 bg-white shadow-lg rounded-2xl border border-gray-100 relative overflow-hidden">
                <h3 class="text-2xl font-extrabold text-yellow-500 mb-6 flex items-center gap-3 relative z-10">
                    <i class="bi bi-lightning-charge-fill text-yellow-500"></i>
                    Dicas de Uso
                </h3>

                <ul class="space-y-4 relative z-10">
                    <li class="flex items-start gap-3">
                        <i class="bi bi-info-circle-fill text-ideBlue mt-1 shrink-0"></i>
                        <span class=" text-gray-700 text-lg font-medium leading-relaxed">
                            Pesquise pelo nome comercial para resultados mais rápidos.
                        </span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="bi bi-info-circle-fill text-ideBlue mt-1 shrink-0"></i>
                        <span class="text-gray-800 text-lg font-medium leading-relaxed">
                            Compare opções próximas antes de se deslocar para poupar combustível.
                        </span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="bi bi-info-circle-fill text-ideBlue mt-1 shrink-0"></i>
                        <span class="text-gray-800 text-lg font-medium leading-relaxed">
                            A consulta é aberta a todos; reservas seguras exigem login.
                        </span>
                    </li>
                </ul>

            </article>
        </div>
    </section>

    <section id="como-funciona" class="py-12 bg-white mb-10">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-3xl font-extrabold  text-yellow-500 mb-12 text-center">Como o IdeFarm funciona?</h2>
            <div class="grid md:grid-cols-3 gap-8 relative">
                <div class="text-center">
                    <div class="w-16 h-16 bg-ideBlue text-white rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-black shadow-lg">1</div>
                    <h3 class="font-bold text-xl text-ideBlueDark mb-2">Pesquise</h3>
                    <p class="text-gray-600 px-4">Encontre o fármaco digitando o nome ou princípio ativo na barra de busca.</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-ideBlue text-white rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-black shadow-lg">2</div>
                    <h3 class="font-bold text-xl text-ideBlueDark mb-2">Compare</h3>
                    <p class="text-gray-600 px-4">Veja onde há stock disponível, o preço mais baixo e qual farmácia está aberta agora.</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-ideBlueDark text-white rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-black shadow-lg">3</div>
                    <h3 class="font-bold text-xl text-ideBlueDark mb-2">Reserve</h3>
                    <p class="text-gray-600 px-4">Garanta o seu medicamento através de uma reserva digital segura e levante no local.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-black text-white pt-20 pb-10">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-12 border-b border-gray-800 pb-12">
            <div>
                <h2 class="text-3xl font-bold text-main-green mb-6">High<span class="text-white">Tech</span></h2>
                <p class="text-gray-400 text-sm leading-relaxed mb-6">Lorem ipsum dolor sit amet consectetur adipisicing elit. Soluta facere delectus qui placeat inventore consectetur repellendus optio debitis.</p>
                <div class="flex gap-3">
                    <a href="#" class="w-10 h-10 bg-white text-black flex items-center justify-center rounded-full hover:bg-main-green hover:text-white transition"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="w-10 h-10 bg-white text-black flex items-center justify-center rounded-full hover:bg-main-green hover:text-white transition"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="w-10 h-10 bg-white text-black flex items-center justify-center rounded-full hover:bg-main-green hover:text-white transition"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="w-10 h-10 bg-white text-black flex items-center justify-center rounded-full hover:bg-main-green hover:text-white transition"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div>
                <h4 class="text-xl font-bold mb-6">Short Link</h4>
                <ul class="text-gray-400 space-y-3 text-sm">
                    <li><a href="#" class="hover:text-main-green"><i class="fas fa-angle-right mr-2"></i> About us</a></li>
                    <li><a href="#" class="hover:text-main-green"><i class="fas fa-angle-right mr-2"></i> Contact us</a></li>
                    <li><a href="#" class="hover:text-main-green"><i class="fas fa-angle-right mr-2"></i> Our Services</a></li>
                    <li><a href="#" class="hover:text-main-green"><i class="fas fa-angle-right mr-2"></i> Our Projects</a></li>
                    <li><a href="#" class="hover:text-main-green"><i class="fas fa-angle-right mr-2"></i> Latest Blog</a></li>
                </ul>
            </div>
        </div>
        <div class="text-center pt-8 text-gray-500 text-sm">
            <p>© <span class="text-main-green">Idefarm</span>, All rights reserved. Designed By HTML Codex</p>
        </div>
    </footer>

    <a href="#" class="fixed bottom-6 right-6 bg-main-green w-12 h-12 flex items-center justify-center rounded-full text-white shadow-lg"><i class="fas fa-arrow-up"></i></a>

</body>

</html>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\pages\indexIII.blade.php ENDPATH**/ ?>