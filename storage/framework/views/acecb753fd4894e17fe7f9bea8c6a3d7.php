

<?php $__env->startSection('title', 'IdeFarm | Painel Administrativo'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $painelCompacto = !empty($adminSettings['painel_compacto']);
    $farmaciasAprovadas = max(0, (int) ($stats['pharmacies_total'] ?? 0) - (int) ($stats['pharmacies_pending'] ?? 0) - (int) ($stats['pharmacies_blocked'] ?? 0));
    $resumoReservas = $reservationStats ?? [];
    $totalVendasConfirmadas = (float) ($resumoReservas['total_vendas'] ?? 0);
    $reservasPagas = (int) ($resumoReservas['confirmadas'] ?? 0) + (int) ($resumoReservas['levantadas'] ?? 0);
    $ticketMedio = $reservasPagas > 0 ? ($totalVendasConfirmadas / $reservasPagas) : 0;
?>

<div class="grid grid-cols-12 gap-4 md:gap-6">
    <?php echo $__env->make('admin.ds', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> 
</div>

<section class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-2">
    <article class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-gray-800 dark:text-white">Reservas ao longo do tempo</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">Evolução temporal das reservas feitas pelos pacientes.</p>
            </div>
            <form id="admin-reservas-period-form" data-period-form="reservas" method="GET" action="<?php echo e(route('admin.dashboard')); ?>" class="flex flex-wrap items-center gap-2">
                <input type="hidden" name="vendas_periodo" value="<?php echo e($vendasPeriodo ?? 'month'); ?>">
                <select name="reservas_periodo"
                        class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
                    <option value="week" <?php if(($reservasPeriodo ?? 'month') === 'week'): echo 'selected'; endif; ?>>Semanas</option>
                    <option value="month" <?php if(($reservasPeriodo ?? 'month') === 'month'): echo 'selected'; endif; ?>>Meses</option>
                    <option value="year" <?php if(($reservasPeriodo ?? 'month') === 'year'): echo 'selected'; endif; ?>>Anos</option>
                </select>
                <button type="submit"
                        class="inline-flex items-center justify-center rounded-md border border-brand-500 px-3 py-2 text-xs font-semibold text-brand-500 hover:bg-brand-500 hover:text-white">
                    Aplicar
                </button>
                <a href="<?php echo e(route('admin.dashboard.export_reservations', ['period' => ($reservasPeriodo ?? 'month'), 'format' => 'csv'])); ?>"
                   data-export-link="reservas"
                   data-export-format="csv"
                   class="inline-flex items-center justify-center rounded-md border border-gray-200 px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">
                    CSV
                </a>
                <a href="<?php echo e(route('admin.dashboard.export_reservations', ['period' => ($reservasPeriodo ?? 'month'), 'format' => 'excel'])); ?>"
                   data-export-link="reservas"
                   data-export-format="excel"
                   class="inline-flex items-center justify-center rounded-md border border-gray-200 px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">
                    Excel
                </a>
            </form>
        </div>
        <div class="mt-4">
            <canvas id="adminReservationsTimelineChart" height="120"></canvas>
        </div>
    </article>

    <article class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-gray-800 dark:text-white">Vendas ao longo do tempo</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">Total vendido por período (MZN).</p>
            </div>
            <form id="admin-vendas-period-form" data-period-form="vendas" method="GET" action="<?php echo e(route('admin.dashboard')); ?>" class="flex flex-wrap items-center gap-2">
                <input type="hidden" name="reservas_periodo" value="<?php echo e($reservasPeriodo ?? 'month'); ?>">
                <select name="vendas_periodo"
                        class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
                    <option value="week" <?php if(($vendasPeriodo ?? 'month') === 'week'): echo 'selected'; endif; ?>>Semanas</option>
                    <option value="month" <?php if(($vendasPeriodo ?? 'month') === 'month'): echo 'selected'; endif; ?>>Meses</option>
                    <option value="year" <?php if(($vendasPeriodo ?? 'month') === 'year'): echo 'selected'; endif; ?>>Anos</option>
                </select>
                <button type="submit"
                        class="inline-flex items-center justify-center rounded-md border border-brand-500 px-3 py-2 text-xs font-semibold text-brand-500 hover:bg-brand-500 hover:text-white">
                    Aplicar
                </button>
                <a href="<?php echo e(route('admin.dashboard.export_sales', ['period' => ($vendasPeriodo ?? 'month'), 'format' => 'csv'])); ?>"
                   data-export-link="vendas"
                   data-export-format="csv"
                   class="inline-flex items-center justify-center rounded-md border border-gray-200 px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">
                    CSV
                </a>
                <a href="<?php echo e(route('admin.dashboard.export_sales', ['period' => ($vendasPeriodo ?? 'month'), 'format' => 'excel'])); ?>"
                   data-export-link="vendas"
                   data-export-format="excel"
                   class="inline-flex items-center justify-center rounded-md border border-gray-200 px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">
                    Excel
                </a>
            </form>
        </div>
        <div class="mt-4">
            <canvas id="adminSalesTimelineChart" height="120"></canvas>
        </div>
    </article>
</section>

<script id="admin-stats-chart-data" type="application/json">
<?php echo json_encode([
    'labels' => [
     
        'Farmácias',
        'Pendentes',
        'Bloqueadas'
    ],
    'values' => [
        
        (int) ($stats['pharmacies_total'] ?? 0),
        (int) ($stats['pharmacies_pending'] ?? 0),
        (int) ($stats['pharmacies_blocked'] ?? 0),
    ],
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>

</script>
<script id="admin-reservations-series-data" type="application/json">
<?php echo json_encode($reservasSeries ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>

</script>
<script id="admin-sales-series-data" type="application/json">
<?php echo json_encode($vendasSeries ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>

</script>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('head'); ?>
<style>
    .filtro-perfil-usuarios {
        min-width: 180px;
        height: 40px;
        padding: 0 36px 0 12px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        background-color: #ffffff;
        color: #0f172a;
        font-size: 0.875rem;
        font-weight: 600;
        line-height: 1;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.06);
        transition: border-color .2s ease, box-shadow .2s ease, background-color .2s ease;
        appearance: none;
        background-image:
            linear-gradient(45deg, transparent 50%, #1d4e89 50%),
            linear-gradient(135deg, #1d4e89 50%, transparent 50%);
        background-position:
            calc(100% - 18px) calc(50% - 3px),
            calc(100% - 12px) calc(50% - 3px);
        background-size: 6px 6px, 6px 6px;
        background-repeat: no-repeat;
    }

    .filtro-perfil-usuarios:hover {
        border-color: #94a3b8;
    }

    .filtro-perfil-usuarios:focus {
        outline: none;
        border-color: #1d4e89;
        box-shadow: 0 0 0 3px rgba(29, 78, 137, 0.2);
    }

    .filtro-perfil-usuarios:disabled {
        background-color: #f8fafc;
        color: #94a3b8;
        cursor: not-allowed;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script data-ajax-exec>
    (() => {
    const aTabs = Array.from(document.querySelectorAll('.admin-tab'));
    const aPanes = Array.from(document.querySelectorAll('.admin-pane'));
    const abaDaUrl = new URLSearchParams(window.location.search).get('aba');
    const defaultAdminPaneId = aPanes.some((pane) => pane.id === abaDaUrl) ? abaDaUrl : 'admin-overview';

    const activateAdminPane = (paneId) => {
        aPanes.forEach((pane) => {
            if (pane.id === paneId) {
                pane.classList.remove('hidden');
            } else {
                pane.classList.add('hidden');
            }
        });

        aTabs.forEach((tab) => {
            if (tab.dataset.target === paneId) {
                tab.className = 'admin-tab px-4 py-2.5 rounded-xl bg-brand-500 text-white';
            } else {
                tab.className = 'admin-tab px-4 py-2.5 rounded-xl border border-gray-200 dark:border-gray-800 text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800/60';
            }
        });
    };

    if (aTabs.length > 0 && aPanes.length > 0) {
        activateAdminPane(defaultAdminPaneId);
        aTabs.forEach((tab) => {
            tab.addEventListener('click', (event) => {
                event.preventDefault();
                const paneId = String(tab.dataset.target || '').trim();
                if (paneId !== '') {
                    activateAdminPane(paneId);
                }
            });
        });
    }

    const graficoIndicadores = document.getElementById('adminStatsChart');
    if (graficoIndicadores && typeof window.Chart === 'function') {
        const scriptDadosIndicadores = document.getElementById('admin-stats-chart-data');
        const dadosIndicadores = JSON.parse(
            (scriptDadosIndicadores && scriptDadosIndicadores.textContent)
                ? scriptDadosIndicadores.textContent
                : '{"labels":[],"values":[]}'
        );

        new Chart(graficoIndicadores, {
            type: 'bar',
            data: {
                labels: dadosIndicadores.labels || [],
                datasets: [{
                    label: 'Quantidade',
                    data: dadosIndicadores.values || [],
                    backgroundColor: ['#1D4E89', '#0B2E5B', '#D9A441', '#8DB4D7', '#5F90C2', '#C07F2A'],
                    borderRadius: 6,
                    maxBarThickness: 40,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }

    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = (csrfMeta && csrfMeta.getAttribute('content')) ? csrfMeta.getAttribute('content') : '';
    const adminPanelNotificationsList = document.getElementById('admin-notifications-list');
    const adminPanelEmptyState = document.getElementById('admin-notifications-empty');
    const adminPanelPendingCount = document.getElementById('admin-pending-notifications-count');
    const adminPanelBadge = document.getElementById('admin-panel-notifications-badge');
    const adminPanelMarkAllForm = document.getElementById('admin-panel-mark-all-form');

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

    const getUnreadFormsCount = () => document.querySelectorAll('.js-admin-panel-mark-read-form').length;

    const updateAdminPanelCounters = () => {
        const unreadCount = getUnreadFormsCount();
        if (adminPanelPendingCount) {
            adminPanelPendingCount.textContent = String(unreadCount);
        }

        if (adminPanelBadge) {
            if (unreadCount > 0) {
                adminPanelBadge.textContent = unreadCount > 99 ? '99+' : String(unreadCount);
                adminPanelBadge.classList.remove('hidden');
            } else {
                adminPanelBadge.classList.add('hidden');
            }
        }

        document.querySelectorAll('.js-unread-badge').forEach((badge) => {
            if (unreadCount > 0) {
                badge.textContent = unreadCount > 99 ? '99+' : String(unreadCount);
                badge.classList.remove('hidden');
            } else {
                badge.textContent = '0';
                badge.classList.add('hidden');
            }
        });
    };

    const ensureAdminPanelEmptyState = () => {
        const hasItems = adminPanelNotificationsList
            ? adminPanelNotificationsList.querySelector('[data-admin-notification-item]')
            : null;
        if (!hasItems) {
            if (adminPanelEmptyState) {
                adminPanelEmptyState.classList.remove('hidden');
                return;
            }

            if (adminPanelNotificationsList && !document.getElementById('admin-notifications-empty')) {
                const p = document.createElement('p');
                p.id = 'admin-notifications-empty';
                p.className = 'text-gray-600 dark:text-gray-300';
                p.textContent = 'Sem notificações registradas.';
                if (adminPanelNotificationsList.parentElement) {
                    adminPanelNotificationsList.parentElement.appendChild(p);
                }
            }
        }
    };

    document.querySelectorAll('.js-admin-panel-mark-read-form').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const btn = form.querySelector('button[type="submit"]');
            if (btn) btn.disabled = true;

            try {
                await postJson(form.action);
                const item = form.closest('[data-admin-notification-item]');
                if (item) {
                    item.remove();
                }
                updateAdminPanelCounters();
                ensureAdminPanelEmptyState();
            } catch (error) {
                console.error(error);
                if (btn) btn.disabled = false;
            }
        });
    });

    if (adminPanelMarkAllForm) {
        adminPanelMarkAllForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            const btn = adminPanelMarkAllForm.querySelector('button[type="submit"]');
            if (btn) btn.disabled = true;

            try {
                await postJson(adminPanelMarkAllForm.action);
                if (adminPanelNotificationsList) {
                    adminPanelNotificationsList.querySelectorAll('[data-admin-notification-item]').forEach((item) => item.remove());
                }
                updateAdminPanelCounters();
                ensureAdminPanelEmptyState();
            } catch (error) {
                console.error(error);
                if (btn) btn.disabled = false;
            }
        });
    }

    const aplicarFiltroPerfil = (seletor) => {
        const tabelaId = String(seletor.dataset.tabela || '').trim();
        const valorSelecionado = String(seletor.value || '').trim().toLowerCase();
        if (tabelaId === '') return;

        const tabela = document.getElementById(tabelaId);
        if (!tabela) return;

        tabela.querySelectorAll('tbody .linha-usuario').forEach((linha) => {
            const perfilLinha = String(linha.dataset.perfil || '').trim().toLowerCase();
            const mostrar = (valorSelecionado === '') || (perfilLinha === valorSelecionado);
            linha.classList.toggle('hidden', !mostrar);
        });
    };

    const inicializarFiltrosPerfil = (raiz = document) => {
        raiz.querySelectorAll('.filtro-perfil-usuarios').forEach((seletor) => {
            if (seletor.dataset.filtroInicializado === '1') {
                return;
            }
            seletor.addEventListener('change', () => aplicarFiltroPerfil(seletor));
            seletor.dataset.filtroInicializado = '1';
            aplicarFiltroPerfil(seletor);
        });
    };

    inicializarFiltrosPerfil();

    document.addEventListener('click', async (event) => {
        const linkPaginacao = event.target.closest('.js-admin-paginator-link');
        if (!linkPaginacao) return;

        const secaoPainel = linkPaginacao.closest('.admin-pane');
        if (!secaoPainel || !secaoPainel.id) return;

        event.preventDefault();
        const destino = linkPaginacao.getAttribute('href');
        if (!destino) return;

        try {
            secaoPainel.classList.add('opacity-60', 'pointer-events-none');
            const resposta = await fetch(destino, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html',
                },
                credentials: 'same-origin',
            });

            if (!resposta.ok) {
                throw new Error('Falha ao carregar página.');
            }

            const html = await resposta.text();
            const parser = new DOMParser();
            const documento = parser.parseFromString(html, 'text/html');
            const secaoNova = documento.getElementById(secaoPainel.id);
            if (!secaoNova) {
                throw new Error('Secao paginada nao encontrada.');
            }

            secaoPainel.innerHTML = secaoNova.innerHTML;
            inicializarFiltrosPerfil(secaoPainel);
            activateAdminPane(secaoPainel.id);
            window.history.replaceState({}, '', destino);
        } catch (erro) {
            console.error(erro);
            window.location.href = destino;
        } finally {
            secaoPainel.classList.remove('opacity-60', 'pointer-events-none');
        }
    });

    updateAdminPanelCounters();

    const initTimelinePeriodFilters = () => {
        const reservationsForm = document.getElementById('admin-reservas-period-form');
        const salesForm = document.getElementById('admin-vendas-period-form');
        if (!reservationsForm || !salesForm) return;

        const validPeriods = new Set(['week', 'month', 'year']);
        const dashboardUrl = <?php echo json_encode(route('admin.dashboard'), 15, 512) ?>;
        const timelineSeriesUrl = <?php echo json_encode(route('admin.dashboard.timeline_series'), 15, 512) ?>;
        const reservationsExportUrl = <?php echo json_encode(route('admin.dashboard.export_reservations'), 15, 512) ?>;
        const salesExportUrl = <?php echo json_encode(route('admin.dashboard.export_sales'), 15, 512) ?>;
        let periodFiltersRequest = null;
        let periodFiltersRequestId = 0;
        const normalizePeriod = (value) => {
            const normalized = String(value || '').toLowerCase().trim();
            return validPeriods.has(normalized) ? normalized : 'month';
        };

        const readPeriods = () => {
            const reservasSelect = reservationsForm.querySelector('[name="reservas_periodo"]');
            const vendasSelect = salesForm.querySelector('[name="vendas_periodo"]');
            return {
                reservas: normalizePeriod(reservasSelect ? reservasSelect.value : 'month'),
                vendas: normalizePeriod(vendasSelect ? vendasSelect.value : 'month'),
            };
        };

        const writePeriods = ({ reservas, vendas }) => {
            const reservasSelect = reservationsForm.querySelector('[name="reservas_periodo"]');
            const vendasSelect = salesForm.querySelector('[name="vendas_periodo"]');
            const hiddenVendas = reservationsForm.querySelector('input[name="vendas_periodo"]');
            const hiddenReservas = salesForm.querySelector('input[name="reservas_periodo"]');
            if (reservasSelect) reservasSelect.value = normalizePeriod(reservas);
            if (vendasSelect) vendasSelect.value = normalizePeriod(vendas);
            if (hiddenVendas) hiddenVendas.value = normalizePeriod(vendas);
            if (hiddenReservas) hiddenReservas.value = normalizePeriod(reservas);
        };

        const syncUrl = ({ reservas, vendas }) => {
            const target = new URL(dashboardUrl, window.location.origin);
            const current = new URLSearchParams(window.location.search);
            const aba = current.get('aba');
            if (aba) {
                target.searchParams.set('aba', aba);
            }
            target.searchParams.set('reservas_periodo', normalizePeriod(reservas));
            target.searchParams.set('vendas_periodo', normalizePeriod(vendas));
            window.history.replaceState({}, '', target.toString());
        };

        const updateExportLinks = ({ reservas, vendas }) => {
            document.querySelectorAll('[data-export-link="reservas"]').forEach((link) => {
                const format = String(link.dataset.exportFormat || 'csv').trim().toLowerCase();
                const url = new URL(reservationsExportUrl, window.location.origin);
                url.searchParams.set('period', normalizePeriod(reservas));
                url.searchParams.set('format', format === 'excel' ? 'excel' : 'csv');
                link.setAttribute('href', url.toString());
            });

            document.querySelectorAll('[data-export-link="vendas"]').forEach((link) => {
                const format = String(link.dataset.exportFormat || 'csv').trim().toLowerCase();
                const url = new URL(salesExportUrl, window.location.origin);
                url.searchParams.set('period', normalizePeriod(vendas));
                url.searchParams.set('format', format === 'excel' ? 'excel' : 'csv');
                link.setAttribute('href', url.toString());
            });
        };

        const setLoadingState = (isLoading) => {
            [reservationsForm, salesForm].forEach((form) => {
                const submitButton = form.querySelector('button[type="submit"]');
                const select = form.querySelector('select[name="reservas_periodo"], select[name="vendas_periodo"]');
                if (submitButton) submitButton.disabled = isLoading;
                if (select) select.disabled = isLoading;
            });
        };

        const fetchAndRenderPeriods = async ({ reservas, vendas }) => {
            if (periodFiltersRequest) {
                periodFiltersRequest.abort();
            }

            periodFiltersRequest = new AbortController();
            periodFiltersRequestId += 1;
            const requestId = periodFiltersRequestId;
            setLoadingState(true);

            try {
                const url = new URL(timelineSeriesUrl, window.location.origin);
                url.searchParams.set('reservas_periodo', normalizePeriod(reservas));
                url.searchParams.set('vendas_periodo', normalizePeriod(vendas));

                const response = await fetch(url.toString(), {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    credentials: 'same-origin',
                    signal: periodFiltersRequest.signal,
                });

                if (!response.ok) {
                    throw new Error('Falha ao atualizar séries temporais.');
                }

                const payload = await response.json();
                const nextPeriods = {
                    reservas: normalizePeriod(payload.reservas_periodo),
                    vendas: normalizePeriod(payload.vendas_periodo),
                };

                writePeriods(nextPeriods);
                updateTemporalChart('adminReservationsTimelineChart', Array.isArray(payload.reservas_series) ? payload.reservas_series : []);
                updateTemporalChart('adminSalesTimelineChart', Array.isArray(payload.vendas_series) ? payload.vendas_series : []);
                updateExportLinks(nextPeriods);
                syncUrl(nextPeriods);
            } catch (error) {
                if (error.name !== 'AbortError') {
                    console.error(error);
                }
            } finally {
                if (requestId === periodFiltersRequestId) {
                    setLoadingState(false);
                    periodFiltersRequest = null;
                }
            }
        };

        [reservationsForm, salesForm].forEach((form) => {
            if (form.dataset.periodFilterBound === '1') return;
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                fetchAndRenderPeriods(readPeriods());
            });

            const select = form.querySelector('select[name="reservas_periodo"], select[name="vendas_periodo"]');
            if (select) {
                select.addEventListener('change', () => {
                    form.requestSubmit();
                });
            }

            form.dataset.periodFilterBound = '1';
        });

        writePeriods(readPeriods());
        updateExportLinks(readPeriods());
    };

    const temporalCharts = {};

    const renderTemporalChart = (canvasId, scriptId, datasetLabel, color) => {
        const canvas = document.getElementById(canvasId);
        const source = document.getElementById(scriptId);
        if (!canvas || !source || typeof window.Chart !== 'function') return;

        const series = JSON.parse(source.textContent || '[]');
        temporalCharts[canvasId] = new Chart(canvas, {
            type: 'line',
            data: {
                labels: series.map((item) => item.label),
                datasets: [{
                    label: datasetLabel,
                    data: series.map((item) => item.value),
                    borderColor: color,
                    backgroundColor: `${color}33`,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 2.5,
                    pointHoverRadius: 4,
                }],
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                },
                scales: {
                    y: { beginAtZero: true },
                },
            },
        });
    };

    const updateTemporalChart = (canvasId, series) => {
        const chart = temporalCharts[canvasId];
        if (!chart) return;

        const normalizedSeries = Array.isArray(series) ? series : [];
        chart.data.labels = normalizedSeries.map((item) => item.label);
        chart.data.datasets[0].data = normalizedSeries.map((item) => item.value);
        chart.update();
    };

    initTimelinePeriodFilters();
    renderTemporalChart('adminReservationsTimelineChart', 'admin-reservations-series-data', 'Reservas', '#1D4E89');
    renderTemporalChart('adminSalesTimelineChart', 'admin-sales-series-data', 'Vendas (MZN)', '#D9A441');
    })();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\admin\dashboard.blade.php ENDPATH**/ ?>