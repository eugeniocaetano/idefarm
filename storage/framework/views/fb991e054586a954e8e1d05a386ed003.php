

<?php $__env->startSection('title', 'IdeFarm | Usuário'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $backUrl = url()->previous();
    $currentUrl = url()->current();
    $backUrl = $backUrl !== $currentUrl ? $backUrl : route('admin.usuarios');

    $statusAtivo = (bool) ($user->is_active ?? true);
?>

<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Administração</p>
            <h1 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white"><?php echo e($user->name); ?></h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400"><?php echo e($perfil); ?></p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="<?php echo e($backUrl); ?>"
               class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                Voltar
            </a>
            <a href="<?php echo e(route('admin.usuarios')); ?>"
               class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-semibold text-white shadow-theme-xs hover:bg-brand-600">
                Ver lista
            </a>
        </div>
    </div>

    <section class="grid gap-4 md:grid-cols-3">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Perfil</p>
            <h3 class="mt-2 text-xl font-bold text-gray-800 dark:text-white"><?php echo e($perfil); ?></h3>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Estado da conta</p>
            <h3 class="mt-2 text-xl font-bold <?php echo e($statusAtivo ? 'text-emerald-600' : 'text-red-600'); ?>">
                <?php echo e($statusAtivo ? 'Ativa' : 'Inativa'); ?>

            </h3>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Cadastro</p>
            <h3 class="mt-2 text-xl font-bold text-gray-800 dark:text-white"><?php echo e($user->created_at?->format('d/m/Y H:i') ?: 'N/A'); ?></h3>
        </div>
    </section>

    <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <h2 class="text-lg font-bold text-gray-800 dark:text-white">Informações gerais</h2>
        <div class="mt-4 grid gap-4 text-sm md:grid-cols-2">
            <div class="space-y-2 text-gray-700 dark:text-gray-300">
                <p><strong>Nome:</strong> <?php echo e($user->name); ?></p>
                <p><strong>Email:</strong> <?php echo e($user->email); ?></p>
                <p><strong>Telefone:</strong> <?php echo e($user->phone ?: 'N/A'); ?></p>
            </div>
            <div class="space-y-2 text-gray-700 dark:text-gray-300">
                <p><strong>Endereço:</strong> <?php echo e($user->address ?: 'N/A'); ?></p>
                <p><strong>Última atualização:</strong> <?php echo e($user->updated_at?->format('d/m/Y H:i') ?: 'N/A'); ?></p>
            </div>
        </div>
    </section>

    <?php if($papelNormalizado === 'admin'): ?>
        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <h2 class="text-lg font-bold text-gray-800 dark:text-white">Permissões administrativas</h2>
            <?php
                $permissoes = is_array($user->permissions) ? $user->permissions : [];
            ?>
            <?php if(empty($permissoes)): ?>
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Sem permissões específicas. Usa permissões padrão de administrador.</p>
            <?php else: ?>
                <ul class="mt-4 grid gap-2 text-sm sm:grid-cols-2">
                    <?php $__currentLoopData = $permissoes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permissao): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="rounded-lg border border-gray-200 px-3 py-2 text-gray-700 dark:border-gray-800 dark:text-gray-300">
                            <?php echo e($permissao); ?>

                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <?php if($farmaciaPrincipal): ?>
        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <h2 class="text-lg font-bold text-gray-800 dark:text-white">Farmácia principal do usuário</h2>
            <div class="mt-4 grid gap-4 text-sm md:grid-cols-2">
                <div class="space-y-2 text-gray-700 dark:text-gray-300">
                    <p><strong>Nome:</strong> <?php echo e($farmaciaPrincipal->nome); ?></p>
                    <p><strong>Licença:</strong> <?php echo e($farmaciaPrincipal->numero_licenca ?: $farmaciaPrincipal->cnpj ?: 'N/A'); ?></p>
                    <p><strong>Email:</strong> <?php echo e($farmaciaPrincipal->email ?: 'N/A'); ?></p>
                    <p><strong>Telefone:</strong> <?php echo e($farmaciaPrincipal->phone ?: 'N/A'); ?></p>
                    <p><strong>Estado:</strong> <?php echo e(ucfirst((string) ($farmaciaPrincipal->estado ?: 'N/A'))); ?></p>
                </div>
                <div class="space-y-2 text-gray-700 dark:text-gray-300">
                    <p><strong>Endereço:</strong> <?php echo e($farmaciaPrincipal->endereco ?: $farmaciaPrincipal->address ?: 'N/A'); ?></p>
                    <p><strong>Cidade:</strong> <?php echo e($farmaciaPrincipal->cidade ?: 'N/A'); ?></p>
                    <p><strong>Província:</strong> <?php echo e($farmaciaPrincipal->provincia ?: 'N/A'); ?></p>
                    <p><strong>Horário:</strong> <?php echo e($farmaciaPrincipal->horario_funcionamento ?: 'N/A'); ?></p>
                    <p><strong>Localização:</strong> <?php echo e($farmaciaPrincipal->latitude && $farmaciaPrincipal->longitude ? $farmaciaPrincipal->latitude.', '.$farmaciaPrincipal->longitude : 'N/A'); ?></p>
                </div>
            </div>

            <div class="mt-4 grid gap-4 md:grid-cols-3">
                <div class="rounded-xl border border-gray-200 p-4 shadow-theme-xs dark:border-gray-800">
                    <small class="text-gray-500 dark:text-gray-400">Reservas vendidas</small>
                    <h3 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white"><?php echo e((int) ($resumoFarmacia->total_reservas ?? 0)); ?></h3>
                </div>
                <div class="rounded-xl border border-gray-200 p-4 shadow-theme-xs dark:border-gray-800">
                    <small class="text-gray-500 dark:text-gray-400">Itens vendidos</small>
                    <h3 class="mt-1 text-2xl font-bold text-emerald-600"><?php echo e((int) ($resumoFarmacia->total_itens ?? 0)); ?></h3>
                </div>
                <div class="rounded-xl border border-gray-200 p-4 shadow-theme-xs dark:border-gray-800">
                    <small class="text-gray-500 dark:text-gray-400">Total vendido</small>
                    <h3 class="mt-1 text-2xl font-bold text-brand-500">MZN <?php echo e(number_format((float) ($resumoFarmacia->total_vendas ?? 0), 2, ',', '.')); ?></h3>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if($farmaciasComoGestor->isNotEmpty()): ?>
        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <h2 class="text-lg font-bold text-gray-800 dark:text-white">Farmácias relacionadas como gestor</h2>
            <ul class="mt-4 grid gap-2 text-sm md:grid-cols-2">
                <?php $__currentLoopData = $farmaciasComoGestor; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $farmaciaGestao): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="rounded-lg border border-gray-200 px-3 py-2 text-gray-700 dark:border-gray-800 dark:text-gray-300">
                        <strong><?php echo e($farmaciaGestao->nome); ?></strong>
                        <span class="text-gray-500 dark:text-gray-400">(<?php echo e($farmaciaGestao->cidade ?: 'Cidade N/A'); ?>)</span>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </section>
    <?php endif; ?>

    <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <div class="space-y-3">
            <h2 class="text-lg font-bold text-gray-800 dark:text-white">Histórico de reservas do paciente</h2>
            <div class="flex flex-wrap items-center gap-2" data-admin-table-filter data-table-id="admin-user-patient-reservations-table">
                <div class="relative">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text"
                           data-table-search
                           placeholder="Pesquisar reserva ou farmácia"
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
        <div class="mt-4 grid gap-4 md:grid-cols-2">
            <div class="rounded-xl border border-gray-200 p-4 shadow-theme-xs dark:border-gray-800">
                <small class="text-gray-500 dark:text-gray-400">Total de reservas</small>
                <h3 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white"><?php echo e((int) ($resumoPaciente->total_reservas ?? 0)); ?></h3>
            </div>
            <div class="rounded-xl border border-gray-200 p-4 shadow-theme-xs dark:border-gray-800">
                <small class="text-gray-500 dark:text-gray-400">Reservas levantadas</small>
                <h3 class="mt-1 text-2xl font-bold text-emerald-600"><?php echo e((int) ($resumoPaciente->total_levantadas ?? 0)); ?></h3>
            </div>
        </div>

        <?php if($reservasRecentesPaciente->isEmpty()): ?>
            <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">Sem reservas como paciente.</p>
        <?php else: ?>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm" id="admin-user-patient-reservations-table">
                    <thead class="bg-gray-50 text-left text-gray-600 dark:bg-gray-800/60 dark:text-gray-300">
                        <tr>
                            <th class="px-3 py-2">Reserva</th>
                            <th class="px-3 py-2">Farmácia</th>
                            <th class="px-3 py-2">Estado</th>
                            <th class="px-3 py-2">Data</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        <?php $__currentLoopData = $reservasRecentesPaciente; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reservaPaciente): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/60" data-status="<?php echo e(strtolower((string) $reservaPaciente->estado)); ?>">
                                <td class="px-3 py-2 text-gray-700 dark:text-gray-200">#<?php echo e($reservaPaciente->farmacia_reserva_id ?: $reservaPaciente->id); ?></td>
                                <td class="px-3 py-2 text-gray-600 dark:text-gray-300"><?php echo e($reservaPaciente->farmacia?->nome ?: 'N/A'); ?></td>
                                <td class="px-3 py-2 text-gray-600 dark:text-gray-300"><?php echo e(ucfirst((string) $reservaPaciente->estado)); ?></td>
                                <td class="px-3 py-2 text-gray-600 dark:text-gray-300"><?php echo e($reservaPaciente->criado_em?->format('d/m/Y H:i') ?: 'N/A'); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <?php if($farmaciaPrincipal): ?>
        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <div class="space-y-3">
                <h2 class="text-lg font-bold text-gray-800 dark:text-white">Últimas reservas da farmácia</h2>
                <div class="flex flex-wrap items-center gap-2" data-admin-table-filter data-table-id="admin-user-pharmacy-reservations-table">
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
            <?php if($reservasRecentesFarmacia->isEmpty()): ?>
                <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">Sem reservas recebidas para esta farmácia.</p>
            <?php else: ?>
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-sm" id="admin-user-pharmacy-reservations-table">
                        <thead class="bg-gray-50 text-left text-gray-600 dark:bg-gray-800/60 dark:text-gray-300">
                            <tr>
                                <th class="px-3 py-2">Reserva</th>
                                <th class="px-3 py-2">Paciente</th>
                                <th class="px-3 py-2">Estado</th>
                                <th class="px-3 py-2">Data</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            <?php $__currentLoopData = $reservasRecentesFarmacia; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reservaFarmacia): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/60" data-status="<?php echo e(strtolower((string) $reservaFarmacia->estado)); ?>">
                                    <td class="px-3 py-2 text-gray-700 dark:text-gray-200">#<?php echo e($reservaFarmacia->farmacia_reserva_id ?: $reservaFarmacia->id); ?></td>
                                    <td class="px-3 py-2 text-gray-600 dark:text-gray-300"><?php echo e($reservaFarmacia->paciente?->name ?: 'N/A'); ?></td>
                                    <td class="px-3 py-2 text-gray-600 dark:text-gray-300"><?php echo e(ucfirst((string) $reservaFarmacia->estado)); ?></td>
                                    <td class="px-3 py-2 text-gray-600 dark:text-gray-300"><?php echo e($reservaFarmacia->criado_em?->format('d/m/Y H:i') ?: 'N/A'); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\admin\user-show.blade.php ENDPATH**/ ?>