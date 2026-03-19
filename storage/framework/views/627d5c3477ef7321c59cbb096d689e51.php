<?php
$adminUser = auth()->user();
$adminName = (string) ($adminUser?->name ?? 'Administrador');
$adminAvatarUrl = !empty($adminUser?->avatar_path)
    ? \Illuminate\Support\Facades\Storage::url($adminUser->avatar_path)
    : null;
$recentNotifications = \App\Models\AdminNotification::query()
    ->latest()
    ->limit(6)
    ->get();
$unreadNotifications = \App\Models\AdminNotification::query()
    ->where('is_read', false)
    ->count();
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
                <form id="adminGlobalSearchForm" class="relative" autocomplete="off" method="GET" action="<?php echo e(route('admin.search')); ?>">
                    <div class="relative">
                        <span class="absolute -translate-y-1/2 pointer-events-none left-4 top-1/2">
                            <svg class="fill-gray-500 dark:fill-gray-400" width="20" height="20"
                                viewBox="0 0 20 20" fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M3.04175 9.37363C3.04175 5.87693 5.87711 3.04199 9.37508 3.04199C12.8731 3.04199 15.7084 5.87693 15.7084 9.37363C15.7084 12.8703 12.8731 15.7053 9.37508 15.7053C5.87711 15.7053 3.04175 12.8703 3.04175 9.37363ZM9.37508 1.54199C5.04902 1.54199 1.54175 5.04817 1.54175 9.37363C1.54175 13.6991 5.04902 17.2053 9.37508 17.2053C11.2674 17.2053 13.003 16.5344 14.357 15.4176L17.177 18.238C17.4699 18.5309 17.9448 18.5309 18.2377 18.238C18.5306 17.9451 18.5306 17.4703 18.2377 17.1774L15.418 14.3573C16.5365 13.0033 17.2084 11.2669 17.2084 9.37363C17.2084 5.04817 13.7011 1.54199 9.37508 1.54199Z"
                                    fill="" />
                            </svg>
                        </span>
                        <input id="adminGlobalSearchInput" name="q" type="text" placeholder="Pesquisar no painel..."
                            class="h-11 w-full rounded-lg border border-gray-200 bg-white py-2.5 pl-12 pr-4 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-none focus:ring-0 focus-visible:outline-none focus-visible:ring-0 focus-visible:outline-offset-0 dark:border-gray-800 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-500 xl:w-[340px]" />
                        <div id="adminGlobalSearchSuggestions" class="admin-search-suggestions hidden"></div>
                    </div>
                </form>
            </div>
        </div>

        <div class="items-center justify-between w-full gap-4 px-5 py-4 xl:flex xl:justify-end xl:px-0">
            <div class="flex items-center gap-2 2xsm:gap-3">
                <button
                    class="relative flex items-center justify-center text-gray-500 transition-colors bg-white border border-gray-200 rounded-full hover:text-gray-700 h-11 w-11 hover:bg-gray-100 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-white admin-hover-accent"
                    @click="$store.theme.toggle()">
                    <i class="bi bi-sun-fill hidden dark:block text-yellow-400 text-xl"></i> 
                    <i class="bi bi-moon-stars-fill dark:hidden text-slate-600 text-xl"></i>
                </button>

                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open"
                        class="relative flex items-center justify-center overflow-visible text-gray-500 transition-colors bg-white border border-gray-200 rounded-full hover:text-gray-700 h-11 w-11 hover:bg-gray-100 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-white admin-hover-accent">
                        <i class="bi bi-bell text-lg leading-none"></i>
                        <span id="admin-panel-notifications-badge"
                            data-unread-total="<?php echo e($unreadNotifications); ?>"
                            class="absolute -top-1 -right-1 min-w-[18px] rounded-full bg-brand-500 px-1 py-0.5 text-[10px] font-semibold text-white text-center <?php echo e($unreadNotifications > 0 ? '' : 'hidden'); ?>">
                            <?php echo e($unreadNotifications > 99 ? '99+' : $unreadNotifications); ?>

                        </span>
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
                        class="absolute right-0 mt-3 w-80 rounded-2xl border border-gray-100 bg-white shadow-[0_10px_40px_-10px_rgba(11,46,91,0.2)] p-3 z-50 dark:border-gray-800 dark:bg-gray-900"
                        data-admin-notifications-dropdown>
                        <div class="flex items-center justify-between px-2 pb-3 border-b border-gray-100 dark:border-gray-800">
                            <div>
                                <p class="text-sm font-bold text-gray-800 dark:text-white">Notificações</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    <?php echo e($unreadNotifications); ?> pendente(s)
                                </p>
                            </div>
                            <a href="<?php echo e(route('admin.notificacoes')); ?>"
                               class="text-xs font-semibold text-brand-500 hover:text-[#F2A93B] transition">
                                Ver todas
                            </a>
                        </div>

                        <div class="mt-3 space-y-2 max-h-72 overflow-y-auto custom-scrollbar">
                            <?php $__empty_1 = true; $__currentLoopData = $recentNotifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    $isUnread = ! $notification->is_read;
                                ?>
                                <div class="rounded-xl border p-3 <?php echo e($isUnread ? 'bg-brand-50 border-brand-200 dark:bg-brand-500/10 dark:border-brand-500/30' : 'bg-gray-50 border-gray-200 dark:bg-gray-800/60 dark:border-gray-800'); ?>"
                                     data-notification-item data-unread="<?php echo e($isUnread ? '1' : '0'); ?>">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="space-y-1">
                                            <p class="text-sm font-semibold text-gray-800 dark:text-white"><?php echo e($notification->title); ?></p>
                                            <p class="text-xs text-gray-600 dark:text-gray-300">
                                                <?php echo e(\Illuminate\Support\Str::limit((string) $notification->message, 80)); ?>

                                            </p>
                                        </div>
                                        <?php if($isUnread): ?>
                                            <form method="POST" action="<?php echo e(route('admin.notifications.read', $notification)); ?>"
                                                  class="js-admin-notification-read-mini">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit"
                                                    class="rounded-full border border-brand-500 px-2 py-1 text-[10px] font-semibold text-brand-500 hover:bg-[#F2A93B] hover:text-[#0b2e5b]">
                                                    Lida
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                    <p class="mt-2 text-[10px] text-gray-500 dark:text-gray-400">
                                        <?php echo e($notification->created_at?->format('d/m/Y H:i')); ?>

                                    </p>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <p class="text-sm text-gray-500 dark:text-gray-400 px-2 py-6 text-center">
                                    Sem notificações no momento.
                                </p>
                            <?php endif; ?>
                        </div>

                        <?php if($unreadNotifications > 0): ?>
                            <form method="POST" action="<?php echo e(route('admin.notifications.read_all')); ?>"
                                  class="js-admin-notification-read-all-mini mt-3">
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
        class="flex items-center gap-3 rounded-full border border-gray-200 bg-white p-1 pr-4 text-sm font-bold text-[#0b2e5b] hover:bg-slate-50 hover:border-[#26D48C]/30 transition-all dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-[#26D48C]/20 z-10 relative admin-hover-accent">
        
        <div class="h-10 w-10 rounded-full border-2 border-white shadow-sm overflow-hidden shrink-0">
            <?php if(!empty($adminAvatarUrl)): ?>
                
                <img src="<?php echo e($adminAvatarUrl); ?>" alt="Foto de <?php echo e($adminName); ?>" class="w-full h-full object-cover">
            <?php else: ?>
                
                <span class="w-full h-full bg-[#0b2e5b] text-[#26D48C] flex items-center justify-center font-black text-lg">
                    <?php echo e(strtoupper(substr($adminName, 0, 1))); ?>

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
        class="absolute right-0 mt-3 w-60 rounded-[1.5rem] border border-gray-100 bg-white shadow-[0_10px_40px_-10px_rgba(11,46,91,0.15)] p-2 z-50 dark:border-gray-800 dark:bg-gray-900">
        
        <div class="flex items-center gap-3 px-3 py-3 mb-2 border-b border-gray-50 dark:border-gray-800">
            <div class="h-12 w-12 rounded-full border-2 border-white shadow-sm overflow-hidden shrink-0 bg-slate-100">
                <?php if(!empty($adminAvatarUrl)): ?>
                    <img src="<?php echo e($adminAvatarUrl); ?>" alt="Foto de <?php echo e($adminName); ?>" class="w-full h-full object-cover">
                <?php else: ?>
                    <span class="w-full h-full bg-[#0b2e5b] text-[#26D48C] flex items-center justify-center font-black text-xl">
                        <?php echo e(strtoupper(substr($adminName, 0, 1))); ?>

                    </span>
                <?php endif; ?>
            </div>
            <div class="flex-1 truncate">
                <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">Administrador</p>
                <p class="text-base font-bold text-[#0b2e5b] dark:text-white truncate" title="<?php echo e($adminName); ?>">
                    <?php echo e($adminName); ?>

                </p>
            </div>
        </div>

        <a href="<?php echo e(route('admin.profile')); ?>" class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-gray-600 hover:bg-slate-50 hover:text-[#0b2e5b] transition-all dark:text-gray-200 dark:hover:bg-gray-800">
            <i class="bi bi-person-circle text-lg text-gray-400 group-hover:text-[#26D48C] transition-colors"></i>
            Meu Perfil
        </a>

        <a href="<?php echo e(route('admin.settings')); ?>" class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-gray-600 hover:bg-slate-50 hover:text-[#0b2e5b] transition-all dark:text-gray-200 dark:hover:bg-gray-800">
            <i class="bi bi-sliders text-lg text-gray-400 group-hover:text-[#26D48C] transition-colors"></i>
            Configurações
        </a>

        <div class="my-2 border-t border-gray-50 dark:border-gray-800"></div>

        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="group w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-bold text-red-500 hover:bg-red-50 transition-all dark:hover:bg-red-500/10">
                <i class="bi bi-box-arrow-right text-lg transition-transform group-hover:translate-x-1"></i>
                Terminar Sessão
            </button>
        </form>
    </div>
</div>
        </div>
    </div>
</header>

<?php $__env->startPush('scripts'); ?>
<script id="admin-global-search-data" type="application/json">
<?php echo json_encode([
    ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'keywords' => 'painel inicio dashboard resumo'],
    ['label' => 'Farmácias', 'url' => route('admin.farmacias'), 'keywords' => 'farmacias farmacia parceiros lojas'],
    ['label' => 'Usuários', 'url' => route('admin.usuarios'), 'keywords' => 'usuarios pacientes administradores contas'],
    ['label' => 'Vendas', 'url' => route('admin.vendas'), 'keywords' => 'vendas reservas receitas faturamento'],
    ['label' => 'Auditoria', 'url' => route('admin.auditoria'), 'keywords' => 'auditoria historico eventos'],
    ['label' => 'Notificações', 'url' => route('admin.notificacoes'), 'keywords' => 'notificacoes alertas avisos'],
    ['label' => 'Meu perfil', 'url' => route('admin.profile'), 'keywords' => 'perfil conta administrador'],
    ['label' => 'Configurações', 'url' => route('admin.settings'), 'keywords' => 'configuracoes preferencias painel'],
    ['label' => 'Controle de acesso', 'url' => route('admin.access_control'), 'keywords' => 'permissoes acessos roles'],
    ['label' => 'Comunicados', 'url' => route('admin.comunicados'), 'keywords' => 'comunicados avisos sistema'],
    ['label' => 'Saúde do sistema', 'url' => route('admin.saude'), 'keywords' => 'saude sistema monitoramento'],
    ['label' => 'Split de pagamento', 'url' => route('admin.split'), 'keywords' => 'split financeiro taxa'],
    ['label' => 'Repasses', 'url' => route('admin.repasses'), 'keywords' => 'repasses pagamentos financeiro'],
    ['label' => 'Geofencing', 'url' => route('admin.geofencing'), 'keywords' => 'geofencing localizacao mapa'],
    ['label' => 'Mapa de calor', 'url' => route('admin.heatmap'), 'keywords' => 'heatmap mapa calor buscas'],
    ['label' => 'Ranking', 'url' => route('admin.performance'), 'keywords' => 'ranking performance desempenho'],
    ['label' => 'Logs do sistema', 'url' => route('admin.logs'), 'keywords' => 'logs sistema auditoria eventos'],
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>

</script>
<script>
    (() => {
        const form = document.getElementById('adminGlobalSearchForm');
        const input = document.getElementById('adminGlobalSearchInput');
        const suggestions = document.getElementById('adminGlobalSearchSuggestions');
        const dataScript = document.getElementById('admin-global-search-data');
        const items = dataScript ? JSON.parse(dataScript.textContent || '[]') : [];
        const suggestionsRoute = "<?php echo e(route('admin.search.suggestions')); ?>";
        let timer = null;
        let controller = null;
        let latestSuggestions = [];

        const normalize = (value) => String(value || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '');

        const hideSuggestions = () => {
            if (!suggestions) return;
            suggestions.innerHTML = '';
            suggestions.classList.add('hidden');
        };

        const renderSuggestions = (matches) => {
            if (!suggestions) return;
            suggestions.innerHTML = '';
            latestSuggestions = Array.isArray(matches) ? matches : [];

            if (!Array.isArray(matches) || matches.length === 0) {
                suggestions.classList.add('hidden');
                return;
            }

            matches.forEach((item) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'admin-search-suggestion-item';
                button.textContent = item.label || '';
                button.addEventListener('click', () => {
                    window.location.href = item.url;
                });
                suggestions.appendChild(button);
            });

            suggestions.classList.remove('hidden');
        };

        const getMatches = (term) => {
            const query = normalize(term).trim();
            const pool = Array.isArray(items) ? items : [];
            if (query === '') {
                return pool.slice(0, 6);
            }

            return pool
                .filter((item) => {
                    const haystack = normalize(item.label) + ' ' + normalize(item.keywords);
                    return haystack.includes(query);
                })
                .slice(0, 6);
        };

        const fetchSuggestions = (term) => {
            const trimmed = String(term || '').trim();
            if (trimmed.length < 2) {
                renderSuggestions(getMatches(trimmed));
                return;
            }

            if (controller) {
                controller.abort();
            }
            controller = new AbortController();

            fetch(`${suggestionsRoute}?term=${encodeURIComponent(trimmed)}`, {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                signal: controller.signal,
            })
                .then((response) => response.ok ? response.json() : { suggestions: [] })
                .then((data) => {
                    const serverSuggestions = Array.isArray(data?.suggestions) ? data.suggestions : [];
                    if (serverSuggestions.length > 0) {
                        renderSuggestions(serverSuggestions);
                        return;
                    }
                    renderSuggestions(getMatches(trimmed));
                })
                .catch((error) => {
                    if (error?.name !== 'AbortError') {
                        renderSuggestions(getMatches(trimmed));
                    }
                });
        };

        const handleInput = () => {
            const term = String(input?.value || '');
            fetchSuggestions(term);
        };

        input?.addEventListener('input', () => {
            if (timer) {
                clearTimeout(timer);
            }
            timer = setTimeout(handleInput, 120);
        });

        input?.addEventListener('focus', () => {
            handleInput();
        });

        form?.addEventListener('submit', (event) => {
            const term = String(input?.value || '').trim();
            if (!term) {
                event.preventDefault();
                hideSuggestions();
                return;
            }
            if (latestSuggestions.length > 0) {
                event.preventDefault();
                window.location.href = latestSuggestions[0].url;
                return;
            }
        });

        document.addEventListener('click', (event) => {
            if (!suggestions || !input) return;
            if (suggestions.contains(event.target) || input.contains(event.target)) return;
            hideSuggestions();
        });
    })();
</script>
<script>
    (() => {
        const badge = document.getElementById('admin-panel-notifications-badge');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const dropdown = document.querySelector('[data-admin-notifications-dropdown]');
        const items = dropdown ? Array.from(dropdown.querySelectorAll('[data-notification-item]')) : [];
        const markButtons = dropdown ? Array.from(dropdown.querySelectorAll('.js-admin-notification-read-mini')) : [];
        const markAllForm = dropdown ? dropdown.querySelector('.js-admin-notification-read-all-mini') : null;
        let unreadCount = badge ? Number(badge.dataset.unreadTotal || badge.textContent || 0) : 0;

        const updateBadge = () => {
            if (!badge) return;
            badge.textContent = unreadCount > 99 ? '99+' : String(unreadCount);
            badge.classList.toggle('hidden', unreadCount === 0);
        };

        const postJson = async (url) => {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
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

        const markItemRead = (item) => {
            if (!item) return;
            if (item.dataset.unread === '1') {
                unreadCount = Math.max(0, unreadCount - 1);
            }
            item.dataset.unread = '0';
            item.classList.remove('bg-brand-50', 'border-brand-200', 'dark:bg-brand-500/10', 'dark:border-brand-500/30');
            item.classList.add('bg-gray-50', 'border-gray-200', 'dark:bg-gray-800/60', 'dark:border-gray-800');
            const form = item.querySelector('.js-admin-notification-read-mini');
            if (form) form.remove();
        };

        markButtons.forEach((form) => {
            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                const button = form.querySelector('button[type="submit"]');
                if (button) button.disabled = true;
                try {
                    await postJson(form.action);
                    markItemRead(form.closest('[data-notification-item]'));
                    updateBadge();
                } catch (error) {
                    if (button) button.disabled = false;
                }
            });
        });

        if (markAllForm) {
            markAllForm.addEventListener('submit', async (event) => {
                event.preventDefault();
                const button = markAllForm.querySelector('button[type="submit"]');
                if (button) button.disabled = true;
                try {
                    await postJson(markAllForm.action);
                    unreadCount = 0;
                    items.forEach(markItemRead);
                    updateBadge();
                } catch (error) {
                    if (button) button.disabled = false;
                }
            });
        }

        updateBadge();
    })();
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views/admin/partials/header.blade.php ENDPATH**/ ?>