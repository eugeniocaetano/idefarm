<?php
    $user = auth()->user();
    $pharmacy = $pharmacy ?? $user?->pharmacy;
    $pharmacyName = (string) ($pharmacy?->nome ?? 'Farmácia');
    $avatarUrl = !empty($user?->avatar_path)
        ? \Illuminate\Support\Facades\Storage::url($user->avatar_path)
        : null;
    $userInitial = function_exists('mb_substr')
        ? strtoupper(mb_substr((string) ($user?->name ?? 'F'), 0, 1, 'UTF-8'))
        : strtoupper(substr((string) ($user?->name ?? 'F'), 0, 1));
    $unreadCount = (int) ($pharmacyUnreadNotificationsCount ?? 0);
    $topbarNotifications = $topbarNotifications ?? collect();
?>

<header
    class="sticky top-0 flex w-full bg-white border-gray-200 z-99999 dark:border-gray-800 dark:bg-gray-900 xl:border-b"
    x-data="{ isApplicationMenuOpen: false, userMenuOpen: false }">
    <div class="flex flex-col items-center justify-between grow xl:flex-row xl:px-6">
        <div
            class="flex items-center justify-between w-full gap-2 px-3 py-3 border-b border-gray-200 dark:border-gray-800 sm:gap-4 xl:justify-normal xl:border-b-0 xl:px-0 lg:py-4">

            <button
                class="hidden xl:flex items-center justify-center w-10 h-10 text-gray-500 border border-gray-200 rounded-lg dark:border-gray-800 dark:text-gray-400 lg:h-11 lg:w-11"
                :class="{ 'bg-gray-100 dark:bg-white/[0.03]': !$store.sidebar.isExpanded }"
                @click="$store.sidebar.toggleExpanded()" aria-label="Toggle Sidebar">
                <svg x-show="!$store.sidebar.isMobileOpen" width="16" height="12" viewBox="0 0 16 12" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M0.583252 1C0.583252 0.585788 0.919038 0.25 1.33325 0.25H14.6666C15.0808 0.25 15.4166 0.585786 15.4166 1C15.4166 1.41421 15.0808 1.75 14.6666 1.75L1.33325 1.75C0.919038 1.75 0.583252 1.41422 0.583252 1ZM0.583252 11C0.583252 10.5858 0.919038 10.25 1.33325 10.25L14.6666 10.25C15.0808 10.25 15.4166 10.5858 15.4166 11C15.4166 11.4142 15.0808 11.75 14.6666 11.75L1.33325 11.75C0.919038 11.75 0.583252 11.4142 0.583252 11ZM1.33325 5.25C0.919038 5.25 0.583252 5.58579 0.583252 6C0.583252 6.41421 0.919038 6.75 1.33325 6.75L7.99992 6.75C8.41413 6.75 8.74992 6.41421 8.74992 6C8.74992 5.58579 8.41413 5.25 7.99992 5.25L1.33325 5.25Z"
                        fill="currentColor"></path>
                </svg>
            </button>

            <button
                class="flex xl:hidden items-center justify-center w-10 h-10 text-gray-500 rounded-lg dark:text-gray-400 lg:h-11 lg:w-11"
                :class="{ 'bg-gray-100 dark:bg-white/[0.03]': $store.sidebar.isMobileOpen }"
                @click="$store.sidebar.toggleMobileOpen()" aria-label="Toggle Mobile Menu">
                <svg x-show="!$store.sidebar.isMobileOpen" width="16" height="12" viewBox="0 0 16 12" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M0.583252 1C0.583252 0.585788 0.919038 0.25 1.33325 0.25H14.6666C15.0808 0.25 15.4166 0.585786 15.4166 1C15.4166 1.41421 15.0808 1.75 14.6666 1.75L1.33325 1.75C0.919038 1.75 0.583252 1.41422 0.583252 1ZM0.583252 11C0.583252 10.5858 0.919038 10.25 1.33325 10.25L14.6666 10.25C15.0808 10.25 15.4166 10.5858 15.4166 11C15.4166 11.4142 15.0808 11.75 14.6666 11.75L1.33325 11.75C0.919038 11.75 0.583252 11.4142 0.583252 11ZM1.33325 5.25C0.919038 5.25 0.583252 5.58579 0.583252 6C0.583252 6.41421 0.919038 6.75 1.33325 6.75L7.99992 6.75C8.41413 6.75 8.74992 6.41421 8.74992 6C8.74992 5.58579 8.41413 5.25 7.99992 5.25L1.33325 5.25Z"
                        fill="currentColor"></path>
                </svg>
            </button>

            <div class="hidden xl:block">
                <form method="GET" action="<?php echo e(route('pharmacy.search')); ?>" class="relative">
                    <div class="relative">
                        <span class="absolute -translate-y-1/2 pointer-events-none left-4 top-1/2">
                            <svg class="fill-gray-500 dark:fill-gray-400" width="20" height="20"
                                viewBox="0 0 20 20" fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M3.04175 9.37363C3.04175 5.87693 5.87711 3.04199 9.37508 3.04199C12.8731 3.04199 15.7084 5.87693 15.7084 9.37363C15.7084 12.8703 12.8731 15.7053 9.37508 15.7053C5.87711 15.7053 3.04175 12.8703 3.04175 9.37363ZM9.37508 1.54199C5.04902 1.54199 1.54175 5.04817 1.54175 9.37363C1.54175 13.6991 5.04902 17.2053 9.37508 17.2053C11.2674 17.2053 13.003 16.5344 14.357 15.4176L17.177 18.238C17.4699 18.5309 17.9448 18.5309 18.2377 18.238C18.5306 17.9451 18.5306 17.4703 18.2377 17.1774L15.418 14.3573C16.5365 13.0033 17.2084 11.2669 17.2084 9.37363C17.2084 5.04817 13.7011 1.54199 9.37508 1.54199Z"
                                    fill="" />
                            </svg>
                        </span>
                        <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Pesquisar no painel..."
                            class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-200 bg-transparent py-2.5 pl-12 pr-4 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-white/3 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800 xl:w-[340px]" />
                    </div>
                </form>
            </div>
        </div>

        <div class="items-center justify-between w-full gap-4 px-5 py-4 xl:flex xl:justify-end xl:px-0">
            <div class="flex items-center gap-2 2xsm:gap-3">
                <form method="POST" action="<?php echo e(route('theme.toggle')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit"
                        class="relative flex items-center justify-center text-gray-500 transition-colors bg-white border border-gray-200 rounded-full hover:text-gray-700 h-11 w-11 hover:bg-gray-100 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-white admin-hover-accent"
                        title="Alternar tema">
                        <i class="bi bi-moon-stars-fill text-slate-600 text-xl dark:text-yellow-400"></i>
                    </button>
                </form>

                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open"
                        class="relative flex items-center justify-center text-gray-500 transition-colors bg-white border border-gray-200 rounded-full hover:text-gray-700 h-11 w-11 hover:bg-gray-100 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-white admin-hover-accent"
                        title="Notificações">
                        <i class="bi bi-bell"></i>
                        <?php if($unreadCount > 0): ?>
                            <span class="absolute -top-1 -right-1 min-w-[18px] rounded-full bg-brand-500 px-1 py-0.5 text-[10px] font-semibold text-white text-center">
                                <?php echo e($unreadCount > 99 ? '99+' : $unreadCount); ?>

                            </span>
                        <?php endif; ?>
                    </button>
                    <div x-show="open"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-95 translate-y-[-6px]"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                        x-transition:leave-end="opacity-0 scale-95 translate-y-[-6px]"
                        @click.outside="open = false"
                        style="display: none;"
                        class="absolute right-0 mt-3 w-80 rounded-2xl border border-gray-100 bg-white shadow-[0_10px_40px_-10px_rgba(11,46,91,0.2)] p-3 z-50 dark:border-gray-800 dark:bg-gray-900">
                        <div class="flex items-center justify-between px-2 pb-3 border-b border-gray-100 dark:border-gray-800">
                            <div>
                                <p class="text-sm font-bold text-gray-800 dark:text-white">Notificações</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400"><?php echo e($unreadCount); ?> pendente(s)</p>
                            </div>
                            <a href="<?php echo e(route('pharmacy.notifications')); ?>"
                               class="text-xs font-semibold text-brand-500 hover:text-[#F2A93B] transition">
                                Ver todas
                            </a>
                        </div>

                        <div class="mt-3 space-y-2 max-h-72 overflow-y-auto custom-scrollbar">
                            <?php $__empty_1 = true; $__currentLoopData = $topbarNotifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="rounded-xl border border-gray-200 bg-gray-50 p-3 dark:border-gray-800 dark:bg-gray-800/60">
                                    <div class="space-y-1">
                                        <p class="text-sm font-semibold text-gray-800 dark:text-white"><?php echo e($notification->title); ?></p>
                                        <p class="text-xs text-gray-600 dark:text-gray-300"><?php echo e($notification->message); ?></p>
                                    </div>
                                    <p class="mt-2 text-[10px] text-gray-500 dark:text-gray-400">
                                        <?php echo e($notification->created_at?->format('d/m/Y H:i')); ?>

                                    </p>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <p class="text-sm text-gray-500 dark:text-gray-400 px-2 py-6 text-center">
                                    Sem novas notificações.
                                </p>
                            <?php endif; ?>
                        </div>

                        <?php if($unreadCount > 0): ?>
                            <form method="POST" action="<?php echo e(route('pharmacy.notifications.read_all')); ?>" class="mt-3">
                                <?php echo csrf_field(); ?>
                                <button type="submit"
                                    class="w-full inline-flex items-center justify-center rounded-xl border border-brand-500 px-3 py-2 text-xs font-bold text-brand-500 hover:bg-[#F2A93B] hover:text-[#0b2e5b]">
                                    Marcar todas como lidas
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open"
                    class="flex items-center gap-3 rounded-full border border-gray-200 bg-white p-1 pr-4 text-sm font-bold text-[#0b2e5b] hover:bg-slate-50 transition-all dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-[#26D48C]/20 z-10 relative admin-hover-accent">
                    <div class="h-10 w-10 rounded-full border-2 border-white shadow-sm overflow-hidden shrink-0">
                        <?php if($avatarUrl): ?>
                            <img src="<?php echo e($avatarUrl); ?>" alt="Foto de <?php echo e($pharmacyName); ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <span class="w-full h-full bg-[#0b2e5b] text-[#26D48C] flex items-center justify-center font-black text-lg">
                                <?php echo e($userInitial); ?>

                            </span>
                        <?php endif; ?>
                    </div>
                    <i class="bi bi-chevron-down text-[10px] transition-transform duration-300" :class="open ? 'rotate-180' : ''"></i>
                </button>

                <div x-show="open"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95 translate-y-[-10px]"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                    x-transition:leave-end="opacity-0 scale-95 translate-y-[-10px]"
                    @click.outside="open = false"
                    style="display: none;"
                    class="absolute right-0 mt-3 w-64 rounded-[1.5rem] border border-gray-100 bg-white shadow-[0_10px_40px_-10px_rgba(11,46,91,0.15)] p-2 z-50 dark:border-gray-800 dark:bg-gray-900">

                    <div class="flex items-center gap-3 px-3 py-3 mb-2 border-b border-gray-50 dark:border-gray-800">
                        <div class="h-12 w-12 rounded-full border-2 border-white shadow-sm overflow-hidden shrink-0 bg-slate-100">
                            <?php if($avatarUrl): ?>
                                <img src="<?php echo e($avatarUrl); ?>" alt="Foto de <?php echo e($pharmacyName); ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <span class="w-full h-full bg-[#0b2e5b] text-[#26D48C] flex items-center justify-center font-black text-xl">
                                    <?php echo e($userInitial); ?>

                                </span>
                            <?php endif; ?>
                        </div>
                        <div class="flex-1 truncate">
                            <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">Gestor</p>
                            <p class="text-base font-bold text-[#0b2e5b] dark:text-white truncate" title="<?php echo e($pharmacyName); ?>">
                                <?php echo e($pharmacyName); ?>

                            </p>
                        </div>
                    </div>

                    <button type="button" id="openAdminProfileModal"
                        class="group w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-gray-600 hover:bg-slate-50 hover:text-[#0b2e5b] transition-all dark:text-gray-200 dark:hover:bg-gray-800">
                        <i class="bi bi-pencil-square text-lg text-gray-400 group-hover:text-[#26D48C] transition-colors"></i>
                        Editar perfil
                    </button>
                    <button type="button" id="openAdminSystemModal"
                        class="group w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-gray-600 hover:bg-slate-50 hover:text-[#0b2e5b] transition-all dark:text-gray-200 dark:hover:bg-gray-800">
                        <i class="bi bi-gear text-lg text-gray-400 group-hover:text-[#26D48C] transition-colors"></i>
                        Notificações
                    </button>

                    <a href="<?php echo e(route('pharmacy.profile')); ?>" class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-gray-600 hover:bg-slate-50 hover:text-[#0b2e5b] transition-all dark:text-gray-200 dark:hover:bg-gray-800">
                        <i class="bi bi-person-circle text-lg text-gray-400 group-hover:text-[#26D48C] transition-colors"></i>
                        Meu perfil
                    </a>

                    <a href="<?php echo e(route('pharmacy.settings')); ?>" class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-gray-600 hover:bg-slate-50 hover:text-[#0b2e5b] transition-all dark:text-gray-200 dark:hover:bg-gray-800">
                        <i class="bi bi-sliders text-lg text-gray-400 group-hover:text-[#26D48C] transition-colors"></i>
                        Configurações
                    </a>

                    <div class="my-2 border-t border-gray-50 dark:border-gray-800"></div>

                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="group w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-bold text-red-500 hover:bg-red-50 transition-all dark:hover:bg-red-500/10">
                            <i class="bi bi-box-arrow-right text-lg transition-transform group-hover:translate-x-1"></i>
                            Terminar sessão
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
<?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\pharmacy\partials\admin-header.blade.php ENDPATH**/ ?>