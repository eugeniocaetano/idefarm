

<?php $__env->startSection('title', 'IdeFarm | Split de Pagamento'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Financeiro</p>
            <h1 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">Split de Pagamento</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Visualize o valor total, comissão da plataforma e repasse às farmácias.</p>
        </div>
        <a href="<?php echo e(route('admin.repasses')); ?>"
           class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-semibold text-white shadow-theme-xs hover:bg-brand-600">
            Ir para Repasses
        </a>
    </div>

    <section class="grid gap-4 md:grid-cols-3">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Total bruto</p>
            <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white">MZN <?php echo e(number_format($totais['bruto'] ?? 0, 2, ',', '.')); ?></h3>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Comissão da plataforma</p>
            <h3 class="mt-2 text-2xl font-bold text-brand-500">MZN <?php echo e(number_format($totais['taxa'] ?? 0, 2, ',', '.')); ?></h3>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Taxa: <?php echo e(number_format($feePercent, 2, ',', '.')); ?>% (mín. MZN <?php echo e(number_format($feeMin, 2, ',', '.')); ?>)</p>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Repasses às farmácias</p>
            <h3 class="mt-2 text-2xl font-bold text-emerald-600">MZN <?php echo e(number_format($totais['liquido'] ?? 0, 2, ',', '.')); ?></h3>
        </div>
    </section>

    <section class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <h2 class="text-lg font-bold text-gray-800 dark:text-white">Resumo por farmácia</h2>
            <div class="mt-4 space-y-3">
                <?php $__empty_1 = true; $__currentLoopData = $splitPorFarmacia; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $linha): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-800">
                        <div class="flex items-center justify-between">
                            <p class="font-semibold text-gray-800 dark:text-white"><?php echo e($linha->farmacia?->nome ?? 'Farmácia'); ?></p>
                            <span class="text-xs text-gray-500 dark:text-gray-400">Total bruto: MZN <?php echo e(number_format((float) $linha->total_bruto, 2, ',', '.')); ?></span>
                        </div>
                        <div class="mt-2 flex items-center justify-between text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Comissão</span>
                            <span class="font-semibold text-brand-500">MZN <?php echo e(number_format((float) $linha->taxa_plataforma, 2, ',', '.')); ?></span>
                        </div>
                        <div class="mt-1 flex items-center justify-between text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Repasse</span>
                            <span class="font-semibold text-emerald-600">MZN <?php echo e(number_format((float) $linha->total_liquido, 2, ',', '.')); ?></span>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Sem dados financeiros disponíveis.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                <h2 class="text-lg font-bold text-gray-800 dark:text-white">Detalhe por reserva</h2>
                <div class="flex flex-wrap items-center gap-2" data-admin-table-filter data-table-id="tabela-split-reservas">
                    <div class="relative">
                        <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text"
                               data-table-search
                               placeholder="Pesquisar reserva ou farmácia"
                               class="h-10 w-64 rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                    </div>
                </div>
            </div>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm" id="tabela-split-reservas">
                    <thead class="bg-gray-50 text-left text-gray-600 dark:bg-gray-800/60 dark:text-gray-300">
                        <tr>
                            <th class="px-3 py-3">Reserva</th>
                            <th class="px-3 py-3">Farmácia</th>
                            <th class="px-3 py-3">Total</th>
                            <th class="px-3 py-3">Comissão</th>
                            <th class="px-3 py-3">Repasse</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        <?php $__currentLoopData = $splitReservas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reserva): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/60">
                                <td class="px-3 py-3">#<?php echo e($reserva->farmacia_reserva_id ?: $reserva->id); ?></td>
                                <td class="px-3 py-3"><?php echo e($reserva->farmacia?->nome ?? 'Farmácia'); ?></td>
                                <td class="px-3 py-3 font-semibold text-gray-800 dark:text-white">MZN <?php echo e(number_format((float) $reserva->total_bruto, 2, ',', '.')); ?></td>
                                <td class="px-3 py-3 text-brand-500">MZN <?php echo e(number_format((float) $reserva->taxa_plataforma, 2, ',', '.')); ?></td>
                                <td class="px-3 py-3 text-emerald-600">MZN <?php echo e(number_format((float) $reserva->total_liquido, 2, ',', '.')); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                <?php echo e($splitReservas->links('vendor.pagination.idefarm-pt')); ?>

            </div>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views/admin/split-pagamento.blade.php ENDPATH**/ ?>