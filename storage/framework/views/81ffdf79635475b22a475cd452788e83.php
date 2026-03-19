<?php
    $isDashboard = request()->routeIs('admin.dashboard');
    $isAccess = request()->routeIs('admin.access_control');
    $isPharmacyShow = request()->routeIs('admin.pharmacies.show');
    $isUsersShow = request()->routeIs('admin.users.show');
    $isComunicados = request()->routeIs('admin.comunicados');
    $isSaude = request()->routeIs('admin.saude');
    $isProfile = request()->routeIs('admin.profile');
    $isSettings = request()->routeIs('admin.settings');
    $isFarmacias = request()->routeIs('admin.farmacias');
    $isUsuarios = request()->routeIs('admin.usuarios');
    $isVendas = request()->routeIs('admin.vendas');
    $isAuditoria = request()->routeIs('admin.auditoria');
    $isNotificacoes = request()->routeIs('admin.notificacoes');
    $isSplit = request()->routeIs('admin.split');
    $isRepasses = request()->routeIs('admin.repasses');
    $isGeofencing = request()->routeIs('admin.geofencing');
    $isHeatmap = request()->routeIs('admin.heatmap');
    $isPerformance = request()->routeIs('admin.performance');
    $isLogs = request()->routeIs('admin.logs');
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
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center gap-3">
            <div class="h-10 w-10 rounded-2xl bg-brand-500 text-white flex items-center justify-center text-lg font-black">IF</div>
            <div x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen">
                <p class="text-sm uppercase tracking-[0.25em] text-gray-400 font-semibold">IdeFarm</p>
                <p class="text-xl font-black text-gray-900 dark:text-white">Admin</p>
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
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M5.99915 10.2451C6.96564 10.2451 7.74915 11.0286 7.74915 11.9951V12.0051C7.74915 12.9716 6.96564 13.7551 5.99915 13.7551C5.03265 13.7551 4.24915 12.9716 4.24915 12.0051V11.9951C4.24915 11.0286 5.03265 10.2451 5.99915 10.2451ZM17.9991 10.2451C18.9656 10.2451 19.7491 11.0286 19.7491 11.9951V12.0051C19.7491 12.9716 18.9656 13.7551 17.9991 13.7551C17.0326 13.7551 16.2491 12.9716 16.2491 12.0051V11.9951C16.2491 11.0286 17.0326 10.2451 17.9991 10.2451ZM13.7491 11.9951C13.7491 11.0286 12.9656 10.2451 11.9991 10.2451C11.0326 10.2451 10.2491 11.0286 10.2491 11.9951V12.0051C10.2491 12.9716 11.0326 13.7551 11.9991 13.7551C12.9656 13.7551 13.7491 12.9716 13.7491 12.0051V11.9951Z"
                                    fill="currentColor" />
                            </svg>
                        </template>
                    </h2>

                    <ul class="flex flex-col gap-1">
                        <li>
                            <a href="<?php echo e(route('admin.dashboard')); ?>" class="menu-item group <?php echo e($isDashboard ? 'menu-item-active' : 'menu-item-inactive'); ?>"
                                :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'xl:justify-center' : 'justify-start'">
                                <span class="<?php echo e($isDashboard ? 'menu-item-icon-active' : 'menu-item-icon-inactive'); ?>">
                                    <i class="bi bi-speedometer2"></i>
                                </span>
                                <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="menu-item-text">Dashboard</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('admin.farmacias')); ?>"
                                class="menu-item group <?php echo e($isFarmacias || $isPharmacyShow ? 'menu-item-active' : 'menu-item-inactive'); ?>"
                                :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'xl:justify-center' : 'justify-start'">
                                <span class="<?php echo e($isFarmacias || $isPharmacyShow ? 'menu-item-icon-active' : 'menu-item-icon-inactive'); ?>"><i class="bi bi-building"></i></span>
                                <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="menu-item-text">Farmácias</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('admin.usuarios')); ?>"
                                class="menu-item group <?php echo e($isUsuarios || $isUsersShow ? 'menu-item-active' : 'menu-item-inactive'); ?>"
                                :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'xl:justify-center' : 'justify-start'">
                                <span class="<?php echo e($isUsuarios || $isUsersShow ? 'menu-item-icon-active' : 'menu-item-icon-inactive'); ?>"><i class="bi bi-people"></i></span>
                                <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="menu-item-text">Usuários</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('admin.vendas')); ?>"
                                class="menu-item group <?php echo e($isVendas ? 'menu-item-active' : 'menu-item-inactive'); ?>"
                                :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'xl:justify-center' : 'justify-start'">
                                <span class="<?php echo e($isVendas ? 'menu-item-icon-active' : 'menu-item-icon-inactive'); ?>"><i class="bi bi-cash-stack"></i></span>
                                <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="menu-item-text">Vendas</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('admin.auditoria')); ?>"
                                class="menu-item group <?php echo e($isAuditoria ? 'menu-item-active' : 'menu-item-inactive'); ?>"
                                :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'xl:justify-center' : 'justify-start'">
                                <span class="<?php echo e($isAuditoria ? 'menu-item-icon-active' : 'menu-item-icon-inactive'); ?>"><i class="bi bi-shield-check"></i></span>
                                <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="menu-item-text">Auditoria</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('admin.notificacoes')); ?>"
                                class="menu-item group <?php echo e($isNotificacoes ? 'menu-item-active' : 'menu-item-inactive'); ?>"
                                :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'xl:justify-center' : 'justify-start'">
                                <span class="<?php echo e($isNotificacoes ? 'menu-item-icon-active' : 'menu-item-icon-inactive'); ?>"><i class="bi bi-bell"></i></span>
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
                            <span>Administração</span>
                        </template>
                        <template x-if="!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M5.99915 10.2451C6.96564 10.2451 7.74915 11.0286 7.74915 11.9951V12.0051C7.74915 12.9716 6.96564 13.7551 5.99915 13.7551C5.03265 13.7551 4.24915 12.9716 4.24915 12.0051V11.9951C4.24915 11.0286 5.03265 10.2451 5.99915 10.2451ZM17.9991 10.2451C18.9656 10.2451 19.7491 11.0286 19.7491 11.9951V12.0051C19.7491 12.9716 18.9656 13.7551 17.9991 13.7551C17.0326 13.7551 16.2491 12.9716 16.2491 12.0051V11.9951C16.2491 11.0286 17.0326 10.2451 17.9991 10.2451ZM13.7491 11.9951C13.7491 11.0286 12.9656 10.2451 11.9991 10.2451C11.0326 10.2451 10.2491 11.0286 10.2491 11.9951V12.0051C10.2491 12.9716 11.0326 13.7551 11.9991 13.7551C12.9656 13.7551 13.7491 12.9716 13.7491 12.0051V11.9951Z"
                                    fill="currentColor" />
                            </svg>
                        </template>
                    </h2>

                    <ul class="flex flex-col gap-1">
                        <li>
                            <a href="<?php echo e(route('admin.access_control')); ?>"
                                class="menu-item group <?php echo e($isAccess ? 'menu-item-active' : 'menu-item-inactive'); ?>"
                                :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'xl:justify-center' : 'justify-start'">
                                <span class="<?php echo e($isAccess ? 'menu-item-icon-active' : 'menu-item-icon-inactive'); ?>"><i class="bi bi-shield-lock"></i></span>
                                <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="menu-item-text">Controle de acesso</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('admin.comunicados')); ?>"
                                class="menu-item group <?php echo e($isComunicados ? 'menu-item-active' : 'menu-item-inactive'); ?>"
                                :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'xl:justify-center' : 'justify-start'">
                                <span class="<?php echo e($isComunicados ? 'menu-item-icon-active' : 'menu-item-icon-inactive'); ?>"><i class="bi bi-megaphone"></i></span>
                                <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="menu-item-text">Comunicados</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('admin.saude')); ?>"
                                class="menu-item group <?php echo e($isSaude ? 'menu-item-active' : 'menu-item-inactive'); ?>"
                                :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'xl:justify-center' : 'justify-start'">
                                <span class="<?php echo e($isSaude ? 'menu-item-icon-active' : 'menu-item-icon-inactive'); ?>"><i class="bi bi-heart-pulse"></i></span>
                                <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="menu-item-text">Saúde do sistema</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('admin.profile')); ?>"
                                class="menu-item group <?php echo e($isProfile ? 'menu-item-active' : 'menu-item-inactive'); ?>"
                                :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'xl:justify-center' : 'justify-start'">
                                <span class="<?php echo e($isProfile ? 'menu-item-icon-active' : 'menu-item-icon-inactive'); ?>"><i class="bi bi-person-circle"></i></span>
                                <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="menu-item-text">Meu perfil</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('admin.settings')); ?>"
                                class="menu-item group <?php echo e($isSettings ? 'menu-item-active' : 'menu-item-inactive'); ?>"
                                :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'xl:justify-center' : 'justify-start'">
                                <span class="<?php echo e($isSettings ? 'menu-item-icon-active' : 'menu-item-icon-inactive'); ?>"><i class="bi bi-gear"></i></span>
                                <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="menu-item-text">Configurações</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <h2 class="mb-4 text-xs uppercase flex leading-[20px] text-gray-400"
                        :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ?
                        'lg:justify-center' : 'justify-start'">
                        <template x-if="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen">
                            <span>Financeiro</span>
                        </template>
                        <template x-if="!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen">
                            <i class="bi bi-cash-stack"></i>
                        </template>
                    </h2>

                    <ul class="flex flex-col gap-1">
                        <li>
                            <a href="<?php echo e(route('admin.split')); ?>"
                                class="menu-item group <?php echo e($isSplit ? 'menu-item-active' : 'menu-item-inactive'); ?>"
                                :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'xl:justify-center' : 'justify-start'">
                                <span class="<?php echo e($isSplit ? 'menu-item-icon-active' : 'menu-item-icon-inactive'); ?>"><i class="bi bi-percent"></i></span>
                                <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="menu-item-text">Split de pagamento</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('admin.repasses')); ?>"
                                class="menu-item group <?php echo e($isRepasses ? 'menu-item-active' : 'menu-item-inactive'); ?>"
                                :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'xl:justify-center' : 'justify-start'">
                                <span class="<?php echo e($isRepasses ? 'menu-item-icon-active' : 'menu-item-icon-inactive'); ?>"><i class="bi bi-arrow-left-right"></i></span>
                                <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="menu-item-text">Repasses</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <h2 class="mb-4 text-xs uppercase flex leading-[20px] text-gray-400"
                        :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ?
                        'lg:justify-center' : 'justify-start'">
                        <template x-if="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen">
                            <span>Inteligência</span>
                        </template>
                        <template x-if="!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen">
                            <i class="bi bi-graph-up"></i>
                        </template>
                    </h2>

                    <ul class="flex flex-col gap-1">
                        <li>
                            <a href="<?php echo e(route('admin.heatmap')); ?>"
                                class="menu-item group <?php echo e($isHeatmap ? 'menu-item-active' : 'menu-item-inactive'); ?>"
                                :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'xl:justify-center' : 'justify-start'">
                                <span class="<?php echo e($isHeatmap ? 'menu-item-icon-active' : 'menu-item-icon-inactive'); ?>"><i class="bi bi-grid-3x3-gap"></i></span>
                                <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="menu-item-text">Mapa de calor</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('admin.performance')); ?>"
                                class="menu-item group <?php echo e($isPerformance ? 'menu-item-active' : 'menu-item-inactive'); ?>"
                                :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'xl:justify-center' : 'justify-start'">
                                <span class="<?php echo e($isPerformance ? 'menu-item-icon-active' : 'menu-item-icon-inactive'); ?>"><i class="bi bi-trophy"></i></span>
                                <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="menu-item-text">Ranking</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('admin.geofencing')); ?>"
                                class="menu-item group <?php echo e($isGeofencing ? 'menu-item-active' : 'menu-item-inactive'); ?>"
                                :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'xl:justify-center' : 'justify-start'">
                                <span class="<?php echo e($isGeofencing ? 'menu-item-icon-active' : 'menu-item-icon-inactive'); ?>"><i class="bi bi-geo-alt"></i></span>
                                <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="menu-item-text">Geofencing</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('admin.logs')); ?>"
                                class="menu-item group <?php echo e($isLogs ? 'menu-item-active' : 'menu-item-inactive'); ?>"
                                :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'xl:justify-center' : 'justify-start'">
                                <span class="<?php echo e($isLogs ? 'menu-item-icon-active' : 'menu-item-icon-inactive'); ?>"><i class="bi bi-clipboard-data"></i></span>
                                <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen" class="menu-item-text">Logs do sistema</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>
</aside>
<?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views/admin/partials/sidebar.blade.php ENDPATH**/ ?>