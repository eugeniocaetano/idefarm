

<?php $__env->startSection('title', 'IdeFarm | Mapa de Calor de Demanda'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Inteligência</p>
            <h1 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">Mapa de Calor de Demanda</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Regiões com buscas sem resultado nos últimos 30 dias.</p>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-xs text-gray-500 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
            Período analisado: <?php echo e($since->format('d/m/Y')); ?> até hoje
        </div>
    </div>

    <section class="space-y-6">
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <div class="space-y-3">
                <div>
                    <h2 class="text-lg font-bold text-gray-800 dark:text-white">Hotspots de demanda</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Pesquise por coordenada e filtre por intensidade da procura.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2" data-admin-table-filter data-table-id="tabela-heatmap-hotspots">
                    <div class="relative">
                        <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text"
                               data-table-search
                               placeholder="Pesquisar coordenadas"
                               class="h-10 w-64 rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                    </div>
                    <select data-table-filter data-filter-key="intensity"
                            class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                        <option value="">Intensidade: todas</option>
                        <option value="alta">Alta</option>
                        <option value="media">Media</option>
                        <option value="baixa">Baixa</option>
                    </select>
                </div>
            </div>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm" id="tabela-heatmap-hotspots">
                    <thead class="bg-gray-50 text-left text-gray-600 dark:bg-gray-800/60 dark:text-gray-300">
                        <tr>
                            <th class="px-3 py-3">Localização</th>
                            <th class="px-3 py-3">Buscas sem resultado</th>
                            <th class="px-3 py-3">Intensidade</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        <?php $__empty_1 = true; $__currentLoopData = $hotspots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $spot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $intensity = $maxTotal > 0 ? ($spot->total / $maxTotal) : 0;
                                $width = max(10, (int) round($intensity * 100));
                                $intensityTier = $intensity >= 0.7 ? 'alta' : ($intensity >= 0.35 ? 'media' : 'baixa');
                            ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/60"
                                data-search-text="<?php echo e(strtolower(trim('lat '.$spot->lat_bucket.' lng '.$spot->lng_bucket))); ?>"
                                data-intensity="<?php echo e($intensityTier); ?>">
                                <td class="px-3 py-3 font-semibold text-gray-800 dark:text-white">Lat <?php echo e($spot->lat_bucket); ?>, Lng <?php echo e($spot->lng_bucket); ?></td>
                                <td class="px-3 py-3 text-gray-700 dark:text-gray-200"><?php echo e($spot->total); ?></td>
                                <td class="px-3 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="h-2 w-full max-w-[180px] rounded-full bg-gray-100 dark:bg-gray-800">
                                            <div class="h-2 rounded-full bg-brand-500" style="width: <?php echo e($width); ?>%"></div>
                                        </div>
                                        <span class="text-xs font-semibold text-gray-500 dark:text-gray-300"><?php echo e(ucfirst($intensityTier)); ?></span>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="3" class="px-3 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Sem dados suficientes para gerar o mapa de calor.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="w-full rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <div class="space-y-3">
                <div>
                    <h2 class="text-lg font-bold text-gray-800 dark:text-white">Medicamentos mais procurados</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Termos com maior número de buscas sem estoque.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2" data-admin-table-filter data-table-id="tabela-heatmap-termos">
                    <div class="relative">
                        <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text"
                               data-table-search
                               placeholder="Pesquisar termo"
                               class="h-10 w-full min-w-[220px] rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                    </div>
                    <select data-table-filter data-filter-key="tier"
                            class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                        <option value="">Volume: todos</option>
                        <option value="alto">Alto</option>
                        <option value="medio">Medio</option>
                        <option value="baixo">Baixo</option>
                    </select>
                </div>
            </div>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm" id="tabela-heatmap-termos">
                    <thead class="bg-gray-50 text-left text-gray-600 dark:bg-gray-800/60 dark:text-gray-300">
                        <tr>
                            <th class="px-3 py-3">Termo</th>
                            <th class="px-3 py-3 text-right">Ocorrências</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        <?php $__empty_1 = true; $__currentLoopData = $topTerms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $term): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $termTier = $term->total >= 20 ? 'alto' : ($term->total >= 8 ? 'medio' : 'baixo');
                            ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/60"
                                data-search-text="<?php echo e(strtolower(trim((string) $term->term))); ?>"
                                data-tier="<?php echo e($termTier); ?>">
                                <td class="px-3 py-3 font-semibold text-gray-800 dark:text-white"><?php echo e($term->term); ?></td>
                                <td class="px-3 py-3 text-right text-amber-600 font-semibold"><?php echo e($term->total); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="2" class="px-3 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Sem buscas registradas.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\admin\heatmap.blade.php ENDPATH**/ ?>