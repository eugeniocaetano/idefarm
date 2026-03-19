

<?php $__env->startSection('title', 'IdeFarm | Logs do Sistema'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Sistema</p>
            <h1 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">Logs de Atividade</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Registros de alterações de preço e status de reserva.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2" data-admin-table-filter data-table-id="tabela-logs">
            <div class="relative">
                <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text"
                       data-table-search
                       placeholder="Pesquisar logs"
                       class="h-10 w-64 rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
            </div>
            <select id="admin-log-filter"
                    class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900 dark:text-white"
                    onchange="window.location.href='<?php echo e(route('admin.logs')); ?>?evento=' + encodeURIComponent(this.value)">
                <option value="">Todos os eventos</option>
                <?php $__currentLoopData = $eventos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $evento): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($evento); ?>" <?php if($eventFilter === $evento): echo 'selected'; endif; ?>><?php echo e($evento); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
    </div>

    <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <div class="overflow-x-auto">
            <table class="w-full text-sm" id="tabela-logs">
                <thead class="bg-gray-50 text-left text-gray-600 dark:bg-gray-800/60 dark:text-gray-300">
                    <tr>
                        <th class="px-3 py-3">Data</th>
                        <th class="px-3 py-3">Evento</th>
                        <th class="px-3 py-3">Descrição</th>
                        <th class="px-3 py-3">Usuário</th>
                        <th class="px-3 py-3">Farmácia</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/60">
                            <td class="px-3 py-3 text-gray-500 dark:text-gray-400"><?php echo e($log->created_at?->format('d/m/Y H:i')); ?></td>
                            <td class="px-3 py-3 font-semibold text-gray-800 dark:text-white"><?php echo e($log->event); ?></td>
                            <td class="px-3 py-3 text-gray-700 dark:text-gray-200"><?php echo e($log->description); ?></td>
                            <td class="px-3 py-3 text-gray-500 dark:text-gray-400"><?php echo e($log->user?->name ?? '-'); ?></td>
                            <td class="px-3 py-3 text-gray-500 dark:text-gray-400"><?php echo e($log->farmacia?->nome ?? '-'); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="px-3 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                                Nenhum log registrado.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            <?php echo e($logs->appends(['evento' => $eventFilter])->links('vendor.pagination.idefarm-pt')); ?>

        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views/admin/system-logs.blade.php ENDPATH**/ ?>