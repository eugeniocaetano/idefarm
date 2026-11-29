

<?php $__env->startSection('title', 'IdeFarm | Geofencing'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $cidadesGeofencing = $farmacias
        ->map(fn ($item) => trim((string) ($item->farmacia->cidade ?? '')))
        ->filter()
        ->unique()
        ->sort()
        ->values();
?>
<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Inteligência</p>
            <h1 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">Geofencing</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Valide coordenadas para garantir o funcionamento da rota.</p>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-xs text-gray-500 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
            Limites atuais: lat <?php echo e($bounds['min_lat'] ?? '-'); ?> a <?php echo e($bounds['max_lat'] ?? '-'); ?> | lng <?php echo e($bounds['min_lng'] ?? '-'); ?> a <?php echo e($bounds['max_lng'] ?? '-'); ?>

        </div>
    </div>

    <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <div class="space-y-3">
            <div>
                <h2 class="text-lg font-bold text-gray-800 dark:text-white">Validação de coordenadas</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">Filtre por status automático ou validação manual.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2" data-admin-table-filter data-table-id="tabela-geofencing">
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
                    <?php $__currentLoopData = $cidadesGeofencing; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cidade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cidade); ?>"><?php echo e($cidade); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <select data-table-filter data-filter-key="auto"
                        class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                    <option value="">Auto: todos</option>
                    <option value="dentro">Dentro do perímetro</option>
                    <option value="fora">Fora do perímetro</option>
                </select>
                <select data-table-filter data-filter-key="manual"
                        class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                    <option value="">Manual: todos</option>
                    <option value="validado">Validado</option>
                    <option value="invalido">Inválido</option>
                    <option value="nao-verificado">Não verificado</option>
                </select>
            </div>
        </div>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-sm" id="tabela-geofencing">
                <thead class="bg-gray-50 text-left text-gray-600 dark:bg-gray-800/60 dark:text-gray-300">
                    <tr>
                        <th class="px-3 py-3">Farmácia</th>
                        <th class="px-3 py-3">Cidade</th>
                        <th class="px-3 py-3">Coordenadas</th>
                        <th class="px-3 py-3">Status automático</th>
                        <th class="px-3 py-3">Validação manual</th>
                        <th class="px-3 py-3 text-right">Ação</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    <?php $__currentLoopData = $farmacias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $pharmacy = $item->farmacia;
                        ?>
                        <?php
                            $manualStatus = $item->manual_valid === null ? 'nao-verificado' : ($item->manual_valid ? 'validado' : 'invalido');
                            $cidade = trim((string) ($pharmacy->cidade ?? ''));
                        ?>
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/60"
                            data-search-text="<?php echo e(strtolower(trim(($pharmacy->nome ?? '').' '.($pharmacy->cidade ?? '').' '.($item->auto_valid ? 'dentro do perimetro' : 'fora do perimetro').' '.$manualStatus))); ?>"
                            data-city="<?php echo e($cidade); ?>"
                            data-auto="<?php echo e($item->auto_valid ? 'dentro' : 'fora'); ?>"
                            data-manual="<?php echo e($manualStatus); ?>">
                            <td class="px-3 py-3 font-semibold text-gray-800 dark:text-white"><?php echo e($pharmacy->nome); ?></td>
                            <td class="px-3 py-3 text-gray-500 dark:text-gray-400"><?php echo e($pharmacy->cidade ?: 'N/A'); ?></td>
                            <td class="px-3 py-3 text-gray-500 dark:text-gray-400">
                                <?php echo e($pharmacy->latitude !== null && $pharmacy->longitude !== null
                                    ? $pharmacy->latitude . ', ' . $pharmacy->longitude
                                    : 'Sem coordenadas'); ?>

                            </td>
                            <td class="px-3 py-3">
                                <span class="rounded-full px-2 py-1 text-xs font-semibold <?php echo e($item->auto_valid ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300' : 'bg-red-100 text-red-700 dark:bg-red-500/15 dark:text-red-300'); ?>">
                                    <?php echo e($item->auto_valid ? 'Dentro do perímetro' : 'Fora do perímetro'); ?>

                                </span>
                            </td>
                            <td class="px-3 py-3 text-gray-500 dark:text-gray-400">
                                <?php if($item->manual_valid === null): ?>
                                    Não verificado
                                <?php else: ?>
                                    <span class="font-semibold <?php echo e($item->manual_valid ? 'text-emerald-600' : 'text-red-600'); ?>">
                                        <?php echo e($item->manual_valid ? 'Validado' : 'Inválido'); ?>

                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-3 py-3 text-right">
                                <form method="POST" action="<?php echo e(route('admin.geofencing.validar', $pharmacy)); ?>" class="inline-flex items-center gap-2">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="is_valid" value="1">
                                    <button type="submit" class="rounded-md border border-emerald-600 px-3 py-1.5 text-xs font-semibold text-emerald-600 hover:bg-emerald-600 hover:text-white">
                                        Validar
                                    </button>
                                </form>
                                <form method="POST" action="<?php echo e(route('admin.geofencing.validar', $pharmacy)); ?>" class="inline-flex items-center gap-2">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="is_valid" value="0">
                                    <button type="submit" class="rounded-md border border-red-500 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-500 hover:text-white">
                                        Marcar inválido
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\admin\geofencing.blade.php ENDPATH**/ ?>