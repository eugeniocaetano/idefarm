<!DOCTYPE html>
<html lang="pt-BR" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo $__env->yieldContent('title', 'IdeFarm | Farmácia'); ?></title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/admin.css', 'resources/js/app.js']); ?>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        (function() {
            const serverTheme = "<?php echo e(auth()->check() && auth()->user()?->dark_mode ? 'dark' : 'light'); ?>";
            localStorage.setItem('theme', serverTheme);
        })();
    </script>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('theme', {
                init() {
                    const savedTheme = localStorage.getItem('theme');
                    const systemTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                    this.theme = savedTheme || systemTheme;
                    this.updateTheme();
                },
                theme: 'light',
                toggle() {
                    this.theme = this.theme === 'light' ? 'dark' : 'light';
                    localStorage.setItem('theme', this.theme);
                    this.updateTheme();
                },
                updateTheme() {
                    const html = document.documentElement;
                    const body = document.body;
                    if (this.theme === 'dark') {
                        html.classList.add('dark');
                        body.classList.add('dark', 'bg-gray-900', 'theme-dark');
                    } else {
                        html.classList.remove('dark');
                        body.classList.remove('dark', 'bg-gray-900', 'theme-dark');
                    }
                }
            });

            Alpine.store('sidebar', {
                isExpanded: window.innerWidth >= 1280,
                isMobileOpen: false,
                isHovered: false,
                toggleExpanded() {
                    this.isExpanded = !this.isExpanded;
                    this.isMobileOpen = false;
                },
                toggleMobileOpen() {
                    this.isMobileOpen = !this.isMobileOpen;
                },
                setMobileOpen(val) {
                    this.isMobileOpen = val;
                },
                setHovered(val) {
                    if (window.innerWidth >= 1280 && !this.isExpanded) {
                        this.isHovered = val;
                    }
                }
            });
        });
    </script>

    <script>
        (function() {
            const savedTheme = localStorage.getItem('theme');
            const systemTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            const theme = savedTheme || systemTheme;
            if (theme === 'dark') {
                document.documentElement.classList.add('dark');
                document.body.classList.add('dark', 'bg-gray-900', 'theme-dark');
            } else {
                document.documentElement.classList.remove('dark');
                document.body.classList.remove('dark', 'bg-gray-900', 'theme-dark');
            }
        })();
    </script>

    <?php echo $__env->yieldPushContent('head'); ?>
</head>

