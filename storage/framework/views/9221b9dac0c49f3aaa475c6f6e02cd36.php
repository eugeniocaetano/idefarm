<?php
    $isDashboard = request()->routeIs('pharmacy.dashboard');
    $isCatalog = request()->routeIs('pharmacy.catalog');
    $isReservations = request()->routeIs('pharmacy.reservations');
    $isNotifications = request()->routeIs('pharmacy.notifications');
    $isProfile = request()->routeIs('pharmacy.profile');
    $isSettings = request()->routeIs('pharmacy.settings');
?>

<aside id="sidebar"
    class="sidebar fixed flex flex-col mt-0 top-0 px-5 left-0 bg-white dark:bg-gray-900 dark:border-gray-800 text-gray-900 h-screen transition-all duration-300 ease-in-out z-99999 border-r border-gray-200"
    :class="{
        'w-[290px]': $store.sidebar.isExpanded || $store.sidebar.isMobileOpen || $store.sidebar.isHovered,
        'w-[90px]': !$store.sidebar.isExpanded && !$store.sidebar.isHovered,
        'translate-x-0': $store.sidebar.isMobileOpen,
        '-translate-x-full xl:translate-x-0': !$store.sidebar.isMobileOpen
    }"
    @mouseenter="if (!$store.sidebar.isExpanded) $store.sidebar.setHovered(true)"
    @mouseleave="$store.sidebar.setHovered(false)">
    <div class="pt-8 pb-7 flex"
        :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ?
        'xl:justify-center' : 'justify-start'">
        <a href="<?php echo e(route('pharmacy.dashboard')); ?>" class="flex items-center gap-3">
            <div class="h-10 w-10 rounded-2xl bg-brand-500 text-white flex items-center justify-center text-lg font-black">IF</div>
            <div x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen">
                <p class="text-sm uppercase tracking-[0.25em] text-gray-400 font-semibold">IdeFarm</p>
                <p class="text-xl font-black text-gray-900 dark:text-white">Farmácia</p>
            </div>
        </a>
    </div>

    <div class="flex flex-col overflow-y-auto duration-300 ease-linear no-scrollbar">
        <nav class="mb-6">
            <div class="flex flex-col gap-4">
                <div>
                    <h2 class="mb-4 text-xs uppercase flex leading-[20px] text-gray-400"
                        :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ?
                        'lg:justify-center' : 'justify-start'">
                        <template x-if="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen">
                            <span>Painel</span>
                        </template>
                        <template x-if="!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen">
                            <i class="bi bi-grid-1x2"></i>
                        </template>
                    </h2>

                    <ul class="flex flex-col gap-1">
                        <li>
                            <a href="<?php echo e(route('pharmacy.dashboard')); ?>" class="menu-item group <?php echo e($isDashboard ? 'menu-item-active' : 'menu-item-inactive'); ?>"
                                :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'xl:justify-center' : 'justify-start'">
                                <span class="<?php echo e($isDashboard ? 'menu-item-icon-active' : 'menu-item-icon-inactive'); ?>">
                                    <i class="bi bi-speedometer2"></i>
                                </span>
                                <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="menu-item-text">Dashboard</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('pharmacy.catalog')); ?>"
                                class="menu-item group <?php echo e($isCatalog ? 'menu-item-active' : 'menu-item-inactive'); ?>"
                                :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'xl:justify-center' : 'justify-start'">
                                <span class="<?php echo e($isCatalog ? 'menu-item-icon-active' : 'menu-item-icon-inactive'); ?>"><i class="bi bi-box-seam"></i></span>
                                <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="menu-item-text">Catálogo</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('pharmacy.reservations')); ?>"
                                class="menu-item group <?php echo e($isReservations ? 'menu-item-active' : 'menu-item-inactive'); ?>"
                                :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'xl:justify-center' : 'justify-start'">
                                <span class="<?php echo e($isReservations ? 'menu-item-icon-active' : 'menu-item-icon-inactive'); ?>"><i class="bi bi-bag-check"></i></span>
                                <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="menu-item-text">Reservas</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('pharmacy.notifications')); ?>"
                                class="menu-item group <?php echo e($isNotifications ? 'menu-item-active' : 'menu-item-inactive'); ?>"
                                :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'xl:justify-center' : 'justify-start'">
                                <span class="<?php echo e($isNotifications ? 'menu-item-icon-active' : 'menu-item-icon-inactive'); ?>"><i class="bi bi-bell"></i></span>
                                <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="menu-item-text">Notificações</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <h2 class="mb-4 text-xs uppercase flex leading-[20px] text-gray-400"
                        :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ?
                        'lg:justify-center' : 'justify-start'">
                        <template x-if="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen">
                            <span>Conta</span>
                        </template>
                        <template x-if="!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen">
                            <i class="bi bi-person-circle"></i>
                        </template>
                    </h2>

                    <ul class="flex flex-col gap-1">
                        <li>
                            <a href="<?php echo e(route('pharmacy.profile')); ?>"
                                class="menu-item group <?php echo e($isProfile ? 'menu-item-active' : 'menu-item-inactive'); ?>"
                                :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'xl:justify-center' : 'justify-start'">
                                <span class="<?php echo e($isProfile ? 'menu-item-icon-active' : 'menu-item-icon-inactive'); ?>"><i class="bi bi-person-badge"></i></span>
                                <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="menu-item-text">Meu perfil</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('pharmacy.settings')); ?>"
                                class="menu-item group <?php echo e($isSettings ? 'menu-item-active' : 'menu-item-inactive'); ?>"
                                :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'xl:justify-center' : 'justify-start'">
                                <span class="<?php echo e($isSettings ? 'menu-item-icon-active' : 'menu-item-icon-inactive'); ?>"><i class="bi bi-gear"></i></span>
                                <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="menu-item-text">Configurações</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>
</aside>
<?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\pharmacy\partials\admin-sidebar.blade.php ENDPATH**/ ?>