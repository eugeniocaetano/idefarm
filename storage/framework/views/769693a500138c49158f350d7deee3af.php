<?php
    $adminUser = auth()->user();
    $adminName = (string) ($adminUser?->name ?? 'Administrador');
    $adminEmail = (string) ($adminUser?->email ?? 'admin@idefarm.local');
    $adminRoleRaw = strtolower((string) ($adminUser?->role ?? 'admin'));
    $adminRole = match ($adminRoleRaw) {
        'admin', 'administrador' => 'Administrador',
        'pharmacy', 'farmacia', 'farmácia' => 'Farmácia',
        default => 'Paciente',
    };
    $adminInitial = function_exists('mb_substr')
        ? strtoupper(mb_substr($adminName, 0, 1, 'UTF-8'))
        : strtoupper(substr($adminName, 0, 1));
    $adminSince = $adminUser?->created_at ? $adminUser->created_at->format('d/m/Y') : 'N/A';

    $resumoReservas = $reservationStats ?? [];
    $reservasTotal = (int) ($resumoReservas['total'] ?? 0);
    $reservasConfirmadas = (int) ($resumoReservas['confirmadas'] ?? 0);
    $reservasLevantadas = (int) ($resumoReservas['levantadas'] ?? 0);
    $reservasConcluidas = $reservasConfirmadas + $reservasLevantadas;

    $percentConclusao = $reservasTotal > 0 ? round(($reservasConcluidas / $reservasTotal) * 100, 1) : 0;
    $percentConclusao = max(0, min(100, $percentConclusao));

    $totalFarmacias = (int) ($stats['pharmacies_total'] ?? 0);
    $farmaciasAprovadasLocal = isset($farmaciasAprovadas)
        ? (int) $farmaciasAprovadas
        : max(0, $totalFarmacias - (int) ($stats['pharmacies_pending'] ?? 0) - (int) ($stats['pharmacies_blocked'] ?? 0));
    $percentFarmacias = $totalFarmacias > 0 ? round(($farmaciasAprovadasLocal / $totalFarmacias) * 100, 1) : 0;
    $percentFarmacias = max(0, min(100, $percentFarmacias));
?>

