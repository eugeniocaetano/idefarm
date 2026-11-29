

<?php $__env->startSection('title', 'IdeFarm | Inicio'); ?>
<?php $__env->startSection('hide_footer', '0'); ?>

<?php $__env->startPush('head'); ?>
<style>
    .hero-shell {
        background:
            radial-gradient(circle at 12% 18%, rgba(255, 211, 106, 0.25), transparent 28%),
            radial-gradient(circle at 88% 8%, rgba(30, 76, 154, 0.15), transparent 30%),
            linear-gradient(160deg, #ffffff 0%, #f8fbff 100%);
    }

    .lift-card {
        transition: transform 220ms ease, box-shadow 220ms ease;
    }

    .lift-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 24px rgba(30, 76, 154, 0.12);
    }

    .stat-value {
        font-variant-numeric: tabular-nums;
    }

    .comunicado-toast-progress {
        transition: width linear;
    }

    .caixa-sugestoes-busca {
        position: absolute;
        top: calc(100% + 8px);
        left: 0;
        right: 0;
        z-index: 40;
        background: #ffffff;
        border: 1px solid #d1d5db;
        border-radius: 12px;
        box-shadow: 0 12px 28px rgba(16, 24, 40, 0.12);
        max-height: 280px;
        overflow-y: auto;
    }

    .item-sugestao-busca {
        width: 100%;
        text-align: left;
        padding: 10px 14px;
        font-size: 0.875rem;
        color: #1f2937;
        background: transparent;
        border: 0;
    }

    .item-sugestao-busca:hover {
        background: #f3f4f6;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<?php if(!empty($comunicadoAtivo)): ?>
<div id="comunicadoToast"
    class="sticky top-24 z-20 w-full max-w-md ml-auto mb-4 bg-white border border-ideBlue/20 border-l-4 border-l-ideYellow rounded-xl shadow-xl overflow-hidden pointer-events-auto"
    data-duration="<?php echo e(in_array((int) ($comunicadoAtivo->duracao_toast_segundos ?? 12), [8, 12, 20], true) ? ((int) $comunicadoAtivo->duracao_toast_segundos * 1000) : 12000); ?>">
    <div class="p-4">
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-ideBlue">Comunicado da plataforma</p>
                <h2 class="text-base font-bold text-ideBlueDark mt-1"><?php echo e($comunicadoAtivo->titulo); ?></h2>
            </div>
            <button type="button"
                id="closeComunicadoToast"
                onclick="document.getElementById('comunicadoToast')?.remove(); document.getElementById('comunicadoToastSpacer')?.remove();"
                class="text-gray-500 hover:text-gray-700 transition"
                aria-label="Fechar comunicado">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <p class="text-sm text-gray-700 mt-2"><?php echo e($comunicadoAtivo->mensagem); ?></p>
        <p class="text-xs text-gray-500 mt-3">
            <?php if($comunicadoAtivo->inicio_em): ?>
            In�cio: <?php echo e($comunicadoAtivo->inicio_em->format('d/m/Y H:i')); ?>

            <?php endif; ?>
            <?php if($comunicadoAtivo->fim_em): ?>
            | Fim: <?php echo e($comunicadoAtivo->fim_em->format('d/m/Y H:i')); ?>

            <?php endif; ?>
        </p>
    </div>
    <div id="comunicadoToastProgress" class="comunicado-toast-progress h-1 bg-ideBlue w-full"></div>
</div>
<?php endif; ?>
<section class="hero-shell card-pro p-5 sm:p-7 lg:p-14 text-center mb-10">


    <h1 class="text-2xl sm:text-3xl lg:text-5xl font-extrabold text-ideBlueDark max-w-4xl mx-auto leading-tight mb-4">
        Encontre medicamentos em farm�cias proximas com rapidez, clareza e confianca
    </h1>

    <p class="text-gray-600 max-w-3xl mx-auto mb-6 sm:mb-8 text-sm sm:text-base lg:text-lg">
        Pesquise pelo nome do f�rmaco e veja onde h� disponibilidade, pre�o, hor�rio de funcionamento
        e localiza��o no mapa, sem precisar iniciar sess�o para consultar.
    </p>

    <form id="homeSearchForm" action="<?php echo e(route('public.search')); ?>" method="GET" class="w-full max-w-3xl mx-auto">
        <div class="relative">
            <div class="flex items-center bg-white rounded-full shadow-lg overflow-hidden border border-ideBlue/20">
            <input
                type="text"
                name="q"
                id="homeSearchInput"
                value="<?php echo e(old('q')); ?>"
                placeholder="Digite o nome do medicamento..."
                class="w-full px-6 py-4 text-gray-700 focus:outline-none"
                required>
            <div id="homeSearchSuggestions" class="caixa-sugestoes-busca hidden" role="listbox" aria-label="Sugest�es de busca"></div>
            <button
                type="submit"
                class="bg-ideBlueDark text-white px-8 py-4 hover:bg-ideBlue transition font-semibold">
                Buscar
            </button>
            </div>
        </div>
    </form>


    <div class="mt-6">
        <p class="text-xs text-gray-500 mb-2">Mais pesquisados:</p>
        <div class="flex flex-wrap justify-center gap-2">
            <?php $__currentLoopData = ($searchSuggestions ?? collect())->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $suggestion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <button type="button"
                class="quick-search px-3 py-1.5 rounded-full text-xs border border-ideBlue/30 text-ideBlue hover:bg-ideBlue hover:text-white transition"
                data-medicine="<?php echo e($suggestion); ?>">
                <?php echo e($suggestion); ?>

            </button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<section class="grid md:grid-cols-2 gap-6 mb-10">
    <article class="card-pro p-6 lg:p-7">
        <h3 class="text-xl font-extrabold text-ideBlueDark mb-4">O que voc� v� nos resultados</h3>
        <ul class="space-y-2 text-sm text-gray-700">
            <li class="flex items-start gap-2"><i class="bi bi-geo-alt-fill text-ideBlue mt-0.5"></i>Farm�cias com endere�o e localiza��o no mapa.</li>
            <li class="flex items-start gap-2"><i class="bi bi-clock-fill text-ideBlue mt-0.5"></i>Horario de funcionamento para planear a coleta.</li>
            <li class="flex items-start gap-2"><i class="bi bi-cash-stack text-ideBlue mt-0.5"></i>Comparativo de preco e disponibilidade em estoque.</li>
            <li class="flex items-start gap-2"><i class="bi bi-file-earmark-medical-fill text-ideBlue mt-0.5"></i>Indicacao se o f�rmaco exige receita.</li>
        </ul>
    </article>

    <article class="card-pro p-6 lg:p-7">
        <h3 class="text-xl font-extrabold text-ideBlueDark mb-4">Como usar melhor a busca</h3>
        <ul class="space-y-2 text-sm text-gray-700">
            <li class="flex items-start gap-2"><i class="bi bi-search text-ideBlue mt-0.5"></i>Pesquise pelo nome comercial ou nome generico.</li>
            <li class="flex items-start gap-2"><i class="bi bi-funnel-fill text-ideBlue mt-0.5"></i>Filtre por dosagem e compare opcoes proximas.</li>
            <li class="flex items-start gap-2"><i class="bi bi-person-check-fill text-ideBlue mt-0.5"></i>Consulta e aberta; reserva exige autenticacao.</li>
            <li class="flex items-start gap-2"><i class="bi bi-shield-check text-ideBlue mt-0.5"></i>Verifique validade e disponibilidade antes de deslocar.</li>
        </ul>
    </article>
</section>

<section class="grid md:grid-cols-3 gap-6 mb-10">
    <article class="card-pro p-6 lift-card">
        <h3 class="text-xl font-bold text-ideBlueDark mb-3">Para pacientes</h3>
        <p class="text-gray-600 leading-relaxed">
            Pesquise f�rmacos de forma simples, compare disponibilidade entre farm�cias e ganhe tempo.
        </p>
    </article>

    <article class="card-pro p-6 lift-card">
        <h3 class="text-xl font-bold text-ideBlueDark mb-3">Para farm�cias</h3>
        <p class="text-gray-600 leading-relaxed">
            Organize cat�logo, estoque e pre�os em um painel profissional com dados atualizados.
        </p>
    </article>

    <article class="card-pro p-6 lift-card">
        <h3 class="text-xl font-bold text-ideBlueDark mb-3">Para administradores</h3>
        <p class="text-gray-600 leading-relaxed">
            Acompanhe crescimento da rede, aprove cadastros e monitore indicadores em tempo real.
        </p>
    </article>
</section>

<section id="como-funciona" class="card-pro p-6 lg:p-8 mb-10">
    <h2 class="text-2xl font-extrabold text-ideBlueDark mb-5 text-center">Como funciona</h2>
    <div class="grid md:grid-cols-3 gap-5">
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-ideBlueDark text-white font-bold mb-3">1</span>
            <h3 class="font-bold text-ideBlueDark mb-2">Pesquise o f�rmaco</h3>
            <p class="text-sm text-gray-600">Digite o nome do medicamento e visualize op��es dispon�veis perto de si.</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-ideBlueDark text-white font-bold mb-3">2</span>
            <h3 class="font-bold text-ideBlueDark mb-2">Compare e escolha</h3>
            <p class="text-sm text-gray-600">Analise pre�o, estoque, hor�rio de funcionamento e localiza��o no mapa.</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-ideBlueDark text-white font-bold mb-3">3</span>
            <h3 class="font-bold text-ideBlueDark mb-2">Reserve com seguran�a</h3>
            <p class="text-sm text-gray-600">Ao decidir, inicie sess�o e conclua a reserva para levantamento na farm�cia.</p>
        </div>
    </div>
</section>

<section class="grid lg:grid-cols-2 gap-6 mb-2">
    <article class="card-pro p-6 lg:p-8 bg-white">
        <h3 class="text-2xl font-extrabold text-ideBlueDark mb-3">Farm�cia</h3>
        <p class="text-gray-600 mb-5">
            Integre sua farm�cia na rede, aumente visibilidade e gerencie o cat�logo com dados em tempo real.
        </p>
        <a href="<?php echo e(route('register.pharmacy')); ?>"
            class="inline-flex items-center bg-ideBlueDark text-white px-5 py-2.5 rounded-lg font-semibold hover:bg-ideBlue transition">
            Cadastrar farm�cia
        </a>
    </article>

    <article class="card-pro p-6 lg:p-8">
        <h3 class="text-2xl font-extrabold text-ideBlueDark mb-3">Qualidade e confianca</h3>
        <ul class="space-y-2 text-sm text-gray-700">
            <li class="flex items-start gap-2"><i class="bi bi-check-circle-fill text-[#F2A93B] mt-0.5"></i>Resultados com endere�o e horario da farm�cia.</li>
            <li class="flex items-start gap-2"><i class="bi bi-check-circle-fill text-[#F2A93B] mt-0.5"></i>Comparacao de disponibilidade por estabelecimento.</li>
            <li class="flex items-start gap-2"><i class="bi bi-check-circle-fill text-[#F2A93B] mt-0.5"></i>Fluxo de reserva com autenticacao para mais seguran�a.</li>
        </ul>
    </article>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script id="home-search-suggestions-data" type="application/json">
<?php echo json_encode(collect($searchSuggestions ?? [])->take(5)->values(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>

</script>
<script>
    const homeSearchForm = document.getElementById('homeSearchForm');
    const homeSearchInput = document.getElementById('homeSearchInput');
    const homeSearchSuggestions = document.getElementById('homeSearchSuggestions');
    const rotaSugestoesPublicas = <?php echo json_encode(route('public.search.suggestions'), 15, 512) ?>;
    const examples = JSON.parse(document.getElementById('home-search-suggestions-data')?.textContent || '[]');
    let i = 0;
    let temporizadorSugestoes = null;
    let requisicaoSugestoes = null;

    const esconderSugestoes = () => {
        if (!homeSearchSuggestions) return;
        homeSearchSuggestions.innerHTML = '';
        homeSearchSuggestions.classList.add('hidden');
    };

    const renderizarSugestoes = (sugestoes) => {
        if (!homeSearchSuggestions) return;
        homeSearchSuggestions.innerHTML = '';

        if (!Array.isArray(sugestoes) || sugestoes.length === 0) {
            homeSearchSuggestions.classList.add('hidden');
            return;
        }

        sugestoes.forEach((sugestao) => {
            const botao = document.createElement('button');
            botao.type = 'button';
            botao.className = 'item-sugestao-busca';
            botao.textContent = String(sugestao || '');
            botao.addEventListener('click', () => {
                if (!homeSearchInput) return;
                homeSearchInput.value = String(sugestao || '');
                esconderSugestoes();
                homeSearchForm?.requestSubmit();
            });
            homeSearchSuggestions.appendChild(botao);
        });

        homeSearchSuggestions.classList.remove('hidden');
    };

    const buscarSugestoes = (termo) => {
        if (!rotaSugestoesPublicas || termo.length < 2) {
            esconderSugestoes();
            return;
        }

        if (requisicaoSugestoes) {
            requisicaoSugestoes.abort();
        }
        requisicaoSugestoes = new AbortController();

        fetch(`${rotaSugestoesPublicas}?termo=${encodeURIComponent(termo)}`, {
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            signal: requisicaoSugestoes.signal,
        })
            .then((resposta) => resposta.ok ? resposta.json() : { suggestions: [] })
            .then((dados) => renderizarSugestoes(dados?.suggestions || []))
            .catch((erro) => {
                if (erro?.name !== 'AbortError') {
                    esconderSugestoes();
                }
            });
    };

    setInterval(() => {
        if (!homeSearchInput || examples.length === 0 || homeSearchInput.value.trim() !== '' || document.activeElement === homeSearchInput) {
            return;
        }
        i = (i + 1) % examples.length;
        homeSearchInput.placeholder = `Ex: ${examples[i]}`;
    }, 2400);

    document.querySelectorAll('.quick-search').forEach((item) => {
        item.addEventListener('click', () => {
            if (!homeSearchInput) return;
            homeSearchInput.value = item.dataset.medicine || '';
            if (homeSearchInput.value.trim() === '') return;
            homeSearchForm?.submit();
        });
    });

    homeSearchInput?.addEventListener('input', (evento) => {
        const termo = String(evento.target?.value || '').trim();
        if (temporizadorSugestoes) {
            clearTimeout(temporizadorSugestoes);
        }
        temporizadorSugestoes = setTimeout(() => {
            buscarSugestoes(termo);
        }, 200);
    });

    homeSearchInput?.addEventListener('focus', () => {
        const termoAtual = String(homeSearchInput.value || '').trim();
        if (termoAtual.length >= 2) {
            buscarSugestoes(termoAtual);
        }
    });

    document.addEventListener('click', (evento) => {
        if (!homeSearchSuggestions || !homeSearchInput) return;
        if (homeSearchSuggestions.contains(evento.target) || homeSearchInput.contains(evento.target)) return;
        esconderSugestoes();
    });

    const comunicadoToast = document.getElementById('comunicadoToast');
    const closeComunicadoToast = document.getElementById('closeComunicadoToast');
    const comunicadoToastProgress = document.getElementById('comunicadoToastProgress');

    if (comunicadoToast) {
        const configuredDuration = Number(comunicadoToast.dataset.duration || 12000);
        const duration = Number.isFinite(configuredDuration) ? Math.max(12000, configuredDuration) : 12000;
        let remaining = duration;
        let startTime = Date.now();
        let timerId = null;

        const closeToast = () => {
            comunicadoToast.style.transition = 'opacity 220ms ease, transform 220ms ease';
            comunicadoToast.style.opacity = '0';
            comunicadoToast.style.transform = 'translateY(-6px)';
            setTimeout(() => {
                comunicadoToast.remove();
                document.getElementById('comunicadoToastSpacer')?.remove();
            }, 230);
        };
        window.closeHomeComunicadoToast = () => {
            clearTimeout(timerId);
            closeToast();
        };

        const runTimer = () => {
            startTime = Date.now();
            if (comunicadoToastProgress) {
                comunicadoToastProgress.style.transitionDuration = `${remaining}ms`;
                requestAnimationFrame(() => {
                    comunicadoToastProgress.style.width = '0%';
                });
            }
            timerId = setTimeout(closeToast, remaining);
        };

        const pauseTimer = () => {
            clearTimeout(timerId);
            const elapsed = Date.now() - startTime;
            remaining = Math.max(0, remaining - elapsed);
            if (comunicadoToastProgress) {
                const ratio = duration > 0 ? (remaining / duration) * 100 : 0;
                comunicadoToastProgress.style.transitionDuration = '0ms';
                comunicadoToastProgress.style.width = `${ratio}%`;
            }
        };

        const resumeTimer = () => {
            if (remaining <= 0) {
                closeToast();
                return;
            }
            runTimer();
        };

        runTimer();
        comunicadoToast.addEventListener('mouseenter', pauseTimer);
        comunicadoToast.addEventListener('mouseleave', resumeTimer);
        closeComunicadoToast?.addEventListener('click', window.closeHomeComunicadoToast);
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\pages\home.blade.php ENDPATH**/ ?>