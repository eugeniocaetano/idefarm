

<?php $__env->startSection('title', 'IdeFarm | Usuários'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $backUrl = url()->previous();
    $currentUrl = url()->current();
    $backUrl = $backUrl !== $currentUrl ? $backUrl : route('admin.dashboard');
    $totalUsuarios = (int) array_sum($countsByRole ?? []);
?>

<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Administração</p>
            <h1 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">Usuários</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Gestão de perfis, contas e acessos.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="<?php echo e($backUrl); ?>"
               class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                Voltar
            </a>
            <a href="<?php echo e(route('admin.dashboard')); ?>"
               class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-semibold text-white shadow-theme-xs hover:bg-brand-600">
                Painel
            </a>
        </div>
    </div>

    <section class="grid gap-4 md:grid-cols-4">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Total de usuários</p>
            <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white"><?php echo e($totalUsuarios); ?></h3>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Administradores</p>
            <h3 class="mt-2 text-2xl font-bold text-brand-500"><?php echo e((int) ($countsByRole['administradores'] ?? 0)); ?></h3>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Farmácias</p>
            <h3 class="mt-2 text-2xl font-bold text-emerald-600"><?php echo e((int) ($countsByRole['farmacias'] ?? 0)); ?></h3>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Pacientes</p>
            <h3 class="mt-2 text-2xl font-bold text-amber-600"><?php echo e((int) ($countsByRole['pacientes'] ?? 0)); ?></h3>
        </div>
    </section>

    <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-lg font-bold text-gray-800 dark:text-white">Usuários cadastrados</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">Filtre por perfil para localizar contas específicas.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2" data-admin-table-filter data-table-id="tabela-usuarios">
                <div class="relative">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text"
                           data-table-search
                           placeholder="Pesquisar usuário"
                           class="h-10 w-64 rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
                </div>
                <label for="filtro-usuarios" class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Perfil</label>
                <select id="filtro-usuarios"
                        data-table-filter data-filter-key="role"
                        class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm font-semibold text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
                    <option value="">Todos</option>
                    <option value="administrador">Administrador</option>
                    <option value="farmacia">Farmácia</option>
                    <option value="paciente">Paciente</option>
                </select>
            </div>
        </div>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-sm" id="tabela-usuarios">
                <thead class="bg-gray-50 text-left text-gray-600 dark:bg-gray-800/60 dark:text-gray-300">
                    <tr>
                        <th class="px-3 py-3">Nome</th>
                        <th class="px-3 py-3">Email</th>
                        <th class="px-3 py-3">Perfil</th>
                        <th class="px-3 py-3">Estado</th>
                        <th class="px-3 py-3">Cadastro</th>
                        <th class="px-3 py-3 text-right">Ação</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                <?php $__empty_1 = true; $__currentLoopData = $recentUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $perfilNormalizado = strtolower((string) $user->role);
                        if ($perfilNormalizado === 'admin' || $perfilNormalizado === 'administrador') {
                            $perfil = 'Administrador';
                            $perfilFiltro = 'administrador';
                        } elseif (in_array($perfilNormalizado, ['pharmacy', 'farmacia', 'farmácia'], true)) {
                            $perfil = 'Farmácia';
                            $perfilFiltro = 'farmacia';
                        } else {
                            $perfil = 'Paciente';
                            $perfilFiltro = 'paciente';
                        }

                        $nomeExibicaoUsuario = (string) $user->name;
                        if ($perfil === 'Farmácia') {
                            $nomeExibicaoUsuario = (string) ($user->pharmacy->nome ?? $user->name);
                        }

                        $ativo = (bool) ($user->is_active ?? true);
                        $cadastro = $user->created_at?->format('d/m/Y') ?: 'N/A';
                    ?>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/60" data-role="<?php echo e($perfilFiltro); ?>">
                        <td class="px-3 py-3 font-semibold">
                            <a href="<?php echo e(route('admin.users.show', $user)); ?>" class="text-brand-500 hover:underline">
                                <?php echo e($nomeExibicaoUsuario); ?>

                            </a>
                        </td>
                        <td class="px-3 py-3 text-gray-600 dark:text-gray-300"><?php echo e($user->email); ?></td>
                        <td class="px-3 py-3">
                            <span class="inline-flex rounded-full bg-brand-500 px-2 py-1 text-xs font-semibold text-white"><?php echo e($perfil); ?></span>
                        </td>
                        <td class="px-3 py-3">
                            <span class="inline-flex rounded-full px-2 py-1 text-xs font-semibold <?php echo e($ativo ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300' : 'bg-red-100 text-red-700 dark:bg-red-500/15 dark:text-red-300'); ?>">
                                <?php echo e($ativo ? 'Ativo' : 'Inativo'); ?>

                            </span>
                        </td>
                        <td class="px-3 py-3 text-gray-600 dark:text-gray-300"><?php echo e($cadastro); ?></td>
                        <td class="px-3 py-3 text-right">
                            <a href="<?php echo e(route('admin.users.show', $user)); ?>"
                               class="inline-flex items-center justify-center rounded-md border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">
                                Ver detalhes
                            </a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="px-3 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                            Nenhum usuário encontrado.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Mostrando
                <span class="font-semibold text-gray-800 dark:text-white"><?php echo e($recentUsers->firstItem() ?? 0); ?></span>
                até
                <span class="font-semibold text-gray-800 dark:text-white"><?php echo e($recentUsers->lastItem() ?? 0); ?></span>
                de
                <span class="font-semibold text-gray-800 dark:text-white"><?php echo e($recentUsers->total()); ?></span>
                registros
            </p>
            <?php echo e($recentUsers->links('vendor.pagination.idefarm-pt')); ?>

        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views/admin/usuarios.blade.php ENDPATH**/ ?>