

<?php $__env->startSection('title', 'IdeFarm | Inicio'); ?>
<?php $__env->startSection('hide_footer', '0'); ?>

<?php $__env->startPush('head'); ?>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    *{font-family: "Outfit", sans-serif;}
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

    :root {
        --home-navbar-offset: 88px;
    }

    body.navbar-hero > .site-header {
        background-color: transparent !important;
        box-shadow: none !important;
        border-color: transparent !important;
    }

    body.navbar-hero > .site-header::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(11, 46, 91, 0.65) 0%, rgba(11, 46, 91, 0.15) 100%);
        z-index: -1;
    }

    .home-hero {
        margin-top: calc(-1 * var(--home-navbar-offset));
        padding-top: calc(var(--home-navbar-offset) + 2.5rem);
        padding-bottom: 4rem;
        align-items: flex-start;
    }

    @media (min-width: 1024px) {
        .home-hero {
            padding-top: calc(var(--home-navbar-offset) + 3.5rem);
            padding-bottom: 5rem;
        }
    }

    .home-search-suggestions {
        position: absolute;
        top: calc(100% + 12px);
        left: 0;
        right: 0;
        z-index: 50;
        background: white;
        border-radius: 16px;
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2);
        border: 1px solid rgba(15, 23, 42, 0.1);
        overflow: hidden;
    }

    .home-search-suggestion {
        width: 100%;
        text-align: left;
        padding: 12px 16px;
        font-weight: 600;
        color: #0b2e5b;
        background: white;
        transition: background 0.2s ease, color 0.2s ease;
    }

    .home-search-suggestion:hover {
        background: #F2A93B;
        color: #0b2e5b;
    }

    .home-filter-select {
        background: #f8fafc;
        border: 1px solid rgba(148, 163, 184, 0.4);
        border-radius: 14px;
        padding: 12px 14px;
        font-size: 0.9rem;
        color: #0b2e5b;
        width: 100%;
    }

    .home-filter-label {
        font-size: 0.7rem;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: rgba(15, 23, 42, 0.55);
        font-weight: 700;
        margin-bottom: 6px;
        display: block;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="font-sans text-gray-700">
    <header class="home-hero relative min-h-[700px] lg:min-h-[850px] flex justify-center text-center text-white overflow-hidden">

        <div class="absolute inset-0 z-0">
            <div class="carousel-container relative w-full h-full">
                <div class="carousel-item absolute inset-0 opacity-100 animate-fade-carousel">
                    <img src="https://images.unsplash.com/photo-1576602976047-174e57a47881?auto=format&fit=crop&w=1920&q=80"
                        class="w-full h-full object-cover transform scale-105" alt="Farmácia 1">
                </div>
                <div class="carousel-item absolute inset-0 opacity-0 animate-fade-carousel animation-delay-5">
                    <img src="https://images.unsplash.com/photo-1587854685352-c84cb2de30f9?auto=format&fit=crop&w=1920&q=80"
                        class="w-full h-full object-cover transform scale-105" alt="Medicamentos">
                </div>
                <div class="carousel-item absolute inset-0 opacity-0 animate-fade-carousel animation-delay-10">
                    <img src="https://images.unsplash.com/photo-1631549916768-4119b2e5f926?auto=format&fit=crop&w=1920&q=80"
                        class="w-full h-full object-cover transform scale-105" alt="Atendimento">
                </div>
                <div class="carousel-item absolute inset-0 opacity-0 animate-fade-carousel animation-delay-15">
                    <img src="https://images.unsplash.com/photo-1586015555751-63bb77f4322a?auto=format&fit=crop&w=1920&q=80"
                        class="w-full h-full object-cover transform scale-105" alt="Farmácia 2">
                </div>
            </div>

            <div class="absolute inset-0 bg-gradient-to-b from-[#0b2e5b]/90 via-[#0b2e5b]/75 to-[#0b2e5b]/95"></div>
        </div>

        <div class="absolute top-1/4 -left-20 w-72 h-72 bg-blue-500/20 rounded-full blur-[120px]"></div>

        <div class="relative z-10 px-6 w-full max-w-6xl mx-auto">
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20 px-4 py-2 rounded-full mb-8 animate-fade-in-down">
                <span class="flex h-2 w-2 rounded-full bg-[#F2A93B]"></span>
                <span class="text-xs lg:text-sm font-bold tracking-wide uppercase">Rede com <?php echo e($pharmacyCount ?? 0); ?> farmácias em Moçambique</span>
            </div>

            <h1 class="text-4xl sm:text-5xl lg:text-7xl font-black leading-[1.1] mb-6 animate-fade-in-up">
                Saúde a um <span class="text-[#F2A93B]">clique</span> de distância.
            </h1>

            <p class="text-blue-100 max-w-2xl mx-auto mb-10 text-lg lg:text-2xl leading-relaxed opacity-90">
                Encontre medicamentos próximos, compare preços e veja o estoque em tempo real.
                <span class="font-semibold text-white">Rápido, gratuito e sem burocracia.</span>
            </p>

            <div class="w-full max-w-4xl mx-auto">
                <form id="homeSearchForm" action="<?php echo e(route('public.search')); ?>" method="GET" autocomplete="off"
                    class="relative flex flex-col gap-4 bg-white rounded-2xl lg:rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.4)] p-3 transition-all duration-300 focus-within:ring-4 focus-within:ring-blue-500/30">
                    <div class="flex flex-col lg:flex-row lg:items-center gap-3 lg:gap-0">
                        <div class="relative flex-1 flex items-center px-4 lg:px-6">
                            <i class="bi bi-search text-gray-400 text-xl mr-3"></i>
                            <input type="text" name="q" id="homeSearchInput" value="<?php echo e(old('q')); ?>"
                                placeholder="Ex: Paracetamol, Amoxicilina..."
                                class="w-full py-4 text-gray-800 focus:outline-none text-lg bg-transparent placeholder-gray-400">
                            <div id="homeSearchSuggestions" class="home-search-suggestions hidden"></div>
                        </div>

                        <button type="submit"
                            class="bg-[#0b2e5b] text-white px-8 py-4 lg:py-0 h-full min-h-[56px] rounded-xl lg:rounded-full font-bold text-lg hover:bg-[#F2A93B] hover:text-[#0b2e5b] transition-all shadow-lg active:scale-95 flex items-center justify-center gap-3">
                            <i class="bi bi-search text-xl"></i>
                            <span>Pesquisar</span>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-3 px-2 pb-2">
                        <div>
                            <label class="home-filter-label" for="homeFilterProvincia">Província</label>
                            <select id="homeFilterProvincia" name="provincia" class="home-filter-select">
                                <option value="">Todas as províncias</option>
                                <?php $__currentLoopData = ($provincias ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $provincia): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($provincia); ?>" <?php if(request('provincia') === $provincia): echo 'selected'; endif; ?>><?php echo e($provincia); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div>
                            <label class="home-filter-label" for="homeFilterDistrito">Distrito</label>
                            <select id="homeFilterDistrito" name="distrito" class="home-filter-select">
                                <option value="">Todos os distritos</option>
                                <?php $__currentLoopData = ($distritos ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $distrito): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($distrito); ?>" <?php if(request('distrito') === $distrito): echo 'selected'; endif; ?>><?php echo e($distrito); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div>
                            <label class="home-filter-label" for="homeFilterBairro">Bairro</label>
                            <input id="homeFilterBairro"
                                   name="bairro"
                                   list="homeBairroList"
                                   value="<?php echo e(request('bairro')); ?>"
                                   placeholder="Digite ou selecione um bairro"
                                   class="home-filter-select" />
                            <datalist id="homeBairroList">
                                <?php $__currentLoopData = ($bairros ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bairro): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($bairro); ?>"><?php echo e($bairro); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </datalist>
                        </div>
                        <div>
                            <label class="home-filter-label" for="homeFilterFarmacia">Farmácia</label>
                            <select id="homeFilterFarmacia" name="farmacia" class="home-filter-select">
                                <option value="">Todas as farmácias</option>
                                <?php $__currentLoopData = ($farmacias ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $farmacia): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($farmacia['id']); ?>" <?php if((string) request('farmacia') === (string) $farmacia['id']): echo 'selected'; endif; ?>><?php echo e($farmacia['nome']); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                </form>
            </div>

            <div class="mt-10 flex flex-col items-center gap-4">
                <p class="text-lg font-medium text-[#ffffff]">Buscas frequentes:</p>
                <div class="flex flex-wrap justify-center gap-3">
                    <?php $__currentLoopData = ($topSearchTerms ?? collect(['Paracetamol', 'Vitamina C', 'Ibuprofeno', 'Amoxicilina', 'Omeprazol']))->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $suggestion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button type="button"
                        class="quick-search px-5 py-2 rounded-full text-sm font-bold border border-white/20 bg-[#0b2e5b] hover:bg-[#F2A93B] hover:text-[#0b2e5b] transition-all backdrop-blur-sm"
                        data-medicine="<?php echo e($suggestion); ?>">
                        <?php echo e($suggestion); ?>

                    </button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>

        <div class="absolute bottom-10 left-1/2 -translate-x-1/2 animate-bounce opacity-40">
            <i class="bi bi-chevron-down text-2xl"></i>
        </div>
    </header>

    <style>
        /* Animação do Carousel (Fade) */
        .carousel-item {
            transition: opacity 1.5s ease-in-out;
        }

        @keyframes fadeCarousel {

            0%,
            20% {
                opacity: 0;
            }

            25%,
            45% {
                opacity: 1;
            }

            50%,
            100% {
                opacity: 0;
            }
        }

        .animate-fade-carousel {
            animation: fadeCarousel 20s infinite;
        }

        .animation-delay-5 {
            animation-delay: 5s;
        }

        .animation-delay-10 {
            animation-delay: 10s;
        }

        .animation-delay-15 {
            animation-delay: 15s;
        }

        /* Efeito de Zoom Suave Contínuo */
        .carousel-item img {
            animation: slowZoom 20s infinite alternate ease-in-out;
        }

        @keyframes slowZoom {
            from {
                transform: scale(1);
            }

            to {
                transform: scale(1.15);
            }
        }

        /* Animações de Entrada do Texto */
        .animate-fade-in-down {
            animation: fadeInDown 0.8s ease-out;
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out 0.2s backwards;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
    <div class="w-full overflow-hidden leading-none mt-24 -mb-1">
        <svg class="relative block w-full h-[60px] lg:h-[100px]" viewBox="0 0 1200 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,0 C480,100 720,0 1200,100 L1200,120 L0,120 Z" fill="#0b2e5b"></path>
        </svg>
    </div>
    <section class="bg-ideBlueDark py-12 shadow-inner">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-8 text-white text-center">
            <div>
                <div class="flex items-center justify-center gap-2 mb-1">
                    <i class="bi bi-houses text-2xl text-blue-300"></i>
                    <h3 class="text-4xl font-extrabold stat-value"><?php echo e($pharmacyCount ?? 0); ?></h3>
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

    <div class="w-full overflow-hidden leading-none -mt-0 mb-15">
        <svg class="relative block w-full h-[60px] lg:h-[100px] rotate-180" viewBox="0 0 1200 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,0 C480,100 720,0 1200,100 L1200,120 L0,120 Z" fill="#0b2e5b"></path>
        </svg>
    </div>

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

    <a href="#" class="fixed bottom-6 right-6 bg-[#F2A93B] w-12 h-12 flex items-center justify-center rounded-full text-white shadow-lg"><i class="fas fa-arrow-up"></i></a>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    (() => {
        const body = document.body;
        const threshold = 40;
        const siteHeader = document.querySelector('body > .site-header');
        const updateNavbarOffset = () => {
            if (!siteHeader) return;
            const height = siteHeader.offsetHeight || 0;
            document.documentElement.style.setProperty('--home-navbar-offset', `${height}px`);
        };
        const updateNavbar = () => {
            const onTop = window.scrollY <= threshold;
            body.classList.toggle('navbar-hero', onTop);
        };

        updateNavbarOffset();
        updateNavbar();
        window.requestAnimationFrame(updateNavbarOffset);
        window.addEventListener('load', updateNavbarOffset);
        window.addEventListener('scroll', updateNavbar, { passive: true });
        window.addEventListener('resize', updateNavbarOffset);
        document.fonts?.ready?.then(updateNavbarOffset).catch(() => {});
    })();
</script>
<script>
    (() => {
        const form = document.getElementById('homeSearchForm');
        const input = document.getElementById('homeSearchInput');
        const suggestionsBox = document.getElementById('homeSearchSuggestions');
        const suggestionsRoute = "<?php echo e(route('public.search.suggestions')); ?>";
        const quickButtons = document.querySelectorAll('.quick-search');
        let timer = null;
        let controller = null;

        const hideSuggestions = () => {
            if (!suggestionsBox) return;
            suggestionsBox.innerHTML = '';
            suggestionsBox.classList.add('hidden');
        };

        const renderSuggestions = (suggestions) => {
            if (!suggestionsBox) return;
            suggestionsBox.innerHTML = '';

            if (!Array.isArray(suggestions) || suggestions.length === 0) {
                suggestionsBox.classList.add('hidden');
                return;
            }

            suggestions.forEach((suggestion) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'home-search-suggestion';
                button.textContent = String(suggestion || '');
                button.addEventListener('click', () => {
                    if (!input) return;
                    input.value = String(suggestion || '');
                    hideSuggestions();
                    form?.requestSubmit();
                });
                suggestionsBox.appendChild(button);
            });

            suggestionsBox.classList.remove('hidden');
        };

        const fetchSuggestions = (term) => {
            if (!suggestionsRoute || term.length < 2) {
                hideSuggestions();
                return;
            }

            if (controller) {
                controller.abort();
            }
            controller = new AbortController();

            fetch(`${suggestionsRoute}?termo=${encodeURIComponent(term)}`, {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                signal: controller.signal,
            })
                .then((response) => response.ok ? response.json() : { suggestions: [] })
                .then((data) => renderSuggestions(data?.suggestions || []))
                .catch((error) => {
                    if (error?.name !== 'AbortError') {
                        hideSuggestions();
                    }
                });
        };

        input?.addEventListener('input', (event) => {
            const term = String(event.target?.value || '').trim();
            if (timer) {
                clearTimeout(timer);
            }
            timer = setTimeout(() => fetchSuggestions(term), 200);
        });

        input?.addEventListener('focus', () => {
            const term = String(input.value || '').trim();
            if (term.length >= 2) {
                fetchSuggestions(term);
            }
        });

        document.addEventListener('click', (event) => {
            if (!suggestionsBox || !input) return;
            if (suggestionsBox.contains(event.target) || input.contains(event.target)) return;
            hideSuggestions();
        });

        quickButtons.forEach((button) => {
            button.addEventListener('click', () => {
                const value = button.dataset.medicine || '';
                if (!input || !form) return;
                input.value = value;
                form.requestSubmit();
            });
        });

        const provinciaSelect = document.getElementById('homeFilterProvincia');
        const distritoSelect = document.getElementById('homeFilterDistrito');
        const locationEndpoint = "<?php echo e(route('public.mozambique.locations')); ?>";
        const initialProvincia = "<?php echo e((string) request('provincia')); ?>";
        const initialDistrito = "<?php echo e((string) request('distrito')); ?>";

        const normalize = (value) => String(value || '').trim().toLowerCase();
        const appendOption = (select, value, label, selected = false, code = '') => {
            const option = document.createElement('option');
            option.value = value;
            option.textContent = label;
            if (code) {
                option.dataset.code = code;
            }
            if (selected) option.selected = true;
            select.appendChild(option);
        };

        const loadProvincias = async () => {
            if (!provinciaSelect || !distritoSelect || !locationEndpoint) return;
            try {
                const response = await fetch(locationEndpoint, {
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                if (!response.ok) return;
                const payload = await response.json();
                const provincias = Array.isArray(payload?.provincias) ? payload.provincias : [];
                if (provincias.length === 0) return;

                provinciaSelect.innerHTML = '';
                appendOption(provinciaSelect, '', 'Todas as províncias', initialProvincia === '');
                provincias.forEach((item) => {
                    const nome = String(item?.name || item || '').trim();
                    const codigo = String(item?.code || '').trim();
                    if (!nome) return;
                    const selected = normalize(initialProvincia) === normalize(nome);
                    appendOption(provinciaSelect, nome, nome, selected, codigo);
                });

                if (normalize(initialProvincia) !== '') {
                    const selectedOption = provinciaSelect.options[provinciaSelect.selectedIndex];
                    const selectedCode = selectedOption?.dataset?.code || '';
                    const selectedName = selectedOption?.value || initialProvincia;
                    await loadDistritosByProvincia(selectedCode, selectedName, initialDistrito);
                }
            } catch (error) {
                // fallback local já vem do HTML
            }
        };

        const loadDistritosByProvincia = async (provinceCode = '', provinceName = '', selectedDistrito = '') => {
            if (!distritoSelect || !locationEndpoint) return;
            const code = String(provinceCode || '').trim();
            const name = String(provinceName || '').trim();
            if (!code && !name) {
                distritoSelect.innerHTML = '';
                appendOption(distritoSelect, '', 'Todos os distritos', true);
                return;
            }
            try {
                const params = new URLSearchParams();
                if (code) params.set('province_code', code);
                if (name) params.set('province_name', name);

                const response = await fetch(`${locationEndpoint}?${params.toString()}`, {
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                if (!response.ok) return;
                const payload = await response.json();
                const distritos = Array.isArray(payload?.distritos) ? payload.distritos : [];
                distritoSelect.innerHTML = '';
                appendOption(distritoSelect, '', 'Todos os distritos', selectedDistrito === '');
                if (distritos.length === 0) return;
                distritos.forEach((item) => {
                    const nome = String(item?.name || item || '').trim();
                    if (!nome) return;
                    appendOption(
                        distritoSelect,
                        nome,
                        nome,
                        normalize(selectedDistrito) === normalize(nome),
                    );
                });
            } catch (error) {
                // mantém fallback local
            }
        };

        provinciaSelect?.addEventListener('change', () => {
            const selectedOption = provinciaSelect.options[provinciaSelect.selectedIndex];
            const selectedCode = selectedOption?.dataset?.code || '';
            const selectedName = selectedOption?.value || '';
            loadDistritosByProvincia(selectedCode, selectedName);
        });

        loadProvincias();
    })();
</script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views/pages/index.blade.php ENDPATH**/ ?>