

<?php $__env->startSection('title', 'IdeFarm | Notificacoes da Farmacia'); ?>

<?php $__env->startPush('head'); ?>
    <?php echo $__env->make('pharmacy.partials.paper-styles', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
            <section class="paper-card paper-pane" data-aos="fade-up">
                <?php
                    $highlightId = request('highlight');
                ?>
                <div class="flex items-center justify-between gap-3 mb-4">
                    <h2 class="paper-section-title">Atividades e notificacoes</h2>
                    <form method="POST" action="<?php echo e(route('pharmacy.notifications.read_all')); ?>" class="js-ajax-crud-form">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="text-sm text-ideBlue hover:underline">Marcar todas como lidas</button>
                    </form>
                </div>

                <div class="mb-4 flex flex-wrap items-center gap-2" data-pharmacy-table-filter data-table-id="pharmacy-notifications-list">
                    <div class="relative">
                        <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text"
                               data-table-search
                               placeholder="Pesquisar notificacao"
                               class="h-10 w-72 rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-ideBlue focus:outline-none">
                    </div>
                    <select data-table-filter data-filter-key="status"
                            class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-ideBlue focus:outline-none">
                        <option value="">Todos os estados</option>
                        <option value="nova">Novas</option>
                        <option value="lida">Lidas</option>
                    </select>
                    <div class="table-filter-date-range flex flex-wrap items-center gap-2">
                        <span class="table-filter-date-label text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Periodo
                        </span>
                        <input type="date"
                               data-table-date-start
                               aria-label="Data inicial"
                               class="table-filter-date-input h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-ideBlue focus:outline-none">
                        <input type="date"
                               data-table-date-end
                               aria-label="Data final"
                               class="table-filter-date-input h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-ideBlue focus:outline-none">
                        <button type="button"
                                data-table-date-clear
                                class="table-filter-date-clear inline-flex h-10 items-center justify-center rounded-lg border border-gray-200 px-3 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                            Limpar datas
                        </button>
                    </div>
                </div>

                <div id="pharmacy-notifications-list" class="space-y-6">
                <div class="mb-6">
                    <h3 class="font-semibold text-gray-700 mb-2">Novas (<?php echo e($newNotifications->count()); ?>)</h3>
                    <?php if($newNotifications->isEmpty()): ?>
                        <p class="text-sm text-gray-600">Nao existem novas notificacoes.</p>
                    <?php else: ?>
                        <ul class="space-y-2">
                            <?php $__currentLoopData = $newNotifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li data-highlight-id="notification-<?php echo e($notification->id); ?>"
                                    data-filter-row
                                    data-status="nova"
                                    data-notification-status="nova"
                                    data-filter-date="<?php echo e($notification->created_at?->format('Y-m-d H:i:s')); ?>"
                                    data-search-text="<?php echo e(strtolower(trim($notification->title.' '.$notification->message))); ?>"
                                    class="text-sm p-3 rounded-lg border border-gray-200 bg-gray-50 <?php echo e($highlightId === 'notification-'.$notification->id ? 'paper-highlight' : ''); ?>">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <p class="font-semibold"><?php echo e($notification->title); ?></p>
                                            <p class="text-gray-700"><?php echo e($notification->message); ?></p>
                                            <span class="text-xs text-gray-500">
                                                <?php echo e($notification->created_at?->format('d/m/Y H:i')); ?>

                                            </span>
                                        </div>
                                        <form method="POST" action="<?php echo e(route('pharmacy.notifications.read', $notification)); ?>" class="js-ajax-crud-form">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="text-xs text-ideBlue hover:underline">Marcar como lida</button>
                                        </form>
                                    </div>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php endif; ?>
                </div>

                <div>
                    <h3 class="font-semibold text-gray-700 mb-2">Lidas (<?php echo e($oldNotifications->count()); ?>)</h3>
                    <?php if($oldNotifications->isEmpty()): ?>
                        <p class="text-sm text-gray-600">Ainda nao existem notificacoes lidas.</p>
                    <?php else: ?>
                        <ul class="space-y-2">
                            <?php $__currentLoopData = $oldNotifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li data-highlight-id="notification-<?php echo e($notification->id); ?>"
                                    data-filter-row
                                    data-status="lida"
                                    data-notification-status="lida"
                                    data-filter-date="<?php echo e(($notification->read_at ?: $notification->created_at)?->format('Y-m-d H:i:s')); ?>"
                                    data-search-text="<?php echo e(strtolower(trim($notification->title.' '.$notification->message))); ?>"
                                    class="text-sm p-3 rounded-lg border border-gray-200 bg-gray-50 <?php echo e($highlightId === 'notification-'.$notification->id ? 'paper-highlight' : ''); ?>">
                                    <p class="font-semibold"><?php echo e($notification->title); ?></p>
                                    <p class="text-gray-700"><?php echo e($notification->message); ?></p>
                                    <span class="text-xs text-gray-500">
                                        Lida em: <?php echo e($notification->read_at?->format('d/m/Y H:i') ?: $notification->created_at?->format('d/m/Y H:i')); ?>

                                    </span>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php endif; ?>
                </div>
                </div>
            </section>
        </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.pharmacy', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\pharmacy\notifications.blade.php ENDPATH**/ ?>