<body class="pharmacy-admin"
    x-data="{ 'loaded': true}"
    x-init="$store.sidebar.isExpanded = window.innerWidth >= 1280;
    const checkMobile = () => {
        if (window.innerWidth < 1280) {
            $store.sidebar.setMobileOpen(false);
            $store.sidebar.isExpanded = false;
        } else {
            $store.sidebar.isMobileOpen = false;
            $store.sidebar.isExpanded = true;
        }
    };
    window.addEventListener('resize', checkMobile);">

    <div class="pharmacy-shell min-h-screen xl:flex">
        <?php echo $__env->make('admin.partials.backdrop', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->make('pharmacy.partials.admin-sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <div class="flex-1 min-w-0 transition-all duration-300 ease-in-out"
            :class="{
                'xl:ml-[290px]': $store.sidebar.isExpanded,
                'xl:ml-[90px]': !$store.sidebar.isExpanded,
                'ml-0': $store.sidebar.isMobileOpen
            }">
            <?php echo $__env->make('pharmacy.partials.admin-header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <div id="pharmacy-page-shell" class="pharmacy-content p-4 mx-auto w-full max-w-(--breakpoint-2xl) md:p-6">
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </div>
    </div>

    <script>
        (() => {
            const normalize = (value) => String(value || '').toLowerCase().trim();

            const initFilterBlock = (block, scope = document) => {
                const tableId = block.dataset.tableId;
                if (!tableId) return;

                const table = scope.getElementById(tableId) || document.getElementById(tableId);
                if (!table) return;

                let rows = Array.from(table.querySelectorAll('tbody tr'));
                if (rows.length === 0) {
                    rows = Array.from(table.querySelectorAll('[data-filter-row]'));
                }
                if (rows.length === 0) return;

                const searchInput = block.querySelector('[data-table-search]');
                const selects = Array.from(block.querySelectorAll('[data-table-filter]'));

                const applyFilters = () => {
                    const query = searchInput ? normalize(searchInput.value) : '';
                    const filters = selects
                        .map((select) => ({
                            key: select.dataset.filterKey || '',
                            value: normalize(select.value),
                        }))
                        .filter((filter) => filter.key !== '');

                    rows.forEach((row) => {
                        let visible = true;
                        if (query) {
                            const haystack = normalize(row.dataset.searchText || row.textContent);
                            if (!haystack.includes(query)) {
                                visible = false;
                            }
                        }

                        for (const filter of filters) {
                            if (!filter.value) continue;
                            const rowValue = normalize(row.dataset[filter.key] || '');
                            if (rowValue !== filter.value) {
                                visible = false;
                                break;
                            }
                        }

                        row.classList.toggle('hidden', !visible);
                    });
                };

                if (searchInput && searchInput.dataset.filterBound !== '1') {
                    searchInput.addEventListener('input', applyFilters);
                    searchInput.dataset.filterBound = '1';
                }
                selects.forEach((select) => {
                    if (select.dataset.filterBound === '1') return;
                    select.addEventListener('change', applyFilters);
                    select.dataset.filterBound = '1';
                });
                applyFilters();
            };

            const createAutoFilterBlock = (table, scope = document) => {
                const tableId = table.id || `pharmacy-auto-table-${Math.random().toString(36).slice(2, 9)}`;
                table.id = tableId;

                const existing = scope.querySelector(`[data-pharmacy-table-filter][data-table-id="${tableId}"]`)
                    || document.querySelector(`[data-pharmacy-table-filter][data-table-id="${tableId}"]`);
                if (existing) return null;

                const rows = table.querySelectorAll('tbody tr');
                if (rows.length < 4) return null;

                const host = table.closest('.overflow-x-auto')?.parentElement;
                if (!host) return null;

                const wrapper = document.createElement('div');
                wrapper.className = 'mb-3 flex items-center gap-2';
                wrapper.setAttribute('data-pharmacy-table-filter', '');
                wrapper.setAttribute('data-table-id', tableId);
                wrapper.innerHTML = `
                    <div class="relative">
                        <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text"
                               data-table-search
                               placeholder="Pesquisar na tabela"
                               class="h-10 w-72 rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-ideBlue focus:outline-none">
                    </div>
                `;
                host.insertBefore(wrapper, host.firstChild);
                return wrapper;
            };

            window.initPharmacyTableFilters = (scope = document) => {
                scope.querySelectorAll('[data-pharmacy-table-filter]').forEach((block) => initFilterBlock(block, scope));
                scope.querySelectorAll('table').forEach((table) => {
                    const block = createAutoFilterBlock(table, scope);
                    if (block) {
                        initFilterBlock(block, scope);
                    }
                });
            };

            window.initPharmacyTableFilters(document);
        })();
    </script>

    <script>
        (() => {
            const highlightId = new URLSearchParams(window.location.search).get('highlight');
            if (!highlightId) return;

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
        })();
    </script>

    <script>
        (() => {
            const sidebar = document.getElementById('sidebar');
            const contentShellSelector = '#pharmacy-page-shell';

            const markAjaxCrudForms = (scope = document) => {
                scope.querySelectorAll(`${contentShellSelector} form`).forEach((form) => {
                    const method = String(form.getAttribute('method') || 'GET').toUpperCase();
                    if (method === 'GET') return;
                    if (form.dataset.noAjax === '1') return;
                    form.classList.add('js-ajax-crud-form');
                });
            };

            const runAjaxPageScripts = (doc) => {
                doc.querySelectorAll('script[data-ajax-exec]').forEach((scriptTag) => {
                    if (scriptTag.src) {
                        const exists = document.querySelector(`script[src="${scriptTag.src}"]`);
                        if (exists) return;
                        const newScript = document.createElement('script');
                        newScript.src = scriptTag.src;
                        document.body.appendChild(newScript);
                        return;
                    }

                    const inline = document.createElement('script');
                    inline.textContent = scriptTag.textContent || '';
                    document.body.appendChild(inline);
                });
            };

            const replacePageFromHtml = (html, url, pushHistory = true) => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const nextContent = doc.querySelector(contentShellSelector);
                const currentContent = document.querySelector(contentShellSelector);
                if (!nextContent || !currentContent) {
                    window.location.href = url;
                    return;
                }

                currentContent.innerHTML = nextContent.innerHTML;

                const nextSidebar = doc.getElementById('sidebar');
                if (sidebar && nextSidebar) {
                    sidebar.innerHTML = nextSidebar.innerHTML;
                }

                const nextTitle = doc.querySelector('title')?.textContent;
                if (nextTitle) {
                    document.title = nextTitle;
                }

                if (pushHistory) {
                    window.history.pushState({}, '', url);
                }

                runAjaxPageScripts(doc);
                markAjaxCrudForms(document);
                window.initPharmacyTableFilters?.(document);
            };

            const ajaxNavigate = async (url, pushHistory = true) => {
                const response = await fetch(url, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html',
                    },
                    credentials: 'same-origin',
                });
                if (!response.ok) {
                    window.location.href = url;
                    return;
                }
                const html = await response.text();
                replacePageFromHtml(html, url, pushHistory);
            };

            sidebar?.addEventListener('click', (event) => {
                const anchor = event.target.closest('a[href]');
                if (!anchor) return;
                const href = anchor.getAttribute('href') || '';
                if (!href || href.startsWith('#') || anchor.target === '_blank') return;
                event.preventDefault();
                ajaxNavigate(href).catch(() => {
                    window.location.href = href;
                });
            });

            document.addEventListener('submit', (event) => {
                const form = event.target;
                if (!(form instanceof HTMLFormElement)) return;
                if (!form.classList.contains('js-ajax-crud-form')) return;

                event.preventDefault();
                const action = form.getAttribute('action') || window.location.href;
                const method = (form.getAttribute('method') || 'POST').toUpperCase();
                const formData = new FormData(form);

                fetch(action, {
                    method,
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html,application/json',
                    },
                    credentials: 'same-origin',
                })
                    .then(async (response) => {
                        const contentType = response.headers.get('content-type') || '';
                        if (contentType.includes('application/json')) {
                            await ajaxNavigate(window.location.href, false);
                            return;
                        }

                        const html = await response.text();
                        replacePageFromHtml(html, window.location.href, false);
                    })
                    .catch(() => {
                        form.submit();
                    });
            });

            window.addEventListener('popstate', () => {
                ajaxNavigate(window.location.href, false).catch(() => {
                    window.location.reload();
                });
            });

            markAjaxCrudForms(document);
        })();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html>
<?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views/layouts/pharmacy.blade.php ENDPATH**/ ?>