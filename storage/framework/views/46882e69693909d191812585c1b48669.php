<?php
    $active = $active ?? '';
?>

<aside class="paper-sidebar">
    <div class="paper-brand">
        <div class="paper-brand-block">
            <div class="paper-logo">IF</div>
            <div class="paper-brand-text">
                <div class="paper-brand-title">IdeFarm</div>
                <div class="paper-brand-subtitle">Painel Farmacia</div>
            </div>
        </div>
        <button type="button" class="paper-icon-btn paper-sidebar-toggle" data-sidebar-toggle aria-pressed="false" title="Ocultar sidebar">
            <i class="bi bi-layout-sidebar-inset"></i>
        </button>
    </div>

    <nav class="paper-nav">
        <a href="<?php echo e(route('pharmacy.dashboard')); ?>" class="paper-nav-link <?php echo e($active === 'dashboard' ? 'is-active' : ''); ?>">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>
        <a href="<?php echo e(route('pharmacy.catalog')); ?>" class="paper-nav-link <?php echo e($active === 'catalog' ? 'is-active' : ''); ?>">
            <i class="bi bi-table"></i>
            <span>Catalogo</span>
        </a>
        <a href="<?php echo e(route('pharmacy.reservations')); ?>" class="paper-nav-link <?php echo e($active === 'reservations' ? 'is-active' : ''); ?>">
            <i class="bi bi-bag-check"></i>
            <span>Reservas</span>
        </a>
        <a href="<?php echo e(route('pharmacy.notifications')); ?>" class="paper-nav-link <?php echo e($active === 'notifications' ? 'is-active' : ''); ?>">
            <i class="bi bi-bell"></i>
            <span>Notificacoes</span>
        </a>
        <a href="<?php echo e(route('pharmacy.profile')); ?>" class="paper-nav-link <?php echo e($active === 'profile' ? 'is-active' : ''); ?>">
            <i class="bi bi-person-circle"></i>
            <span>Editar perfil</span>
        </a>
        <a href="<?php echo e(route('pharmacy.settings')); ?>" class="paper-nav-link <?php echo e($active === 'settings' ? 'is-active' : ''); ?>">
            <i class="bi bi-sliders"></i>
            <span>Configuracoes</span>
        </a>
    </nav>

    <div class="paper-sidebar-actions">
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit"
                    class="paper-btn danger">
                <i class="bi bi-box-arrow-right"></i>
                <span>Terminar sessao</span>
            </button>
        </form>
    </div>
</aside>
<?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\pharmacy\partials\paper-sidebar.blade.php ENDPATH**/ ?>