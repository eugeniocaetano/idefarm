

<?php $__env->startSection('title', 'IdeFarm | Ranking de Performance'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $performanceCities = $ranking
        ->map(fn ($item) => trim((string) ($item->farmacia?->cidade ?? '')))
        ->filter()
        ->unique()
        ->sort()
        ->values();
?>
<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Inteligência</p>
            <h1 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">Ranking de Performance</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Farmácias que atendem mais rápido e com maior taxa de conclusão (sem avaliações registradas).</p>
        </div>
        <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-600 dark:bg-brand-500/15 dark:text-brand-300">Score combinado</span>
    </div>

    <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <div class="space-y-3">
            <h2 class="text-lg font-bold text-gray-800 dark:text-white">Lista de performance</h2>
            <div class="flex flex-wrap items-center gap-2" data-admin-table-filter data-table-id="tabela-performance">
                <div class="relative">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text"
                           data-table-search
                           placeholder="Pesquisar farmácia"
                           class="h-10 w-64 rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                </div>
                <select data-table-filter data-filter-key="city"
                        class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                    <option value="">Cidade: todas</option>
                    <?php $__currentLoopData = $performanceCities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $city): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($city); ?>"><?php echo e($city); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <select data-table-filter data-filter-key="tier"
                        class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                    <option value="">Taxa: todas</option>
                    <option value="alta">Alta (>= 80%)</option>
                    <option value="media">Media (50% a 79,9%)</option>
                    <option value="baixa">Baixa (&lt; 50%)</option>
                </select>
            </div>
        </div>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-sm" id="tabela-performance">
                <thead class="bg-gray-50 text-left text-gray-600 dark:bg-gray-800/60 dark:text-gray-300">
                    <tr>
                        <th class="px-3 py-3">Posição</th>
                        <th class="px-3 py-3">Farmácia</th>
                        <th class="px-3 py-3">Reservas</th>
                        <th class="px-3 py-3">Levantadas</th>
                        <th class="px-3 py-3">Tempo médio (min)</th>
                        <th class="px-3 py-3">Taxa de conclusão</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    <?php $__empty_1 = true; $__currentLoopData = $ranking; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $city = trim((string) ($item->farmacia?->cidade ?? ''));
                            $taxa = (float) $item->taxa_conclusao;
                            $tier = $taxa >= 0.8 ? 'alta' : ($taxa >= 0.5 ? 'media' : 'baixa');
                        ?>
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/60"
                            data-search-text="<?php echo e(strtolower(trim(($item->farmacia?->nome ?? '').' '.($item->farmacia?->cidade ?? '').' '.($index + 1)))); ?>"
                            data-city="<?php echo e($city); ?>"
                            data-tier="<?php echo e($tier); ?>">
                            <td class="px-3 py-3 font-semibold text-gray-800 dark:text-white">#<?php echo e($index + 1); ?></td>
                            <td class="px-3 py-3">
                                <p class="font-semibold text-gray-800 dark:text-white"><?php echo e($item->farmacia?->nome ?? 'Farmácia'); ?></p>
                                <p class="text-xs text-gray-500 dark:text-gray-400"><?php echo e($item->farmacia?->cidade ?: 'Cidade não informada'); ?></p>
                            </td>
                            <td class="px-3 py-3 text-gray-700 dark:text-gray-200"><?php echo e($item->total_reservas); ?></td>
                            <td class="px-3 py-3 text-emerald-600 font-semibold"><?php echo e($item->levantadas); ?></td>
                            <td class="px-3 py-3 text-gray-700 dark:text-gray-200">
                                <?php echo e($item->tempo_medio_min !== null ? number_format($item->tempo_medio_min, 1, ',', '.') : 'N/A'); ?>

                            </td>
                            <td class="px-3 py-3">
                                <span class="rounded-full bg-emerald-100 px-2 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300">
                                    <?php echo e(number_format($item->taxa_conclusao * 100, 1, ',', '.')); ?>%
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="px-3 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                                Sem dados de performance disponíveis.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\admin\performance.blade.php ENDPATH**/ ?>