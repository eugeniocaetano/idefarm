

<?php $__env->startSection('title', 'IdeFarm | Farmácia'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $backUrl = url()->previous();
    $currentUrl = url()->current();
    $backUrl = $backUrl !== $currentUrl ? $backUrl : route('admin.farmacias');

    $estado = strtolower((string) ($pharmacy->estado ?? ''));
    $statusClasses = 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-200';
    if ($estado === 'aprovada') {
        $statusClasses = 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300';
    } elseif ($estado === 'bloqueada') {
        $statusClasses = 'bg-red-100 text-red-700 dark:bg-red-500/15 dark:text-red-300';
    } elseif ($estado === 'pendente') {
        $statusClasses = 'bg-amber-100 text-amber-800 dark:bg-amber-500/15 dark:text-amber-300';
    }

    $cadastroRaw = $pharmacy->criado_em ?? $pharmacy->created_at;
    $cadastroFormatado = 'N/A';
    if ($cadastroRaw instanceof \Carbon\CarbonInterface) {
        $cadastroFormatado = $cadastroRaw->format('d/m/Y H:i');
    } elseif (is_string($cadastroRaw) && trim($cadastroRaw) !== '') {
        try {
            $cadastroFormatado = \Illuminate\Support\Carbon::parse($cadastroRaw)->format('d/m/Y H:i');
        } catch (\Throwable $e) {
            $cadastroFormatado = 'N/A';
        }
    }
?>

<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Administração</p>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white"><?php echo e($pharmacy->nome); ?></h1>
                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold <?php echo e($statusClasses); ?>">
                    <?php echo e(ucfirst($estado ?: 'N/A')); ?>

                </span>
            </div>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                <?php echo e($pharmacy->cidade ?: 'Cidade N/A'); ?><?php if($pharmacy->provincia): ?> · <?php echo e($pharmacy->provincia); ?><?php endif; ?>
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="<?php echo e($backUrl); ?>"
               class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                Voltar
            </a>
            <a href="<?php echo e(route('admin.farmacias')); ?>"
               class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-semibold text-white shadow-theme-xs hover:bg-brand-600">
                Ver lista
            </a>
        </div>
    </div>

    <section class="grid gap-4 md:grid-cols-3">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Reservas confirmadas</p>
            <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white"><?php echo e((int) ($salesSummary->total_reservas ?? 0)); ?></h3>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Itens vendidos</p>
            <h3 class="mt-2 text-2xl font-bold text-emerald-600"><?php echo e((int) ($salesSummary->total_itens ?? 0)); ?></h3>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Total vendido</p>
            <h3 class="mt-2 text-2xl font-bold text-brand-500">MZN <?php echo e(number_format((float) ($salesSummary->total_vendas ?? 0), 2, ',', '.')); ?></h3>
        </div>
    </section>

    <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <h2 class="text-lg font-bold text-gray-800 dark:text-white">Informações gerais</h2>
        <div class="mt-4 grid gap-4 text-sm md:grid-cols-2">
            <div class="space-y-2 text-gray-700 dark:text-gray-300">
                <p><strong>Gestor:</strong> <?php echo e($pharmacy->user?->name ?: 'N/A'); ?></p>
                <p><strong>Email:</strong> <?php echo e($pharmacy->email ?: ($pharmacy->user?->email ?: 'N/A')); ?></p>
                <p><strong>Telefone:</strong> <?php echo e($pharmacy->phone ?: ($pharmacy->user?->phone ?: 'N/A')); ?></p>
                <p><strong>Licença:</strong> <?php echo e($pharmacy->numero_licenca ?: $pharmacy->cnpj ?: 'N/A'); ?></p>
                <p><strong>NUIT:</strong> <?php echo e($pharmacy->nuit ?: 'N/A'); ?></p>
                <p><strong>Endereço:</strong> <?php echo e($pharmacy->endereco ?: $pharmacy->address ?: 'N/A'); ?></p>
            </div>
            <div class="space-y-2 text-gray-700 dark:text-gray-300">
                <p><strong>Horário:</strong> <?php echo e($pharmacy->horario_funcionamento ?: 'N/A'); ?></p>
                <p><strong>Localização:</strong> <?php echo e($pharmacy->cidade ?: 'N/A'); ?><?php echo e($pharmacy->provincia ? ' / '.$pharmacy->provincia : ''); ?></p>
                <p><strong>Latitude:</strong> <?php echo e($pharmacy->latitude ?? 'N/A'); ?></p>
                <p><strong>Longitude:</strong> <?php echo e($pharmacy->longitude ?? 'N/A'); ?></p>
                <p><strong>Criado em:</strong> <?php echo e($cadastroFormatado); ?></p>
            </div>
        </div>
    </section>

    <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <h2 class="text-lg font-bold text-gray-800 dark:text-white">Documentos de autenticação</h2>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Visualize os documentos submetidos pela farmácia sem precisar baixar.</p>

        <?php if(collect($documentos ?? [])->where('has_file', true)->isEmpty()): ?>
            <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">Nenhum documento submetido.</p>
        <?php else: ?>
            <div class="mt-4 space-y-4">
                <?php $__currentLoopData = ($documentos ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $documento): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(!empty($documento['has_file'])): ?>
                        <article class="rounded-xl border border-gray-200 p-4 dark:border-gray-800">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <p class="font-semibold text-gray-800 dark:text-white"><?php echo e($documento['label']); ?></p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400"><?php echo e($documento['name'] ?: 'Sem nome'); ?></p>
                                </div>
                                <a href="<?php echo e(route('admin.pharmacies.documents.view', ['pharmacy' => $pharmacy->id, 'document' => $documento['key']])); ?>"
                                   target="_blank"
                                   class="inline-flex items-center justify-center rounded-md border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">
                                    Abrir em nova aba
                                </a>
                            </div>
                            <div class="mt-3 rounded-lg border border-gray-200 overflow-hidden dark:border-gray-700">
                                <iframe
                                    src="<?php echo e(route('admin.pharmacies.documents.view', ['pharmacy' => $pharmacy->id, 'document' => $documento['key']])); ?>"
                                    class="w-full"
                                    style="height: 460px;"
                                    loading="lazy"
                                    title="<?php echo e($documento['label']); ?>"></iframe>
                            </div>
                        </article>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <h2 class="text-lg font-bold text-gray-800 dark:text-white">Localização da farmácia</h2>
        <div id="admin-pharmacy-map"
             class="mt-4 w-full rounded-xl border border-gray-200 dark:border-gray-800"
             style="height: 340px;"
             data-lat="<?php echo e($pharmacy->latitude); ?>"
             data-lng="<?php echo e($pharmacy->longitude); ?>"
             data-name="<?php echo e(e((string) ($pharmacy->nome ?? 'Farmácia'))); ?>"
             data-address="<?php echo e(e((string) ($pharmacy->endereco ?: $pharmacy->address ?: ''))); ?>"></div>
        <p id="admin-pharmacy-map-status" class="mt-2 text-xs text-gray-500 dark:text-gray-400"></p>
    </section>

    <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <div class="space-y-3">
            <h2 class="text-lg font-bold text-gray-800 dark:text-white">Catálogo de fármacos</h2>
            <div class="flex flex-wrap items-center gap-2" data-admin-table-filter data-table-id="admin-pharmacy-catalog-table">
                <div class="relative">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text"
                           data-table-search
                           placeholder="Pesquisar fármaco ou categoria"
                           class="h-10 w-64 rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                </div>
                <select data-table-filter data-filter-key="visible"
                        class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                    <option value="">Visibilidade: todas</option>
                    <option value="sim">Visíveis</option>
                    <option value="nao">Ocultas</option>
                </select>
            </div>
        </div>
        <?php if($medicines->isEmpty()): ?>
            <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">Sem fármacos cadastrados.</p>
        <?php else: ?>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm" id="admin-pharmacy-catalog-table">
                    <thead class="bg-gray-50 text-left text-gray-600 dark:bg-gray-800/60 dark:text-gray-300">
                        <tr>
                            <th class="px-3 py-3">Fármaco</th>
                            <th class="px-3 py-3">Categoria</th>
                            <th class="px-3 py-3">Preço</th>
                            <th class="px-3 py-3">Estoque</th>
                            <th class="px-3 py-3">Visível</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        <?php $__currentLoopData = $medicines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $medicine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/60" data-visible="<?php echo e((bool) $medicine->pivot->ativo ? 'sim' : 'nao'); ?>">
                                <td class="px-3 py-3 text-gray-700 dark:text-gray-200"><?php echo e($medicine->nome ?: $medicine->name); ?></td>
                                <td class="px-3 py-3 text-gray-600 dark:text-gray-300"><?php echo e($medicine->categoria?->nome ?: 'N/A'); ?></td>
                                <td class="px-3 py-3 text-gray-600 dark:text-gray-300">MZN <?php echo e(number_format((float) $medicine->pivot->preco, 2, ',', '.')); ?></td>
                                <td class="px-3 py-3 text-gray-600 dark:text-gray-300"><?php echo e((int) $medicine->pivot->estoque); ?></td>
                                <td class="px-3 py-3 text-gray-600 dark:text-gray-300"><?php echo e((bool) $medicine->pivot->ativo ? 'Sim' : 'Não'); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <div class="space-y-3">
            <h2 class="text-lg font-bold text-gray-800 dark:text-white">Últimas reservas</h2>
            <div class="flex flex-wrap items-center gap-2" data-admin-table-filter data-table-id="admin-pharmacy-reservations-table">
                <div class="relative">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text"
                           data-table-search
                           placeholder="Pesquisar reserva ou paciente"
                           class="h-10 w-64 rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                </div>
                <select data-table-filter data-filter-key="status"
                        class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                    <option value="">Todos os estados</option>
                    <option value="pendente">Pendente</option>
                    <option value="confirmada">Confirmada</option>
                    <option value="levantada">Levantada</option>
                    <option value="cancelada">Cancelada</option>
                </select>
            </div>
        </div>
        <?php if($reservas->isEmpty()): ?>
            <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">Sem reservas registradas.</p>
        <?php else: ?>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm" id="admin-pharmacy-reservations-table">
                    <thead class="bg-gray-50 text-left text-gray-600 dark:bg-gray-800/60 dark:text-gray-300">
                        <tr>
                            <th class="px-3 py-3">Reserva</th>
                            <th class="px-3 py-3">Paciente</th>
                            <th class="px-3 py-3">Estado</th>
                            <th class="px-3 py-3">Total</th>
                            <th class="px-3 py-3">Data</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        <?php $__currentLoopData = $reservas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reserva): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php ($total = $reserva->itens->sum(fn ($item) => (float) $item->preco * (int) $item->quantidade)); ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/60" data-status="<?php echo e(strtolower((string) $reserva->estado)); ?>">
                                <td class="px-3 py-3 text-gray-700 dark:text-gray-200">#<?php echo e($reserva->farmacia_reserva_id ?: $reserva->id); ?></td>
                                <td class="px-3 py-3 text-gray-600 dark:text-gray-300"><?php echo e($reserva->paciente?->name ?: 'N/A'); ?></td>
                                <td class="px-3 py-3 text-gray-600 dark:text-gray-300"><?php echo e(ucfirst((string) $reserva->estado)); ?></td>
                                <td class="px-3 py-3 text-gray-600 dark:text-gray-300">MZN <?php echo e(number_format($total, 2, ',', '.')); ?></td>
                                <td class="px-3 py-3 text-gray-600 dark:text-gray-300"><?php echo e($reserva->criado_em?->format('d/m/Y H:i') ?: 'N/A'); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('head'); ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    (() => {
        const mapContainer = document.getElementById('admin-pharmacy-map');
        const mapStatus = document.getElementById('admin-pharmacy-map-status');
        const lat = Number(mapContainer ? mapContainer.dataset.lat : '');
        const lng = Number(mapContainer ? mapContainer.dataset.lng : '');
        const pharmacyName = mapContainer ? String(mapContainer.dataset.name || 'Farmácia') : 'Farmácia';
        const address = mapContainer ? String(mapContainer.dataset.address || '') : '';

        if (!mapContainer) {
            return;
        }

        if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
            if (mapStatus) {
                mapStatus.textContent = 'Coordenadas da farmácia não disponíveis.';
            }
            return;
        }

        if (!window.L || typeof window.L.map !== 'function') {
            if (mapStatus) {
                mapStatus.textContent = 'Mapa indisponível no momento.';
            }
            return;
        }

        const map = L.map('admin-pharmacy-map').setView([lat, lng], 14);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const marker = L.marker([lat, lng]).addTo(map);
        marker.bindPopup(`<strong>${pharmacyName}</strong><br>${address}`).openPopup();
        if (mapStatus) {
            mapStatus.textContent = `Latitude: ${lat.toFixed(6)} | Longitude: ${lng.toFixed(6)}`;
        }
    })();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\admin\pharmacy-show.blade.php ENDPATH**/ ?>