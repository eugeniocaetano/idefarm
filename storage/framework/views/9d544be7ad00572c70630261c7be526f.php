<?php
    $title = $title ?? 'Painel';
    $subtitle = $subtitle ?? '';
    $showSearch = $showSearch ?? true;
    $topbarNotifications = $topbarNotifications ?? collect();
    $searchQuery = $searchQuery ?? (string) request('q');
    $avatarUrl = !empty(auth()->user()?->avatar_path)
        ? \Illuminate\Support\Facades\Storage::url(auth()->user()->avatar_path)
        : null;
    $userInitial = strtoupper(substr((string) auth()->user()?->name, 0, 1));
    $unreadCount = (int) ($pharmacyUnreadNotificationsCount ?? 0);
?>

<header class="paper-topbar">
    <div>
        <div class="paper-title"><?php echo e($title); ?></div>
        <?php if($subtitle !== ''): ?>
            <div class="paper-subtitle"><?php echo e($subtitle); ?></div>
        <?php endif; ?>
    </div>
    <div class="paper-topbar-actions">
        <?php if($showSearch): ?>
            <form class="paper-search" method="GET" action="<?php echo e(route('pharmacy.search')); ?>" role="search">
                <i class="bi bi-search"></i>
                <input type="text"
                       name="q"
                       value="<?php echo e($searchQuery); ?>"
                       placeholder="Pesquisar no painel"
                       aria-label="Pesquisar no painel">
            </form>
        <?php endif; ?>
        <form method="POST" action="<?php echo e(route('theme.toggle')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="paper-icon-btn" title="Alternar modo escuro">
                <i class="bi bi-moon-stars"></i>
            </button>
        </form>
        <div class="paper-dropdown" data-paper-dropdown>
            <button type="button" class="paper-icon-btn" data-paper-dropdown-toggle aria-expanded="false" title="Notificacoes">
                <i class="bi bi-bell"></i>
                <?php if($unreadCount > 0): ?>
                    <span class="paper-badge"><?php echo e($unreadCount); ?></span>
                <?php endif; ?>
            </button>
            <div class="paper-dropdown-menu" role="menu">
                <div class="paper-dropdown-title">Notificacoes</div>
                <?php if($topbarNotifications->isEmpty()): ?>
                    <div class="paper-dropdown-item text-sm text-gray-500">Sem novas notificacoes.</div>
                <?php else: ?>
                    <?php $__currentLoopData = $topbarNotifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="paper-dropdown-item">
                            <div class="text-sm font-semibold text-ideBlueDark"><?php echo e($notification->title); ?></div>
                            <div class="text-xs text-gray-600"><?php echo e($notification->message); ?></div>
                            <div class="paper-dropdown-meta"><?php echo e($notification->created_at?->format('d/m/Y H:i')); ?></div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
                <div class="paper-dropdown-footer">
                    <a href="<?php echo e(route('pharmacy.notifications')); ?>" class="text-ideBlue hover:underline">Ver todas</a>
                    <form method="POST" action="<?php echo e(route('pharmacy.notifications.read_all')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="text-ideBlue hover:underline">Marcar todas</button>
                    </form>
                </div>
            </div>
        </div>
      
        <a href="<?php echo e(route('pharmacy.profile')); ?>" class="paper-avatar" title="Perfil">
            <?php if($avatarUrl): ?>
                <img src="<?php echo e($avatarUrl); ?>" alt="Avatar do gestor">
            <?php else: ?>
                <?php echo e($userInitial); ?>

            <?php endif; ?>
        </a>
    </div>
</header>

<?php if (! $__env->hasRenderedOnce('c9506b8f-9256-4f57-80e2-67a02dacff14')): $__env->markAsRenderedOnce('c9506b8f-9256-4f57-80e2-67a02dacff14'); ?>
    <?php $__env->startPush('scripts'); ?>
        <script>
            document.querySelectorAll('[data-paper-dropdown]').forEach((dropdown) => {
                const toggle = dropdown.querySelector('[data-paper-dropdown-toggle]');
                const closeAll = (event) => {
                    if (!dropdown.contains(event.target)) {
                        dropdown.classList.remove('is-open');
                        toggle?.setAttribute('aria-expanded', 'false');
                    }
                };

                toggle?.addEventListener('click', () => {
                    const isOpen = dropdown.classList.toggle('is-open');
                    toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                });

                document.addEventListener('click', closeAll);
                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape') {
                        dropdown.classList.remove('is-open');
                        toggle?.setAttribute('aria-expanded', 'false');
                    }
                });
            });

            const sidebarKey = 'pharmacy_sidebar_collapsed';
            const dashboardRoot = document.querySelector('.pharmacy-dashboard');
            const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
            if (dashboardRoot && sidebarToggle) {
                const applyState = (collapsed) => {
                    dashboardRoot.classList.toggle('sidebar-collapsed', collapsed);
                    sidebarToggle.setAttribute('aria-pressed', collapsed ? 'true' : 'false');
                };

                const saved = localStorage.getItem(sidebarKey);
                applyState(saved === '1');

                sidebarToggle.addEventListener('click', () => {
                    const collapsed = !dashboardRoot.classList.contains('sidebar-collapsed');
                    applyState(collapsed);
                    localStorage.setItem(sidebarKey, collapsed ? '1' : '0');
                });
            }

            const highlightId = new URLSearchParams(window.location.search).get('highlight');
            if (highlightId) {
                const escapeValue = (value) => {
                    if (window.CSS && typeof window.CSS.escape === 'function') {
                        return window.CSS.escape(value);
                    }
                    return value.replace(/["\\]/g, '\\$&');
                };
                const target = document.querySelector(`[data-highlight-id="${escapeValue(highlightId)}"]`);
                if (target) {
                    target.classList.add('paper-highlight');
                    target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        </script>
    <?php $__env->stopPush(); ?>
<?php endif; ?>
<?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views/pharmacy/partials/paper-topbar.blade.php ENDPATH**/ ?>