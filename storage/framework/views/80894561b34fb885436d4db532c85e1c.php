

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

                <div class="mb-4 flex flex-wrap items-center gap-2">
                    <div class="relative">
                        <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input id="pharmacyNotificationsSearch"
                               type="text"
                               placeholder="Pesquisar notificacao"
                               class="h-10 w-72 rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-ideBlue focus:outline-none">
                    </div>
                    <select id="pharmacyNotificationsStatus"
                            class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-ideBlue focus:outline-none">
                        <option value="">Todos os estados</option>
                        <option value="nova">Novas</option>
                        <option value="lida">Lidas</option>
                    </select>
                </div>

                <div class="mb-6">
                    <h3 class="font-semibold text-gray-700 mb-2">Novas (<?php echo e($newNotifications->count()); ?>)</h3>
                    <?php if($newNotifications->isEmpty()): ?>
                        <p class="text-sm text-gray-600">Nao existem novas notificacoes.</p>
                    <?php else: ?>
                        <ul class="space-y-2" id="pharmacyNotificationsList">
                            <?php $__currentLoopData = $newNotifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li data-highlight-id="notification-<?php echo e($notification->id); ?>"
                                    data-notification-status="nova"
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
                                    data-notification-status="lida"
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
            </section>
        </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script data-ajax-exec>
    (() => {
        const searchInput = document.getElementById('pharmacyNotificationsSearch');
        const statusSelect = document.getElementById('pharmacyNotificationsStatus');
        const items = Array.from(document.querySelectorAll('[data-notification-status]'));

        const normalize = (value) => String(value || '').toLowerCase().trim();
        const applyFilters = () => {
            const query = normalize(searchInput?.value || '');
            const status = normalize(statusSelect?.value || '');

            items.forEach((item) => {
                const itemStatus = normalize(item.getAttribute('data-notification-status'));
                const searchText = normalize(item.getAttribute('data-search-text'));
                let visible = true;

                if (status && itemStatus !== status) {
                    visible = false;
                }
                if (visible && query && !searchText.includes(query)) {
                    visible = false;
                }
                item.classList.toggle('hidden', !visible);
            });
        };

        searchInput?.addEventListener('input', applyFilters);
        statusSelect?.addEventListener('change', applyFilters);
    })();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.pharmacy', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views/pharmacy/notifications.blade.php ENDPATH**/ ?>