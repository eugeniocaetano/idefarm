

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

    <section class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <h2 class="text-lg font-bold text-gray-800 dark:text-white">Hotspots de demanda</h2>
            <div class="mt-4 space-y-3">
                <?php $__empty_1 = true; $__currentLoopData = $hotspots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $spot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $intensity = $maxTotal > 0 ? ($spot->total / $maxTotal) : 0;
                        $width = max(10, (int) round($intensity * 100));
                    ?>
                    <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-800">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-semibold text-gray-800 dark:text-white">Lat <?php echo e($spot->lat_bucket); ?>, Lng <?php echo e($spot->lng_bucket); ?></p>
                            <span class="text-xs text-gray-500 dark:text-gray-400"><?php echo e($spot->total); ?> buscas sem resultado</span>
                        </div>
                        <div class="mt-3 h-2 w-full rounded-full bg-gray-100 dark:bg-gray-800">
                            <div class="h-2 rounded-full bg-brand-500" style="width: <?php echo e($width); ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Sem dados suficientes para gerar o mapa de calor.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <h2 class="text-lg font-bold text-gray-800 dark:text-white">Medicamentos mais procurados</h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Termos com maior número de buscas sem estoque.</p>
            <div class="mt-4 space-y-3">
                <?php $__empty_1 = true; $__currentLoopData = $topTerms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $term): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex items-center justify-between rounded-xl border border-gray-200 px-3 py-2 dark:border-gray-800">
                        <span class="text-sm font-semibold text-gray-800 dark:text-white"><?php echo e($term->term); ?></span>
                        <span class="text-xs font-semibold text-amber-600"><?php echo e($term->total); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Sem buscas registradas.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views/admin/heatmap.blade.php ENDPATH**/ ?>