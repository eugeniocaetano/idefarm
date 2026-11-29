<!DOCTYPE html>
<html lang="pt-BR" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo $__env->yieldContent('title', 'IdeFarm | Admin'); ?></title>
    <?php
        $faviconIcoUrl = asset('favicon.ico') . '?v=' . (@filemtime(public_path('favicon.ico')) ?: time());
        $faviconPngUrl = asset('imagens/ideLogo.png') . '?v=' . (@filemtime(public_path('imagens/ideLogo.png')) ?: time());
    ?>
    <link rel="shortcut icon" href="<?php echo e($faviconIcoUrl); ?>">
    <link rel="icon" type="image/x-icon" href="<?php echo e($faviconIcoUrl); ?>">
    <link rel="icon" type="image/png" href="<?php echo e($faviconPngUrl); ?>">
    <link rel="apple-touch-icon" href="<?php echo e($faviconPngUrl); ?>">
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

    <style>
        @keyframes ideReloadSpin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>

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

    <div id="pageReloadOverlay"
        style="position:fixed;inset:0;z-index:100000;display:none;align-items:center;justify-content:center;background:rgba(255,255,255,.72);backdrop-filter:blur(2px);">
        <div style="display:flex;align-items:center;gap:10px;background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:12px 14px;box-shadow:0 12px 28px rgba(15,23,42,.18);max-width:min(92vw,460px);">
            <span style="display:inline-flex;width:30px;height:30px;align-items:center;justify-content:center;border-radius:999px;background:#dbeafe;color:#1d4ed8;">
                <i class="bi bi-arrow-repeat" style="animation:ideReloadSpin .9s linear infinite;"></i>
            </span>
            <p id="pageReloadOverlayText" style="margin:0;color:#1f2937;font-size:14px;font-weight:600;">A processar...</p>
        </div>
    </div>

    <div class="min-h-screen xl:flex">
        <?php echo $__env->make('admin.partials.backdrop', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->make('admin.partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <div class="flex-1 min-w-0 transition-all duration-300 ease-in-out"
            :class="{
                'xl:ml-[290px]': $store.sidebar.isExpanded || $store.sidebar.isHovered,
                'xl:ml-[90px]': !$store.sidebar.isExpanded && !$store.sidebar.isHovered,
                'ml-0': $store.sidebar.isMobileOpen
            }">
            <?php echo $__env->make('admin.partials.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <div id="admin-page-shell" class="min-w-0 p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </div>
    </div>

    <script>
        (() => {
            const filterBlocks = new Map();
            const tablePaginations = new Map();
            const clientPageSize = 8;
            const normalize = (value) => String(value || '')
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/\s+/g, ' ')
                .trim();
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
            const buildPageButtons = (state) => {
                const { pageButtons, totalPages, currentPage } = state;
                if (!pageButtons) return;
                pageButtons.innerHTML = '';

                const pages = [];
                if (totalPages <= 7) {
                    for (let i = 1; i <= totalPages; i += 1) {
                        pages.push(i);
                    }
                } else {
                    pages.push(1);
                    let start = Math.max(2, currentPage - 1);
                    let end = Math.min(totalPages - 1, currentPage + 1);
                    if (start > 2) pages.push('...');
                    for (let i = start; i <= end; i += 1) pages.push(i);
                    if (end < totalPages - 1) pages.push('...');
                    pages.push(totalPages);
                }

                pages.forEach((page) => {
                    if (page === '...') {
                        const ellipsis = document.createElement('span');
                        ellipsis.className = 'px-2 py-1 text-xs text-gray-400 dark:text-gray-500';
                        ellipsis.textContent = '...';
                        pageButtons.appendChild(ellipsis);
                        return;
                    }

                    const button = document.createElement('button');
                    button.type = 'button';
                    button.dataset.page = String(page);
                    button.textContent = String(page);
                    button.className = page === currentPage
                        ? 'inline-flex h-8 min-w-8 items-center justify-center rounded-md bg-brand-500 px-2 text-xs font-semibold text-white'
                        : 'inline-flex h-8 min-w-8 items-center justify-center rounded-md border border-gray-300 px-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800';
                    pageButtons.appendChild(button);
                });
            };
            const hasServerPagination = (table) => {
                const shell = table.closest('section, article, .rounded-2xl, .card, .bg-white') || table.parentElement;
                if (!shell) return false;
                const navs = Array.from(shell.querySelectorAll('nav[role="navigation"]'));
                return navs.some((nav) => nav.querySelector('a.js-admin-paginator-link, [aria-current="page"], .pagination'));
            };
            const renderTablePagination = (state) => {
                const visibleRows = state.rows.filter((row) => !row.classList.contains('hidden'));
                state.totalPages = Math.max(1, Math.ceil(visibleRows.length / state.pageSize));
                if (state.currentPage > state.totalPages) {
                    state.currentPage = state.totalPages;
                }
                if (state.currentPage < 1) {
                    state.currentPage = 1;
                }

                const start = (state.currentPage - 1) * state.pageSize;
                const end = start + state.pageSize;

                let visibleCursor = 0;
                state.rows.forEach((row) => {
                    if (row.classList.contains('hidden')) {
                        row.style.display = '';
                        return;
                    }

                    const inPage = visibleCursor >= start && visibleCursor < end;
                    row.style.display = inPage ? '' : 'none';
                    visibleCursor += 1;
                });

                if (state.info) {
                    state.info.textContent = `Pagina ${state.currentPage} de ${state.totalPages}`;
                }
                if (state.prev) {
                    const disabled = state.currentPage <= 1;
                    state.prev.disabled = disabled;
                    state.prev.classList.toggle('opacity-50', disabled);
                    state.prev.classList.toggle('cursor-not-allowed', disabled);
                }
                if (state.next) {
                    const disabled = state.currentPage >= state.totalPages;
                    state.next.disabled = disabled;
                    state.next.classList.toggle('opacity-50', disabled);
                    state.next.classList.toggle('cursor-not-allowed', disabled);
                }

                buildPageButtons(state);
            };
            const initTablePagination = (table, scope = document) => {
                if (!(table instanceof HTMLTableElement)) return;
                if (table.dataset.disableClientPagination === '1') return;
                if (hasServerPagination(table)) return;

                const tbody = table.querySelector('tbody');
                if (!tbody) return;

                const rows = Array.from(tbody.querySelectorAll(':scope > tr'));
                if (rows.length <= clientPageSize) return;

                let state = tablePaginations.get(table.id);
                if (!state) {
                    const controls = document.createElement('div');
                    controls.className = 'mt-3 flex flex-wrap items-center justify-end gap-2 text-sm';
                    controls.innerHTML = `
                        <button type="button" data-page-action="prev" class="inline-flex h-8 items-center justify-center rounded-md border border-gray-300 px-3 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">Anterior</button>
                        <span data-page-info class="text-xs font-semibold text-gray-600 dark:text-gray-300">Pagina 1 de 1</span>
                        <div data-page-buttons class="inline-flex items-center gap-1"></div>
                        <button type="button" data-page-action="next" class="inline-flex h-8 items-center justify-center rounded-md border border-gray-300 px-3 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">Proxima</button>
                    `;

                    const host = table.closest('.overflow-x-auto') ?? table.parentElement;
                    if (!host) return;
                    host.insertAdjacentElement('afterend', controls);

                    state = {
                        tableId: table.id,
                        table,
                        rows,
                        pageSize: clientPageSize,
                        currentPage: 1,
                        totalPages: 1,
                        controls,
                        prev: controls.querySelector('[data-page-action="prev"]'),
                        next: controls.querySelector('[data-page-action="next"]'),
                        info: controls.querySelector('[data-page-info]'),
                        pageButtons: controls.querySelector('[data-page-buttons]'),
                    };

                    state.prev?.addEventListener('click', () => {
                        if (state.currentPage <= 1) return;
                        state.currentPage -= 1;
                        renderTablePagination(state);
                    });
                    state.next?.addEventListener('click', () => {
                        if (state.currentPage >= state.totalPages) return;
                        state.currentPage += 1;
                        renderTablePagination(state);
                    });
                    state.pageButtons?.addEventListener('click', (event) => {
                        const button = event.target instanceof Element ? event.target.closest('button[data-page]') : null;
                        if (!button) return;
                        const page = Number(button.dataset.page || '1');
                        if (!Number.isFinite(page)) return;
                        state.currentPage = Math.max(1, page);
                        renderTablePagination(state);
                    });

                    tablePaginations.set(table.id, state);
                } else {
                    state.table = table;
                    state.rows = rows;
                }

                renderTablePagination(state);
            };
            const applyTablePagination = (tableId = '') => {
                if (tableId) {
                    const state = tablePaginations.get(tableId);
                    if (state) {
                        renderTablePagination(state);
                    }
                    return;
                }
                tablePaginations.forEach((state) => renderTablePagination(state));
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
                wrapper.className = 'table-filter-date-range flex flex-wrap items-center gap-2';
                wrapper.innerHTML = `
                    <span class="table-filter-date-label text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                        Periodo
                    </span>
                    <input type="date"
                            data-table-date-start
                            aria-label="Data inicial"
                            class="table-filter-date-input h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
                    <input type="date"
                            data-table-date-end
                            aria-label="Data final"
                            class="table-filter-date-input h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
                    <button type="button"
                            data-table-date-clear
                            class="table-filter-date-clear inline-flex h-10 items-center justify-center rounded-lg border border-gray-200 px-3 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">
                        Limpar datas
                    </button>
                `;

                block.appendChild(wrapper);
                dateStartInput = block.querySelector('[data-table-date-start]');
                dateEndInput = block.querySelector('[data-table-date-end]');
                dateClearButton = block.querySelector('[data-table-date-clear]');

                return { dateStartInput, dateEndInput, dateClearButton };
            };
            const clearFilterGroupValues = (group) => {
                if (!group) return;

                group.querySelectorAll('select[data-table-filter]').forEach((select) => {
                    if (select.value !== '') {
                        select.value = '';
                    }
                });
                const start = group.querySelector('[data-table-date-start]');
                const end = group.querySelector('[data-table-date-end]');
                if (start && start.value !== '') {
                    start.value = '';
                }
                if (end && end.value !== '') {
                    end.value = '';
                }
            };
            const groupHasFilterValue = (group) => {
                if (!group) return false;
                const hasSelectValue = Array.from(group.querySelectorAll('select[data-table-filter]'))
                    .some((select) => String(select.value || '').trim() !== '');
                if (hasSelectValue) return true;

                const start = group.querySelector('[data-table-date-start]');
                const end = group.querySelector('[data-table-date-end]');
                return String(start?.value || '').trim() !== '' || String(end?.value || '').trim() !== '';
            };
            const groupFilterLabel = (group, index) => {
                if (!group) return `Filtro ${index + 1}`;
                if (group.dataset.filterLabel) {
                    return group.dataset.filterLabel;
                }
                if (group.classList.contains('table-filter-date-range')) {
                    return 'Periodo';
                }

                const label = group.querySelector('label');
                if (label) {
                    const labelText = String(label.textContent || '').trim();
                    if (labelText) return labelText;
                }

                const select = group.querySelector('select[data-table-filter]');
                if (select) {
                    if (select.dataset.filterLabel) {
                        return select.dataset.filterLabel;
                    }
                    const firstOption = String(select.options?.[0]?.textContent || '').trim();
                    if (firstOption) {
                        const cleaned = firstOption
                            .replace(/:.*$/u, '')
                            .replace(/^todos?(?:\s+os?)?\s+/iu, '')
                            .trim();
                        if (cleaned) return cleaned;
                    }
                }

                return `Filtro ${index + 1}`;
            };
            const maybeEnableFilterSwitcher = (block, applyFilters) => {
                if (!block || block.dataset.filterSwitcherReady === '1') return;
                if (block.dataset.skipFilterSwitcher === '1') {
                    block.dataset.filterSwitcherReady = '1';
                    return;
                }
                if (block.querySelector('[data-users-filter-toggle]')) {
                    block.dataset.filterSwitcherReady = '1';
                    return;
                }

                const groups = [];
                const seenGroups = new Set();
                const nodes = Array.from(block.querySelectorAll('select[data-table-filter], .table-filter-date-range'));
                nodes.forEach((node) => {
                    if (node instanceof HTMLSelectElement) {
                        if (node.closest('[data-table-filter-switcher]')) return;
                        let group = node.closest('[data-filter-group]');
                        if (!group) {
                            const parent = node.parentElement;
                            if (!parent) return;
                            const wrapper = document.createElement('div');
                            wrapper.className = 'table-filter-group inline-flex items-center gap-2';
                            wrapper.setAttribute('data-filter-group', '1');

                            const prev = node.previousElementSibling;
                            const shouldMoveLabel = prev
                                && prev.tagName === 'LABEL'
                                && (!prev.getAttribute('for') || prev.getAttribute('for') === node.id);
                            if (shouldMoveLabel) {
                                parent.insertBefore(wrapper, prev);
                                wrapper.appendChild(prev);
                                wrapper.appendChild(node);
                            } else {
                                parent.insertBefore(wrapper, node);
                                wrapper.appendChild(node);
                            }
                            group = wrapper;
                        }
                        if (!group || seenGroups.has(group) || group.closest('[data-table-filter-switcher]')) return;
                        seenGroups.add(group);
                        groups.push(group);
                        return;
                    }

                    if (!(node instanceof HTMLElement)) return;
                    if (seenGroups.has(node) || node.closest('[data-table-filter-switcher]')) return;
                    seenGroups.add(node);
                    groups.push(node);
                });

                // Considera o campo de pesquisa + filtros dinâmicos.
                // Ex.: pesquisa + 3 filtros = 4 controles visuais => ativa "Filtrar por".
                if (groups.length <= 1) {
                    block.dataset.filterSwitcherReady = '1';
                    return;
                }

                const switcher = document.createElement('div');
                switcher.className = 'table-filter-switcher inline-flex items-center gap-2';
                switcher.setAttribute('data-table-filter-switcher', '1');
                switcher.innerHTML = `
                    <label class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                        Filtrar por
                    </label>
                    <select class="h-10 min-w-[10rem] rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200"></select>
                `;
                const switcherSelect = switcher.querySelector('select');
                if (!switcherSelect) {
                    block.dataset.filterSwitcherReady = '1';
                    return;
                }

                groups.forEach((group, index) => {
                    const key = `filter_${index}`;
                    group.dataset.filterGroupKey = key;
                    const option = document.createElement('option');
                    option.value = key;
                    option.textContent = groupFilterLabel(group, index);
                    switcherSelect.appendChild(option);
                });

                const searchHost = block.querySelector('.table-filter-search')
                    || block.querySelector('[data-table-search]')?.closest('.relative')
                    || block.querySelector('[data-table-search]')?.parentElement;
                if (searchHost && searchHost.parentElement === block) {
                    block.insertBefore(switcher, searchHost.nextSibling);
                } else {
                    block.prepend(switcher);
                }

                const setActiveGroup = (key, clearOthers = true) => {
                    groups.forEach((group) => {
                        const isActive = group.dataset.filterGroupKey === key;
                        if (isActive) {
                            group.style.removeProperty('display');
                            return;
                        }

                        group.style.display = 'none';
                        if (clearOthers) {
                            clearFilterGroupValues(group);
                        }
                    });
                    applyFilters();
                };

                const preferredGroup = groups.find((group) => groupHasFilterValue(group)) || groups[0];
                const preferredKey = preferredGroup?.dataset.filterGroupKey || groups[0]?.dataset.filterGroupKey || '';
                if (preferredKey) {
                    switcherSelect.value = preferredKey;
                    setActiveGroup(preferredKey, true);
                }

                switcherSelect.addEventListener('change', () => {
                    const nextKey = switcherSelect.value || '';
                    if (!nextKey) return;
                    setActiveGroup(nextKey, true);
                });

                block.dataset.filterSwitcherReady = '1';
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
                    applyTablePagination(tableId);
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

                maybeEnableFilterSwitcher(block, applyFilters);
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
                wrapper.className = 'mb-3 table-filter-toolbar flex flex-wrap items-center gap-2';
                wrapper.setAttribute('data-admin-table-filter', '');
                wrapper.setAttribute('data-table-id', tableId);
                wrapper.innerHTML = `
                    <div class="relative table-filter-search">
                        <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text"
                               data-table-search
                               placeholder="Pesquisar na tabela"
                               class="h-10 w-full rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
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
                    initTablePagination(table, scope);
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
            window.initAdminTablePagination = (scope = document) => {
                scope.querySelectorAll('table').forEach((table) => initTablePagination(table, scope));
            };
            window.applyAdminTablePagination = (tableId = '') => {
                applyTablePagination(tableId);
            };

            window.initAdminTableFilters(document);
            window.initAdminTablePagination(document);
            window.applyAdminTablePagination();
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

            const ensureResponsiveTables = (scope = document) => {
                const root = scope.querySelector(contentShellSelector) || scope;
                root.querySelectorAll('table').forEach((table) => {
                    if (!(table instanceof HTMLTableElement)) return;
                    if (table.dataset.responsiveReady === '1') return;

                    const parent = table.parentElement;
                    if (!parent) return;

                    if (!table.closest('.overflow-x-auto')) {
                        const wrapper = document.createElement('div');
                        wrapper.className = 'overflow-x-auto';
                        parent.insertBefore(wrapper, table);
                        wrapper.appendChild(table);
                    }

                    const columns = table.querySelectorAll('thead th').length;
                    if (columns >= 5 && !table.style.minWidth) {
                        table.style.minWidth = '640px';
                    }

                    table.dataset.responsiveReady = '1';
                });
            };

            const reloadOverlay = document.getElementById('pageReloadOverlay');
            const reloadOverlayText = document.getElementById('pageReloadOverlayText');
            let reloadFeedbackTimer = null;
            const showReloadFeedback = (message = 'A processar...') => {
                if (!reloadOverlay) return;
                if (reloadOverlayText) {
                    reloadOverlayText.textContent = String(message || 'A processar...');
                }
                reloadOverlay.style.display = 'flex';
                if (reloadFeedbackTimer) {
                    window.clearTimeout(reloadFeedbackTimer);
                }
                reloadFeedbackTimer = window.setTimeout(() => {
                    hideReloadFeedback();
                }, 12000);
            };
            const hideReloadFeedback = () => {
                if (!reloadOverlay) return;
                if (reloadFeedbackTimer) {
                    window.clearTimeout(reloadFeedbackTimer);
                    reloadFeedbackTimer = null;
                }
                reloadOverlay.style.display = 'none';
            };
            window.showReloadFeedback = showReloadFeedback;
            window.hideReloadFeedback = hideReloadFeedback;
            window.addEventListener('beforeunload', () => showReloadFeedback('A processar...'));
            window.addEventListener('pageshow', () => hideReloadFeedback());

            const replacePageFromHtml = (html, url, pushHistory = true) => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const nextContent = doc.querySelector(contentShellSelector);
                const currentContent = document.querySelector(contentShellSelector);
                if (!nextContent || !currentContent) {
                    showReloadFeedback('A processar...');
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
                ensureResponsiveTables(document);
                window.initAdminTableFilters?.(document);
                window.applyAdminTableFilters?.();
                window.initAdminTablePagination?.(document);
                window.applyAdminTablePagination?.();
                hideReloadFeedback();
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
                    showReloadFeedback('A processar...');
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
                showReloadFeedback('A processar...');
                ajaxNavigate(href).catch(() => {
                    showReloadFeedback('A processar...');
                    window.location.href = href;
                });
            });

            const showAjaxFeedback = (message, type = 'success') => {
                const safeMessage = String(message || '').trim();
                if (!safeMessage) return;
                const escapeHtml = (value) => String(value)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');

                const existing = document.getElementById('ajax-feedback-toast');
                if (existing) existing.remove();

                const isError = type === 'error';
                const toast = document.createElement('div');
                toast.id = 'ajax-feedback-toast';
                toast.setAttribute('role', 'status');
                toast.setAttribute('aria-live', 'polite');
                toast.style.cssText = [
                    'position:fixed',
                    'top:80px',
                    'right:20px',
                    'z-index:99999',
                    'min-width:280px',
                    'max-width:420px',
                    'border-radius:12px',
                    'border:1px solid ' + (isError ? '#fecaca' : '#bbf7d0'),
                    'background:' + (isError ? '#fef2f2' : '#f0fdf4'),
                    'box-shadow:0 12px 28px rgba(15,23,42,.18)',
                    'padding:12px 14px',
                    'opacity:0',
                    'transform:translateY(-8px)',
                    'transition:opacity .25s ease, transform .25s ease',
                ].join(';');
                toast.innerHTML = `
                    <div style="display:flex;gap:10px;align-items:flex-start;">
                        <span style="display:inline-flex;width:28px;height:28px;border-radius:9999px;align-items:center;justify-content:center;background:${isError ? '#fee2e2' : '#dcfce7'};color:${isError ? '#b91c1c' : '#166534'};font-size:14px;">
                            <i class="bi ${isError ? 'bi-x-lg' : 'bi-check-lg'}"></i>
                        </span>
                        <div style="min-width:0;">
                            <p style="margin:0;font-size:13px;font-weight:700;color:${isError ? '#991b1b' : '#166534'};">
                                ${isError ? 'Falha na operacao' : 'Operacao concluida'}
                            </p>
                            <p style="margin:2px 0 0 0;font-size:13px;color:${isError ? '#7f1d1d' : '#166534'};word-break:break-word;">
                                ${escapeHtml(safeMessage)}
                            </p>
                        </div>
                    </div>
                `;
                document.body.appendChild(toast);
                requestAnimationFrame(() => {
                    toast.style.opacity = '1';
                    toast.style.transform = 'translateY(0)';
                });

                setTimeout(() => {
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateY(-8px)';
                    setTimeout(() => toast.remove(), 260);
                }, 3200);
            };

            const extractAjaxMessage = (payload, fallback = '') => {
                if (!payload || typeof payload !== 'object') return fallback;
                const message = [payload.message, payload.status, payload.error]
                    .find((value) => typeof value === 'string' && value.trim() !== '');
                if (message) return message.trim();

                if (payload.errors && typeof payload.errors === 'object') {
                    const firstError = Object.values(payload.errors)
                        .flat()
                        .find((value) => typeof value === 'string' && value.trim() !== '');
                    if (firstError) return String(firstError).trim();
                }

                return fallback;
            };

            const extractHtmlStatusMessage = (html, fallback = '') => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(String(html || ''), 'text/html');
                const flashMessage = doc.querySelector('#statusToast p:last-child')?.textContent?.trim();
                if (flashMessage) return flashMessage;

                const validationMessage = doc.querySelector('.invalid-feedback, .text-red-500, .text-red-600')?.textContent?.trim();
                if (validationMessage) return validationMessage;

                return fallback;
            };

            const setAjaxSubmittingState = (form, submitting) => {
                const submitControls = Array.from(form.querySelectorAll('button[type="submit"], input[type="submit"]'));
                submitControls.forEach((control) => {
                    const element = control;
                    if (submitting) {
                        if (element.dataset.ajaxSubmitting === '1') return;
                        element.dataset.ajaxSubmitting = '1';
                        element.dataset.ajaxOriginalText = element.tagName === 'INPUT'
                            ? (element.value || '')
                            : (element.innerHTML || '');
                        element.disabled = true;
                        if (element.tagName === 'INPUT') {
                            element.value = 'Processando...';
                        } else {
                            element.innerHTML = '<span class="inline-flex items-center gap-2"><i class="bi bi-hourglass-split"></i><span>Processando...</span></span>';
                        }
                        return;
                    }

                    if (element.dataset.ajaxSubmitting !== '1') return;
                    element.disabled = false;
                    if (element.tagName === 'INPUT') {
                        element.value = element.dataset.ajaxOriginalText || element.value;
                    } else {
                        element.innerHTML = element.dataset.ajaxOriginalText || element.innerHTML;
                    }
                    delete element.dataset.ajaxSubmitting;
                    delete element.dataset.ajaxOriginalText;
                });
            };

            document.addEventListener('submit', (event) => {
                const form = event.target;
                if (!(form instanceof HTMLFormElement)) return;
                if (!form.classList.contains('js-ajax-crud-form')) return;

                event.preventDefault();
                const action = form.getAttribute('action') || window.location.href;
                const method = (form.getAttribute('method') || 'POST').toUpperCase();
                const formData = new FormData(form);
                setAjaxSubmittingState(form, true);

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
                            const payload = await response.json().catch(() => ({}));
                            const message = extractAjaxMessage(payload, response.ok
                                ? 'Operacao concluida com sucesso.'
                                : 'Nao foi possivel concluir a operacao.');
                            if (!response.ok) {
                                showAjaxFeedback(message, 'error');
                                return;
                            }
                            await ajaxNavigate(window.location.href, false);
                            showAjaxFeedback(message, 'success');
                            return;
                        }

                        const html = await response.text();
                        replacePageFromHtml(html, window.location.href, false);
                        const message = extractHtmlStatusMessage(html, response.ok
                            ? 'Operacao concluida com sucesso.'
                            : 'Nao foi possivel concluir a operacao.');
                        showAjaxFeedback(message, response.ok ? 'success' : 'error');
                    })
                    .catch(() => {
                        showReloadFeedback('A processar...');
                        showAjaxFeedback('Erro de rede. Tentando concluir a operacao.', 'error');
                        form.submit();
                    })
                    .finally(() => {
                        setAjaxSubmittingState(form, false);
                    });
            });

            window.addEventListener('popstate', () => {
                ajaxNavigate(window.location.href, false).catch(() => {
                    showReloadFeedback('A processar...');
                    window.location.reload();
                });
            });

            markAjaxCrudForms(document);
            ensureResponsiveTables(document);
            window.initAdminTableFilters?.(document);
            window.applyAdminTableFilters?.();
            window.initAdminTablePagination?.(document);
            window.applyAdminTablePagination?.();
        })();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html>


<?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\layouts\admin.blade.php ENDPATH**/ ?>