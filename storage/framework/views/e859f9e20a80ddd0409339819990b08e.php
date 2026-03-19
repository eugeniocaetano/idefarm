<!DOCTYPE html>
<html lang="pt-BR" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo $__env->yieldContent('title', 'IdeFarm | Admin'); ?></title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/admin.css', 'resources/js/app.js']); ?>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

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
                        body.classList.add('dark', 'bg-gray-900');
                    } else {
                        html.classList.remove('dark');
                        body.classList.remove('dark', 'bg-gray-900');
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
                document.body.classList.add('dark', 'bg-gray-900');
            } else {
                document.documentElement.classList.remove('dark');
                document.body.classList.remove('dark', 'bg-gray-900');
            }
        })();
    </script>

    <?php echo $__env->yieldPushContent('head'); ?>
</head>

<body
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

    <div class="min-h-screen xl:flex">
        <?php echo $__env->make('admin.partials.backdrop', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->make('admin.partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <div class="flex-1 transition-all duration-300 ease-in-out"
            :class="{
                'xl:ml-[290px]': $store.sidebar.isExpanded || $store.sidebar.isHovered,
                'xl:ml-[90px]': !$store.sidebar.isExpanded && !$store.sidebar.isHovered,
                'ml-0': $store.sidebar.isMobileOpen
            }">
            <?php echo $__env->make('admin.partials.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <div id="admin-page-shell" class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </div>
    </div>

    <script>
        (() => {
            const filterBlocks = new Map();
            const normalize = (value) => String(value || '').toLowerCase();
            const resolveById = (scope, id) => {
                if (!id) return null;
                if (scope && typeof scope.getElementById === 'function') {
                    return scope.getElementById(id);
                }
                if (scope && typeof scope.querySelector === 'function') {
                    return scope.querySelector(`#${id}`);
                }
                return null;
            };
            const toDate = (year, month, day, hour = 0, minute = 0, second = 0) => {
                const parsed = new Date(year, month - 1, day, hour, minute, second, 0);
                return Number.isNaN(parsed.getTime()) ? null : parsed;
            };
            const tryParseDate = (rawValue) => {
                const raw = String(rawValue || '').trim();
                if (raw === '') return null;

                const isoMatch = raw.match(/^(\d{4})-(\d{2})-(\d{2})(?:[T\s](\d{2}):(\d{2})(?::(\d{2}))?)?$/);
                if (isoMatch) {
                    return toDate(
                        Number(isoMatch[1]),
                        Number(isoMatch[2]),
                        Number(isoMatch[3]),
                        Number(isoMatch[4] || 0),
                        Number(isoMatch[5] || 0),
                        Number(isoMatch[6] || 0),
                    );
                }

                const brMatch = raw.match(/^(\d{1,2})\/(\d{1,2})\/(\d{4})(?:\s+(\d{1,2}):(\d{2})(?::(\d{2}))?)?$/);
                if (brMatch) {
                    return toDate(
                        Number(brMatch[3]),
                        Number(brMatch[2]),
                        Number(brMatch[1]),
                        Number(brMatch[4] || 0),
                        Number(brMatch[5] || 0),
                        Number(brMatch[6] || 0),
                    );
                }

                return null;
            };
            const extractDateFromText = (value) => {
                const text = String(value || '');
                const brMatch = text.match(/\b\d{1,2}\/\d{1,2}\/\d{4}(?:\s+\d{1,2}:\d{2}(?::\d{2})?)?\b/);
                if (brMatch) {
                    return tryParseDate(brMatch[0]);
                }
                const isoMatch = text.match(/\b\d{4}-\d{2}-\d{2}(?:[T\s]\d{2}:\d{2}(?::\d{2})?)?\b/);
                if (isoMatch) {
                    return tryParseDate(isoMatch[0]);
                }
                return null;
            };
            const parseRowDate = (row) => {
                const directDate = tryParseDate(row.dataset.filterDate || '');
                if (directDate) return directDate;

                const fromSearchText = extractDateFromText(row.dataset.searchText || '');
                if (fromSearchText) return fromSearchText;

                return extractDateFromText(row.textContent || '');
            };
            const boundaryDate = (value, endOfDay = false) => {
                const date = tryParseDate(`${String(value || '').trim()} ${endOfDay ? '23:59:59' : '00:00:00'}`);
                return date;
            };
            const ensureDateRangeInputs = (block, rows) => {
                if (block.dataset.disableDateRange === '1') {
                    return {
                        dateStartInput: null,
                        dateEndInput: null,
                        dateClearButton: null,
                    };
                }

                let dateStartInput = block.querySelector('[data-table-date-start]');
                let dateEndInput = block.querySelector('[data-table-date-end]');
                let dateClearButton = block.querySelector('[data-table-date-clear]');
                if (dateStartInput && dateEndInput) {
                    return { dateStartInput, dateEndInput, dateClearButton };
                }

                const hasDateRows = rows.some((row) => parseRowDate(row) !== null);
                if (!hasDateRows) {
                    return {
                        dateStartInput: null,
                        dateEndInput: null,
                        dateClearButton: null,
                    };
                }

                const wrapper = document.createElement('div');
                wrapper.className = 'flex flex-wrap items-center gap-2';
                wrapper.innerHTML = `
                    <input type="date"
                           data-table-date-start
                           aria-label="Data inicial"
                           class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
                    <input type="date"
                           data-table-date-end
                           aria-label="Data final"
                           class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
                    <button type="button"
                            data-table-date-clear
                            class="inline-flex h-10 items-center justify-center rounded-lg border border-gray-200 px-3 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">
                        Limpar datas
                    </button>
                `;

                block.appendChild(wrapper);
                dateStartInput = block.querySelector('[data-table-date-start]');
                dateEndInput = block.querySelector('[data-table-date-end]');
                dateClearButton = block.querySelector('[data-table-date-clear]');

                return { dateStartInput, dateEndInput, dateClearButton };
            };

            const initFilterBlock = (block, scope = document) => {
                const tableId = block.dataset.tableId;
                if (!tableId) return;

                const table = resolveById(scope, tableId) || document.getElementById(tableId);
                if (!table) return;

                let rows = Array.from(table.querySelectorAll('tbody tr'));
                if (rows.length === 0) {
                    rows = Array.from(table.querySelectorAll('[data-filter-row]'));
                }
                if (rows.length === 0) return;

                const searchInput = block.querySelector('[data-table-search]');
                const selects = Array.from(block.querySelectorAll('[data-table-filter]'));
                const counter = block.querySelector('[data-table-count]');
                const { dateStartInput, dateEndInput, dateClearButton } = ensureDateRangeInputs(block, rows);

                const applyFilters = () => {
                    const query = searchInput ? normalize(searchInput.value).trim() : '';
                    const filters = selects
                        .map((select) => ({
                            key: select.dataset.filterKey || '',
                            value: normalize(select.value).trim(),
                        }))
                        .filter((filter) => filter.key !== '');
                    const startDate = dateStartInput ? boundaryDate(dateStartInput.value, false) : null;
                    const endDate = dateEndInput ? boundaryDate(dateEndInput.value, true) : null;

                    let visibleCount = 0;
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

                        if (visible && (startDate || endDate)) {
                            const rowDate = parseRowDate(row);
                            if (!rowDate) {
                                visible = false;
                            } else {
                                if (startDate && rowDate < startDate) {
                                    visible = false;
                                }
                                if (visible && endDate && rowDate > endDate) {
                                    visible = false;
                                }
                            }
                        }

                        row.classList.toggle('hidden', !visible);
                        if (visible) visibleCount += 1;
                    });

                    if (counter) {
                        counter.textContent = String(visibleCount);
                    }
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
                const bindDateInput = (input, siblingInput, mode) => {
                    if (!input || input.dataset.filterBound === '1') return;
                    input.addEventListener('change', () => {
                        if (siblingInput && input.value && siblingInput.value) {
                            if (mode === 'start' && input.value > siblingInput.value) {
                                siblingInput.value = input.value;
                            }
                            if (mode === 'end' && input.value < siblingInput.value) {
                                siblingInput.value = input.value;
                            }
                        }
                        applyFilters();
                    });
                    input.dataset.filterBound = '1';
                };
                bindDateInput(dateStartInput, dateEndInput, 'start');
                bindDateInput(dateEndInput, dateStartInput, 'end');
                if (dateClearButton && dateClearButton.dataset.filterBound !== '1') {
                    dateClearButton.addEventListener('click', () => {
                        if (dateStartInput) dateStartInput.value = '';
                        if (dateEndInput) dateEndInput.value = '';
                        applyFilters();
                    });
                    dateClearButton.dataset.filterBound = '1';
                }

                filterBlocks.set(tableId, applyFilters);
                applyFilters();
            };

            const createAutoFilterBlock = (table, scope = document) => {
                const tableId = table.id || `admin-auto-table-${Math.random().toString(36).slice(2, 9)}`;
                table.id = tableId;

                const existing = scope.querySelector(`[data-admin-table-filter][data-table-id="${tableId}"]`)
                    || document.querySelector(`[data-admin-table-filter][data-table-id="${tableId}"]`);
                if (existing) return null;

                const rows = table.querySelectorAll('tbody tr');
                if (rows.length < 4) return null;

                const host = table.closest('.overflow-x-auto')?.parentElement;
                if (!host) return null;

                const wrapper = document.createElement('div');
                wrapper.className = 'mb-3 flex flex-wrap items-center gap-2';
                wrapper.setAttribute('data-admin-table-filter', '');
                wrapper.setAttribute('data-table-id', tableId);
                wrapper.innerHTML = `
                    <div class="relative">
                        <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text"
                               data-table-search
                               placeholder="Pesquisar na tabela"
                               class="h-10 w-72 rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
                    </div>
                `;
                host.insertBefore(wrapper, host.firstChild);
                return wrapper;
            };

            window.initAdminTableFilters = (scope = document) => {
                scope.querySelectorAll('[data-admin-table-filter]').forEach((block) => initFilterBlock(block, scope));
                scope.querySelectorAll('table').forEach((table) => {
                    const block = createAutoFilterBlock(table, scope);
                    if (block) {
                        initFilterBlock(block, scope);
                    }
                });
            };

            window.applyAdminTableFilters = (tableId = '') => {
                if (tableId) {
                    const apply = filterBlocks.get(tableId);
                    if (apply) apply();
                    return;
                }
                filterBlocks.forEach((apply) => apply());
            };

            window.initAdminTableFilters(document);
        })();
    </script>

    <script>
        (() => {
            const sidebar = document.getElementById('sidebar');
            const contentShellSelector = '#admin-page-shell';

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
                window.initAdminTableFilters?.(document);
                window.applyAdminTableFilters?.();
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
<?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views/layouts/admin.blade.php ENDPATH**/ ?>