

<?php $__env->startSection('title', 'IdeFarm | Saúde do Sistema'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $totalPendenciasCriticas =
        (int) $farmaciasPendentesAntigas->count()
        + (int) $farmaciasSemLocalizacao->count()
        + (int) $farmaciasSemHorario->count();
    $totalPendenciasCatalogo =
        (int) $farmacosSemCategoria->count()
        + (int) $farmacosSemValidade->count()
        + (int) $farmacosPossivelmenteDuplicados->count();
    $nivelRisco = $totalPendenciasCriticas >= 15
        ? 'Alto'
        : ($totalPendenciasCriticas >= 5 ? 'Médio' : 'Baixo');
    $badgeRisco = $nivelRisco === 'Alto'
        ? 'bg-red-100 text-red-700 dark:bg-red-500/15 dark:text-red-300'
        : ($nivelRisco === 'Médio'
            ? 'bg-amber-100 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300'
            : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300');
?>

<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Governança</p>
            <h1 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">Saúde do Sistema</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Indicadores de qualidade de dados e pendências administrativas.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="<?php echo e(route('admin.dashboard')); ?>"
               class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                Voltar ao painel
            </a>
            <a href="<?php echo e(route('admin.saude.exportar_csv')); ?>"
               class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-semibold text-white shadow-theme-xs hover:bg-brand-600">
                Exportar CSV
            </a>
        </div>
    </div>

    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <?php $__currentLoopData = $resumoSaude; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $titulo => $quantidade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
                <p class="text-sm text-gray-500 dark:text-gray-400"><?php echo e($titulo); ?></p>
                <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white"><?php echo e($quantidade); ?></h3>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </section>

    <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-lg font-bold text-gray-800 dark:text-white">Indicadores críticos</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">Acompanhe o risco operacional e as pendências.</p>
            </div>
            <span class="rounded-full px-3 py-1 text-xs font-semibold <?php echo e($badgeRisco); ?>">Risco <?php echo e($nivelRisco); ?></span>
        </div>

        <div class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-gray-800 dark:bg-gray-800/60">
                <small class="text-gray-500 dark:text-gray-400">Pendências críticas (farmácias)</small>
                <h3 class="mt-2 text-2xl font-bold text-red-600"><?php echo e($totalPendenciasCriticas); ?></h3>
            </div>
            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-gray-800 dark:bg-gray-800/60">
                <small class="text-gray-500 dark:text-gray-400">Pendências de catálogo</small>
                <h3 class="mt-2 text-2xl font-bold text-amber-600"><?php echo e($totalPendenciasCatalogo); ?></h3>
            </div>
            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-gray-800 dark:bg-gray-800/60">
                <small class="text-gray-500 dark:text-gray-400">Farmácias pendentes +3 dias</small>
                <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white"><?php echo e($farmaciasPendentesAntigas->count()); ?></h3>
            </div>
            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-gray-800 dark:bg-gray-800/60">
                <small class="text-gray-500 dark:text-gray-400">Ação recomendada</small>
                <p class="mt-2 text-sm font-semibold text-gray-800 dark:text-gray-100">
                    <?php echo e($farmaciasPendentesAntigas->count() > 0 ? 'Priorizar aprovação/bloqueio de farmácias pendentes.' : 'Manter monitoramento e saneamento de catálogo.'); ?>

                </p>
            </div>
        </div>

        <div class="mt-6 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-xs text-gray-500 dark:text-gray-400">Use o filtro para localizar registros rapidamente.</p>
            <div class="relative">
                <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input id="admin-health-search" type="text" placeholder="Pesquisar por farmácia ou fármaco"
                       class="h-10 w-72 rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900 dark:text-white">
            </div>
        </div>
    </section>

    <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <h2 class="text-lg font-bold text-gray-800 dark:text-white">Farmácias pendentes há mais de 3 dias</h2>
        <?php if($farmaciasPendentesAntigas->isEmpty()): ?>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Sem pendências antigas de aprovação.</p>
        <?php else: ?>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600 dark:bg-gray-800/60 dark:text-gray-300">
                        <tr>
                            <th class="px-3 py-3">Farmácia</th>
                            <th class="px-3 py-3">Licença</th>
                            <th class="px-3 py-3">Dias pendente</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        <?php $__currentLoopData = $farmaciasPendentesAntigas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $farmacia): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/60" data-filter-item>
                                <td class="px-3 py-3" data-filter-text><?php echo e($farmacia->nome); ?></td>
                                <td class="px-3 py-3" data-filter-text><?php echo e($farmacia->numero_licenca ?: $farmacia->cnpj ?: 'N/A'); ?></td>
                                <td class="px-3 py-3 font-semibold text-amber-600"><?php echo e($farmacia->dias_pendente); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <h3 class="text-lg font-bold text-gray-800 dark:text-white">Farmácias sem geolocalização</h3>
            <?php if($farmaciasSemLocalizacao->isEmpty()): ?>
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Todas as farmácias possuem coordenadas.</p>
            <?php else: ?>
                <ul class="mt-4 space-y-2 text-sm">
                    <?php $__currentLoopData = $farmaciasSemLocalizacao; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $farmacia): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-gray-700 dark:border-gray-800 dark:bg-gray-800/60 dark:text-gray-200" data-filter-item>
                            <span data-filter-text><?php echo e($farmacia->nome); ?></span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">(<?php echo e($farmacia->numero_licenca ?: 'Sem licença'); ?>)</span>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            <?php endif; ?>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <h3 class="text-lg font-bold text-gray-800 dark:text-white">Farmácias sem horário completo</h3>
            <?php if($farmaciasSemHorario->isEmpty()): ?>
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Todas as farmácias possuem horário completo.</p>
            <?php else: ?>
                <ul class="mt-4 space-y-2 text-sm">
                    <?php $__currentLoopData = $farmaciasSemHorario; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $farmacia): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-gray-700 dark:border-gray-800 dark:bg-gray-800/60 dark:text-gray-200" data-filter-item>
                            <span data-filter-text><?php echo e($farmacia->nome); ?></span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">(<?php echo e($farmacia->numero_licenca ?: 'Sem licença'); ?>)</span>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            <?php endif; ?>
        </div>
    </section>

    <section class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <h3 class="text-lg font-bold text-gray-800 dark:text-white">Fármacos sem categoria</h3>
            <?php if($farmacosSemCategoria->isEmpty()): ?>
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Todos os fármacos possuem categoria.</p>
            <?php else: ?>
                <ul class="mt-4 space-y-2 text-sm">
                    <?php $__currentLoopData = $farmacosSemCategoria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $farmaco): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-gray-700 dark:border-gray-800 dark:bg-gray-800/60 dark:text-gray-200" data-filter-item>
                            <span data-filter-text><?php echo e($farmaco->nome ?: $farmaco->name); ?></span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">(ID <?php echo e($farmaco->id); ?>)</span>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            <?php endif; ?>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <h3 class="text-lg font-bold text-gray-800 dark:text-white">Fármacos sem validade</h3>
            <?php if($farmacosSemValidade->isEmpty()): ?>
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Todos os fármacos possuem validade.</p>
            <?php else: ?>
                <ul class="mt-4 space-y-2 text-sm">
                    <?php $__currentLoopData = $farmacosSemValidade; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $farmaco): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-gray-700 dark:border-gray-800 dark:bg-gray-800/60 dark:text-gray-200" data-filter-item>
                            <span data-filter-text><?php echo e($farmaco->nome ?: $farmaco->name); ?></span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">(ID <?php echo e($farmaco->id); ?>)</span>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            <?php endif; ?>
        </div>
    </section>

    <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <h2 class="text-lg font-bold text-gray-800 dark:text-white">Nomes de fármacos possivelmente duplicados</h2>
        <?php if($farmacosPossivelmenteDuplicados->isEmpty()): ?>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Nenhuma duplicidade aparente encontrada.</p>
        <?php else: ?>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600 dark:bg-gray-800/60 dark:text-gray-300">
                        <tr>
                            <th class="px-3 py-3">Nome normalizado</th>
                            <th class="px-3 py-3">Ocorrências</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        <?php $__currentLoopData = $farmacosPossivelmenteDuplicados; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/60" data-filter-item>
                                <td class="px-3 py-3" data-filter-text><?php echo e($item->chave); ?></td>
                                <td class="px-3 py-3 font-semibold text-amber-600"><?php echo e($item->quantidade); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    (() => {
        const input = document.getElementById('admin-health-search');
        const items = Array.from(document.querySelectorAll('[data-filter-item]'));
        if (!input || items.length === 0) return;

        const normalize = (value) => String(value || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');

        const applyFilter = () => {
            const query = normalize(input.value);
            items.forEach((item) => {
                const text = normalize(item.textContent);
                const shouldShow = !query || text.includes(query);
                item.classList.toggle('hidden', !shouldShow);
            });
        };

        input.addEventListener('input', applyFilter);
        applyFilter();
    })();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views/admin/saude-sistema.blade.php ENDPATH**/ ?>