<section class="col-span-12">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Painel administrativo</p>
            <h1 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">Bem-vindo, <?php echo e($adminName); ?></h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Acompanhe indicadores, reservas e atividades do sistema.</p>
        </div>
        <div class="flex items-center gap-3 rounded-2xl border border-gray-200 bg-white px-4 py-3 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <span class="flex h-11 w-11 items-center justify-center rounded-full bg-brand-500 text-white text-lg font-bold">
                <?php echo e($adminInitial); ?>

            </span>
            <div>
                <p class="text-sm font-semibold text-gray-800 dark:text-white"><?php echo e($adminName); ?></p>
                <p class="text-xs text-gray-500 dark:text-gray-400"><?php echo e($adminEmail); ?></p>
            </div>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-6">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
                    <div class="flex items-center justify-between">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-300">
                            <i class="bi bi-people"></i>
                        </span>
                        <span class="text-xs text-gray-400 dark:text-gray-500">Total</span>
                    </div>
                    <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">Usuários totais</p>
                    <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white"><?php echo e(number_format((int) ($stats['users_total'] ?? 0), 0, ',', '.')); ?></h3>
                    <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">Administradores: <?php echo e(number_format((int) ($stats['admins_total'] ?? 0), 0, ',', '.')); ?></p>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
                    <div class="flex items-center justify-between">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-300">
                            <i class="bi bi-building"></i>
                        </span>
                        <span class="text-xs text-gray-400 dark:text-gray-500">Cadastros</span>
                    </div>
                    <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">Farmácias</p>
                    <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white"><?php echo e(number_format((int) ($stats['pharmacies_total'] ?? 0), 0, ',', '.')); ?></h3>
                    <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">Pendentes: <?php echo e(number_format((int) ($stats['pharmacies_pending'] ?? 0), 0, ',', '.')); ?></p>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
                    <div class="flex items-center justify-between">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-emerald-50 text-emerald-600">
                            <i class="bi bi-check2-circle"></i>
                        </span>
                        <span class="text-xs text-gray-400 dark:text-gray-500">Concluídas</span>
                    </div>
                    <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">Reservas confirmadas</p>
                    <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white"><?php echo e(number_format($reservasConfirmadas, 0, ',', '.')); ?></h3>
                    <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">Levantadas: <?php echo e(number_format($reservasLevantadas, 0, ',', '.')); ?></p>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
                    <div class="flex items-center justify-between">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-amber-50 text-amber-600">
                            <i class="bi bi-cash-stack"></i>
                        </span>
                        <span class="text-xs text-gray-400 dark:text-gray-500">MZN</span>
                    </div>
                    <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">Receita confirmada</p>
                    <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white">MZN <?php echo e(number_format((float) ($totalVendasConfirmadas ?? 0), 2, ',', '.')); ?></h3>
                    <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">Ticket médio: MZN <?php echo e(number_format((float) ($ticketMedio ?? 0), 2, ',', '.')); ?></p>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Indicadores</p>
                        <h2 class="mt-1 text-lg font-bold text-gray-800 dark:text-white">Resumo do sistema</h2>
                    </div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">
                        Notificações pendentes:
                        <span id="admin-pending-notifications-count" class="font-semibold"><?php echo e($unreadNotifications); ?></span>
                    </div>
                </div>
                <div class="mt-4">
                    <canvas id="adminStatsChart" height="120"></canvas>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
                <div class="flex items-start justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-gray-800 dark:text-white">Resumo do administrador</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Dados do perfil ativo</p>
                    </div>
                    <span class="rounded-full bg-brand-50 px-2 py-1 text-xs font-semibold text-brand-600 dark:bg-brand-500/15 dark:text-brand-300">Online</span>
                </div>

                <div class="mt-4 flex items-center gap-3">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-brand-500 text-white text-lg font-bold">
                        <?php echo e($adminInitial); ?>

                    </span>
                    <div>
                        <p class="text-sm font-semibold text-gray-800 dark:text-white"><?php echo e($adminName); ?></p>
                        <p class="text-xs text-gray-500 dark:text-gray-400"><?php echo e($adminEmail); ?></p>
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-3 text-xs">
                    <div class="rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 dark:border-gray-800 dark:bg-gray-800/60">
                        <p class="text-[11px] uppercase tracking-wide text-gray-400 dark:text-gray-500">Perfil</p>
                        <p class="mt-1 font-semibold text-gray-800 dark:text-white"><?php echo e($adminRole); ?></p>
                    </div>
                    <div class="rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 dark:border-gray-800 dark:bg-gray-800/60">
                        <p class="text-[11px] uppercase tracking-wide text-gray-400 dark:text-gray-500">Desde</p>
                        <p class="mt-1 font-semibold text-gray-800 dark:text-white"><?php echo e($adminSince); ?></p>
                    </div>
                </div>

                <div class="mt-4 rounded-xl border border-brand-100 bg-brand-50 px-4 py-3 dark:border-brand-500/30 dark:bg-brand-500/10">
                    <div class="flex items-center justify-between text-sm font-semibold text-brand-700 dark:text-brand-300">
                        <span>Notificações pendentes</span>
                        <span><?php echo e($unreadNotifications); ?></span>
                    </div>
                    <a href="<?php echo e(route('admin.dashboard', ['aba' => 'admin-notifications'])); ?>#admin-notifications" class="mt-2 inline-block text-xs text-brand-600 hover:underline dark:text-brand-300">Ver detalhes</a>
                </div>

                <div class="mt-4 space-y-2 text-sm">
                    <a href="<?php echo e(route('admin.access_control')); ?>" class="flex items-center justify-between rounded-xl border border-gray-200 px-3 py-2 hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-gray-800/60">
                        <span class="font-semibold text-gray-700 dark:text-gray-200">Controle de acesso</span>
                        <i class="bi bi-shield-lock text-gray-400 dark:text-gray-500"></i>
                    </a>
                    <a href="<?php echo e(route('admin.comunicados')); ?>" class="flex items-center justify-between rounded-xl border border-gray-200 px-3 py-2 hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-gray-800/60">
                        <span class="font-semibold text-gray-700 dark:text-gray-200">Comunicados</span>
                        <i class="bi bi-megaphone text-gray-400 dark:text-gray-500"></i>
                    </a>
                    <a href="<?php echo e(route('admin.saude')); ?>" class="flex items-center justify-between rounded-xl border border-gray-200 px-3 py-2 hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-gray-800/60">
                        <span class="font-semibold text-gray-700 dark:text-gray-200">Saúde do sistema</span>
                        <i class="bi bi-heart-pulse text-gray-400 dark:text-gray-500"></i>
                    </a>
                    <a href="<?php echo e(route('admin.settings')); ?>" class="flex items-center justify-between rounded-xl border border-gray-200 px-3 py-2 hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-gray-800/60">
                        <span class="font-semibold text-gray-700 dark:text-gray-200">Configurações</span>
                        <i class="bi bi-gear text-gray-400 dark:text-gray-500"></i>
                    </a>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
                <div class="flex items-start justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-gray-800 dark:text-white">Meta mensal</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Reservas concluídas</p>
                    </div>
                    <span class="rounded-full bg-emerald-50 px-2 py-1 text-xs font-semibold text-emerald-600">Atual</span>
                </div>

                <div class="mt-6 flex flex-col items-center justify-center">
                    <div class="relative h-40 w-40">
                        <div class="absolute inset-0 rounded-full"
                             style="background: conic-gradient(var(--color-brand-500) <?php echo e($percentConclusao); ?>%, var(--color-gray-100) 0);"></div>
                        <div class="absolute inset-3 rounded-full bg-white dark:bg-gray-900"></div>
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                            <span class="text-3xl font-bold text-gray-800 dark:text-white"><?php echo e(number_format($percentConclusao, 1, ',', '.')); ?>%</span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">Concluídas</span>
                        </div>
                    </div>
                    <p class="mt-4 text-center text-sm text-gray-500 dark:text-gray-400">
                        Total de reservas: <?php echo e(number_format($reservasTotal, 0, ',', '.')); ?><br>
                        Concluídas: <?php echo e(number_format($reservasConcluidas, 0, ',', '.')); ?>

                    </p>
                </div>

                <div class="mt-6 grid grid-cols-3 gap-3 border-t border-gray-100 pt-4 text-center text-xs dark:border-gray-800">
                    <div>
                        <p class="text-gray-500 dark:text-gray-400">Farmácias aprovadas</p>
                        <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-white"><?php echo e(number_format($farmaciasAprovadasLocal, 0, ',', '.')); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-500 dark:text-gray-400">Aprovação</p>
                        <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-white"><?php echo e(number_format($percentFarmacias, 1, ',', '.')); ?>%</p>
                    </div>
                    <div>
                        <p class="text-gray-500 dark:text-gray-400">Pendentes</p>
                        <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-white"><?php echo e(number_format((int) ($stats['pharmacies_pending'] ?? 0), 0, ',', '.')); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\admin\ds.blade.php ENDPATH**/ ?>