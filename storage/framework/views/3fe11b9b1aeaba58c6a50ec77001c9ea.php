

<?php $__env->startSection('title', 'IdeFarm | Gestão de Repasses'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $farmaciasPendentes = $eligible->getCollection()
        ->map(fn ($item) => trim((string) ($item->farmacia?->nome ?? '')))
        ->filter()
        ->unique()
        ->sort()
        ->values();
    $farmaciasHistorico = $payouts->getCollection()
        ->map(fn ($item) => trim((string) ($item->farmacia?->nome ?? '')))
        ->filter()
        ->unique()
        ->sort()
        ->values();
?>
<div class="min-w-0 space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Financeiro</p>
            <h1 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">Gestão de Repasses</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Autorize o envio do dinheiro após a confirmação do levantamento.</p>
        </div>
        <a href="<?php echo e(route('admin.split')); ?>"
           class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
            Ver Split de Pagamento
        </a>
    </div>

    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <div class="space-y-3">
            <div>
                <h2 class="text-lg font-bold text-gray-800 dark:text-white">Repasses pendentes</h2>
                <p class="text-xs text-gray-500 dark:text-gray-400">Taxa aplicada: <?php echo e(number_format($feePercent, 2, ',', '.')); ?>% (mín. MZN <?php echo e(number_format($feeMin, 2, ',', '.')); ?>)</p>
            </div>
            <div class="flex flex-wrap items-center gap-2" data-admin-table-filter data-table-id="tabela-repasses-pendentes">
                <div class="relative">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text"
                           data-table-search
                           placeholder="Pesquisar reserva ou farmácia"
                           class="h-10 w-64 rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                </div>
                <select data-table-filter data-filter-key="pharmacy"
                        class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                    <option value="">Farmacia: todas</option>
                    <?php $__currentLoopData = $farmaciasPendentes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $farmaciaNome): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($farmaciaNome); ?>"><?php echo e($farmaciaNome); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
        </div>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-sm" id="tabela-repasses-pendentes">
                <thead class="bg-gray-50 text-left text-gray-600 dark:bg-gray-800/60 dark:text-gray-300">
                    <tr>
                        <th class="px-3 py-3">Reserva</th>
                        <th class="px-3 py-3">Farmácia</th>
                        <th class="px-3 py-3">Total</th>
                        <th class="px-3 py-3">Comissão</th>
                        <th class="px-3 py-3">Repasse</th>
                        <th class="px-3 py-3 text-right">Ação</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    <?php $__empty_1 = true; $__currentLoopData = $eligible; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reserva): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $nomeFarmacia = trim((string) ($reserva->farmacia?->nome ?? 'Farmácia'));
                        ?>
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/60"
                            data-search-text="<?php echo e(strtolower(trim(($reserva->farmacia_reserva_id ?: $reserva->id).' '.$nomeFarmacia))); ?>"
                            data-pharmacy="<?php echo e($nomeFarmacia); ?>"
                            data-filter-date="<?php echo e(optional($reserva->atualizado_em ?: $reserva->criado_em)->format('Y-m-d H:i:s')); ?>">
                            <td class="px-3 py-3">#<?php echo e($reserva->farmacia_reserva_id ?: $reserva->id); ?></td>
                            <td class="px-3 py-3"><?php echo e($nomeFarmacia); ?></td>
                            <td class="px-3 py-3 font-semibold text-gray-800 dark:text-white">MZN <?php echo e(number_format((float) $reserva->total_bruto, 2, ',', '.')); ?></td>
                            <td class="px-3 py-3 text-brand-500">MZN <?php echo e(number_format((float) $reserva->taxa_plataforma, 2, ',', '.')); ?></td>
                            <td class="px-3 py-3 text-emerald-600">MZN <?php echo e(number_format((float) $reserva->total_liquido, 2, ',', '.')); ?></td>
                            <td class="px-3 py-3 text-right">
                                <form method="POST" action="<?php echo e(route('admin.repasses.autorizar')); ?>" class="inline-flex flex-wrap items-center justify-end gap-2">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="reserva_id" value="<?php echo e($reserva->id); ?>">
                                    <input type="text" name="observacao" placeholder="Observação" class="hidden 2xl:block h-9 w-40 rounded-md border border-gray-200 bg-white px-2 text-xs text-gray-700 dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                                    <button type="submit" class="rounded-md bg-brand-500 px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-600">
                                        Autorizar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="px-3 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                                Nenhuma reserva pendente de repasse.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            <?php echo e($eligible->links('vendor.pagination.idefarm-pt')); ?>

        </div>
    </section>

    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <div class="space-y-3">
            <h2 class="text-lg font-bold text-gray-800 dark:text-white">Histórico de repasses</h2>
            <div class="flex flex-wrap items-center gap-2" data-admin-table-filter data-table-id="tabela-repasses-historico">
                <div class="relative">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text"
                           data-table-search
                           placeholder="Pesquisar reserva ou farmácia"
                           class="h-10 w-64 rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                </div>
                <select data-table-filter data-filter-key="status"
                        class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                    <option value="">Todos os status</option>
                    <option value="autorizado">Autorizado</option>
                    <option value="pago">Pago</option>
                </select>
                <select data-table-filter data-filter-key="pharmacy"
                        class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                    <option value="">Farmacia: todas</option>
                    <?php $__currentLoopData = $farmaciasHistorico; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $farmaciaNome): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($farmaciaNome); ?>"><?php echo e($farmaciaNome); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
        </div>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-sm" id="tabela-repasses-historico">
                <thead class="bg-gray-50 text-left text-gray-600 dark:bg-gray-800/60 dark:text-gray-300">
                    <tr>
                        <th class="px-3 py-3">Reserva</th>
                        <th class="px-3 py-3">Farmácia</th>
                        <th class="px-3 py-3">Status</th>
                        <th class="px-3 py-3">Repasse</th>
                        <th class="px-3 py-3">Autorizado por</th>
                        <th class="px-3 py-3 text-right">Ação</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    <?php $__currentLoopData = $payouts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payout): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $nomeFarmacia = trim((string) ($payout->farmacia?->nome ?? 'Farmácia'));
                            $rowDate = $payout->pago_em ?: $payout->autorizado_em ?: $payout->created_at;
                        ?>
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/60"
                            data-search-text="<?php echo e(strtolower(trim(($payout->reserva?->farmacia_reserva_id ?: $payout->reserva_id).' '.$nomeFarmacia.' '.($payout->status ?? '')))); ?>"
                            data-pharmacy="<?php echo e($nomeFarmacia); ?>"
                            data-status="<?php echo e(strtolower((string) $payout->status)); ?>"
                            data-filter-date="<?php echo e(optional($rowDate)->format('Y-m-d H:i:s')); ?>">
                            <td class="px-3 py-3">#<?php echo e($payout->reserva?->farmacia_reserva_id ?: $payout->reserva_id); ?></td>
                            <td class="px-3 py-3"><?php echo e($nomeFarmacia); ?></td>
                            <td class="px-3 py-3">
                                <span class="rounded-full px-2 py-1 text-xs font-semibold <?php echo e($payout->status === 'pago' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300' : 'bg-amber-100 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300'); ?>">
                                    <?php echo e(ucfirst($payout->status)); ?>

                                </span>
                            </td>
                            <td class="px-3 py-3 text-emerald-600">MZN <?php echo e(number_format((float) $payout->total_liquido, 2, ',', '.')); ?></td>
                            <td class="px-3 py-3 text-gray-500 dark:text-gray-400"><?php echo e($payout->autorizadoPor?->name ?? '-'); ?></td>
                            <td class="px-3 py-3 text-right">
                                <?php if($payout->status !== 'pago'): ?>
                                    <form method="POST" action="<?php echo e(route('admin.repasses.pago', $payout)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="rounded-md border border-emerald-600 px-3 py-1.5 text-xs font-semibold text-emerald-600 hover:bg-emerald-600 hover:text-white">
                                            Marcar pago
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-xs text-gray-500 dark:text-gray-400">Pago em <?php echo e(optional($payout->pago_em)->format('d/m/Y')); ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            <?php echo e($payouts->links('vendor.pagination.idefarm-pt')); ?>

        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\admin\repasses.blade.php ENDPATH**/ ?>