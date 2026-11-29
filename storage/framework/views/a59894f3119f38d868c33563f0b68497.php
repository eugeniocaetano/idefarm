

<?php $__env->startSection('title', 'IdeFarm | Notificações'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $backUrl = url()->previous();
    $currentUrl = url()->current();
    $backUrl = $backUrl !== $currentUrl ? $backUrl : route('admin.dashboard');
?>

<div class="min-w-0 space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Administração</p>
            <h1 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">Notificações</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Central de alertas do painel administrativo.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="<?php echo e($backUrl); ?>"
               class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                Voltar
            </a>
            <a href="<?php echo e(route('admin.dashboard')); ?>"
               class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-semibold text-white shadow-theme-xs hover:bg-brand-600">
                Painel
            </a>
        </div>
    </div>

    <section class="grid gap-4 md:grid-cols-2">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Total de notificações</p>
            <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white"><?php echo e($notifications->total()); ?></h3>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Pendentes</p>
            <h3 id="admin-notifications-unread-count" class="mt-2 text-2xl font-bold text-amber-600"><?php echo e($unreadNotifications); ?></h3>
        </div>
    </section>

    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <div class="space-y-3">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-gray-800 dark:text-white">Alertas recentes</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Monitore eventos críticos e atividades recentes.</p>
                </div>
                <form id="admin-notifications-mark-all-form" method="POST" action="<?php echo e(route('admin.notifications.read_all')); ?>" class="shrink-0">
                    <?php echo csrf_field(); ?>
                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-lg border border-brand-500 px-4 py-2 text-sm font-semibold text-brand-500 hover:bg-brand-500 hover:text-white">
                        Marcar todas como lidas
                    </button>
                </form>
            </div>
            <div class="flex flex-wrap items-center gap-2" data-admin-table-filter data-table-id="admin-notifications-list">
                <div class="relative">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text"
                           data-table-search
                           placeholder="Pesquisar notificações"
                           class="h-10 w-64 rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
                </div>
                <select data-table-filter data-filter-key="status"
                        class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
                    <option value="">Todas</option>
                    <option value="nova">Novas</option>
                    <option value="lida">Lidas</option>
                </select>
            </div>
        </div>

        <?php if($notifications->isEmpty()): ?>
            <p id="admin-notifications-empty" class="mt-4 text-sm text-gray-500 dark:text-gray-400">Sem notificações registradas.</p>
        <?php else: ?>
            <div id="admin-notifications-list" class="mt-4 space-y-3">
                <?php $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $isUnread = ! $notification->is_read;
                    ?>
                    <div class="rounded-xl border p-4 <?php echo e($isUnread ? 'bg-brand-50 border-brand-200 dark:bg-brand-500/10 dark:border-brand-500/30' : 'bg-gray-50 border-gray-200 dark:bg-gray-800/60 dark:border-gray-800'); ?>"
                         data-notification-item
                         data-unread="<?php echo e($isUnread ? '1' : '0'); ?>"
                         data-status="<?php echo e($isUnread ? 'nova' : 'lida'); ?>"
                         data-filter-date="<?php echo e($notification->created_at?->format('Y-m-d H:i:s')); ?>"
                         data-filter-row>
                        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                            <div>
                                <p class="font-semibold text-gray-800 dark:text-white"><?php echo e($notification->title); ?></p>
                                <p class="text-sm text-gray-700 dark:text-gray-300"><?php echo e($notification->message); ?></p>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400"><?php echo e($notification->created_at?->format('d/m/Y H:i')); ?></p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span data-notification-badge
                                      class="inline-flex rounded-full px-2 py-1 text-xs font-semibold <?php echo e($isUnread ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-500/20 dark:text-yellow-300' : 'bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-200'); ?>">
                                    <?php echo e($isUnread ? 'Nova' : 'Lida'); ?>

                                </span>
                                <?php if($isUnread): ?>
                                    <form method="POST" action="<?php echo e(route('admin.notifications.read', $notification)); ?>" class="js-admin-notification-read-form">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit"
                                                class="inline-flex items-center justify-center rounded-md border border-brand-500 px-3 py-1.5 text-xs font-semibold text-brand-500 hover:bg-brand-500 hover:text-white">
                                            Marcar como lida
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>

        <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Mostrando
                <span class="font-semibold text-gray-800 dark:text-white"><?php echo e($notifications->firstItem() ?? 0); ?></span>
                até
                <span class="font-semibold text-gray-800 dark:text-white"><?php echo e($notifications->lastItem() ?? 0); ?></span>
                de
                <span class="font-semibold text-gray-800 dark:text-white"><?php echo e($notifications->total()); ?></span>
                registros
            </p>
            <?php echo e($notifications->links('vendor.pagination.idefarm-pt')); ?>

        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script data-ajax-exec>
    (() => {
        const badge = document.getElementById('admin-panel-notifications-badge');
        const unreadCounter = document.getElementById('admin-notifications-unread-count');
        const list = document.getElementById('admin-notifications-list');
        const emptyState = document.getElementById('admin-notifications-empty');
        const markAllForm = document.getElementById('admin-notifications-mark-all-form');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        const setHeaderBadge = (count) => {
            if (!badge) return;
            if (count > 0) {
                badge.textContent = count > 99 ? '99+' : String(count);
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        };

        const getUnreadCount = () => {
            if (!list) return 0;
            return list.querySelectorAll('[data-notification-item][data-unread="1"]').length;
        };

        const updateCounts = () => {
            const count = getUnreadCount();
            if (unreadCounter) {
                unreadCounter.textContent = String(count);
            }
            setHeaderBadge(count);
        };

        const postJson = async (url) => {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken,
                },
                credentials: 'same-origin',
            });

            if (!response.ok) {
                throw new Error('Falha ao processar solicitação.');
            }

            return response.json().catch(() => ({}));
        };

        const marcarItemComoLido = (item) => {
            if (!item) return;
            item.dataset.unread = '0';
            item.dataset.status = 'lida';
            item.classList.remove('bg-brand-50', 'border-brand-200', 'dark:bg-brand-500/10', 'dark:border-brand-500/30');
            item.classList.add('bg-gray-50', 'border-gray-200', 'dark:bg-gray-800/60', 'dark:border-gray-800');

            const badgeEl = item.querySelector('[data-notification-badge]');
            if (badgeEl) {
                badgeEl.textContent = 'Lida';
                badgeEl.className = 'inline-flex rounded-full px-2 py-1 text-xs font-semibold bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-200';
            }

            const form = item.querySelector('.js-admin-notification-read-form');
            if (form) {
                form.remove();
            }
            if (window.applyAdminTableFilters) {
                window.applyAdminTableFilters('admin-notifications-list');
            }
        };

        document.querySelectorAll('.js-admin-notification-read-form').forEach((form) => {
            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                const btn = form.querySelector('button[type="submit"]');
                if (btn) btn.disabled = true;

                try {
                    await postJson(form.action);
                    marcarItemComoLido(form.closest('[data-notification-item]'));
                    updateCounts();
                } catch (error) {
                    console.error(error);
                    if (btn) btn.disabled = false;
                }
            });
        });

        if (markAllForm) {
            markAllForm.addEventListener('submit', async (event) => {
                event.preventDefault();
                const btn = markAllForm.querySelector('button[type="submit"]');
                if (btn) btn.disabled = true;

                try {
                    await postJson(markAllForm.action);
                    if (list) {
                        list.querySelectorAll('[data-notification-item]').forEach((item) => marcarItemComoLido(item));
                    }
                    updateCounts();
                    if (window.applyAdminTableFilters) {
                        window.applyAdminTableFilters('admin-notifications-list');
                    }
                } catch (error) {
                    console.error(error);
                    if (btn) btn.disabled = false;
                }
            });
        }

        updateCounts();

        if (list && list.querySelectorAll('[data-notification-item]').length === 0 && emptyState) {
            emptyState.classList.remove('hidden');
        }
    })();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\admin\notificacoes.blade.php ENDPATH**/ ?>