

<?php $__env->startSection('title', 'IdeFarm | Controle de Acesso'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $usuariosAcesso = $admins ?? $usuarios ?? collect();
?>

<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Administrador</p>
            <h1 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">Controle de Acesso</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Atribuição de papéis e permissões de todo o sistema.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button id="admin-access-export"
                    type="button"
                    class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                Exportar CSV
            </button>
            <a href="<?php echo e(route('admin.dashboard')); ?>"
               class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-semibold text-white shadow-theme-xs hover:bg-brand-600">
                Voltar ao painel
            </a>
        </div>
    </div>

    <section class="grid gap-4 md:grid-cols-3">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Administradores</p>
            <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white"><?php echo e((int) ($countsByRole['administradores'] ?? 0)); ?></h3>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Farmácias</p>
            <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white"><?php echo e((int) ($countsByRole['farmacias'] ?? 0)); ?></h3>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Pacientes</p>
            <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white"><?php echo e((int) ($countsByRole['pacientes'] ?? 0)); ?></h3>
        </div>
    </section>

    <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-lg font-bold text-gray-800 dark:text-white">Gerir acessos</h2>
                <p class="text-xs text-gray-500 dark:text-gray-400">Administradores possuem todos os privilégios automaticamente.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <div class="relative">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input id="admin-access-search" type="text" placeholder="Pesquisar por nome ou email"
                           class="h-10 w-64 rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                </div>
                <select id="admin-access-role"
                        class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                    <option value="">Todos os papéis</option>
                    <option value="admin">Administrador</option>
                    <option value="pharmacy">Farmácia</option>
                    <option value="patient">Paciente</option>
                </select>
                <select id="admin-access-status"
                        class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                    <option value="">Todos os estados</option>
                    <option value="ativo">Ativo</option>
                    <option value="inativo">Inativo</option>
                </select>
            </div>
        </div>

        <div class="mt-4 text-xs text-gray-500 dark:text-gray-400">
            Mostrando <span id="admin-access-count" class="font-semibold text-gray-700 dark:text-gray-200"><?php echo e($usuariosAcesso->count()); ?></span>
            de <span class="font-semibold text-gray-700 dark:text-gray-200"><?php echo e($usuariosAcesso->count()); ?></span> usuários.
        </div>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-sm" id="admin-access-table">
                <thead class="bg-gray-50 text-left text-gray-600 dark:bg-gray-800/60 dark:text-gray-300">
                    <tr>
                        <th class="px-3 py-3">Usuário</th>
                        <th class="px-3 py-3">Papel</th>
                        <th class="px-3 py-3">Estado</th>
                        <th class="px-3 py-3">Permissões</th>
                        <th class="px-3 py-3 text-right">Ação</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    <?php $__empty_1 = true; $__currentLoopData = $usuariosAcesso; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $usuario): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $permissoesUsuario = is_array($usuario->permissions ?? null) ? $usuario->permissions : [];
                            $papelUsuario = strtolower((string) ($usuario->role ?? ''));
                            $papelUsuario = match ($papelUsuario) {
                                'administrador' => 'admin',
                                'farmacia' => 'pharmacy',
                                'paciente' => 'patient',
                                default => $papelUsuario,
                            };
                            $ehAdmin = $papelUsuario === 'admin';
                            $idFormulario = 'form-acesso-' . $usuario->id;
                            $estadoUsuario = (bool) ($usuario->is_active ?? true) ? 'ativo' : 'inativo';
                        ?>

                        <tr class="js-acesso-row" data-form-id="<?php echo e($idFormulario); ?>" data-role="<?php echo e($papelUsuario); ?>" data-status="<?php echo e($estadoUsuario); ?>">
                            <td class="px-3 py-3 align-top">
                                <a href="<?php echo e(route('admin.users.show', $usuario)); ?>" class="font-semibold text-brand-500 hover:underline">
                                    <?php echo e($usuario->name); ?>

                                </a>
                                <p class="text-xs text-gray-500 dark:text-gray-400"><?php echo e($usuario->email); ?></p>
                            </td>

                            <td class="px-3 py-3 align-top">
                                <select name="role"
                                        form="<?php echo e($idFormulario); ?>"
                                        class="w-full rounded-md border border-gray-200 bg-white px-2 py-1 text-sm text-gray-700 shadow-theme-xs js-seletor-papel dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                                    <option value="admin" <?php if($papelUsuario === 'admin'): echo 'selected'; endif; ?>>Admin</option>
                                    <option value="pharmacy" <?php if($papelUsuario === 'pharmacy'): echo 'selected'; endif; ?>>Farmácia</option>
                                    <option value="patient" <?php if($papelUsuario === 'patient'): echo 'selected'; endif; ?>>Paciente</option>
                                </select>
                            </td>

                            <td class="px-3 py-3 align-top">
                                <label class="inline-flex items-center gap-2">
                                    <input type="hidden" name="is_active" value="0" form="<?php echo e($idFormulario); ?>">
                                    <input type="checkbox"
                                           name="is_active"
                                           value="1"
                                           form="<?php echo e($idFormulario); ?>"
                                           <?php if((bool) ($usuario->is_active ?? true)): echo 'checked'; endif; ?>
                                           class="h-4 w-4 rounded border-gray-300 text-brand-500 dark:border-gray-700">
                                    <span class="text-sm text-gray-700 dark:text-gray-200"><?php echo e($estadoUsuario === 'ativo' ? 'Ativo' : 'Inativo'); ?></span>
                                </label>
                            </td>

                            <td class="px-3 py-3 align-top">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-xs font-semibold text-emerald-600 js-admin-acesso-total <?php echo e($ehAdmin ? '' : 'hidden'); ?>">Acesso total ao sistema</p>
                                    <button type="button" class="text-xs text-brand-500 hover:underline js-toggle-permissions" data-expanded="1">
                                        Ocultar permissões
                                    </button>
                                </div>
                                <div class="mt-2 grid gap-1 js-lista-permissoes js-permissions-body <?php echo e($ehAdmin ? 'hidden' : ''); ?>">
                                    <?php $__currentLoopData = ($permissoesSistema ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $codigoPermissao => $rotuloPermissao): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $escopoPermissao = str_starts_with($codigoPermissao, 'patient_')
                                                ? 'patient'
                                                : (str_starts_with($codigoPermissao, 'pharmacy_') ? 'pharmacy' : 'admin');

                                            $mostrarPermissao = ($papelUsuario === 'patient')
                                                ? $escopoPermissao === 'patient'
                                                : ($papelUsuario === 'pharmacy'
                                                    ? $escopoPermissao === 'pharmacy'
                                                    : false);
                                        ?>

                                        <label class="inline-flex items-center gap-2 text-xs text-gray-600 dark:text-gray-300 <?php echo e($mostrarPermissao ? '' : 'hidden'); ?>">
                                            <input type="checkbox"
                                                   name="permissions[]"
                                                   value="<?php echo e($codigoPermissao); ?>"
                                                   form="<?php echo e($idFormulario); ?>"
                                                   <?php if(in_array($codigoPermissao, $permissoesUsuario, true)): echo 'checked'; endif; ?>
                                                   class="h-3.5 w-3.5 rounded border-gray-300 text-brand-500 js-checkbox-permissao dark:border-gray-700"
                                                   data-escopo-permissao="<?php echo e($escopoPermissao); ?>"
                                                   <?php if(! $mostrarPermissao): echo 'disabled'; endif; ?>>
                                            <?php echo e($rotuloPermissao); ?>

                                        </label>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </td>

                            <td class="px-3 py-3 text-right align-top">
                                <form id="<?php echo e($idFormulario); ?>"
                                      method="POST"
                                      action="<?php echo e(route('admin.access_control.update_user', $usuario)); ?>"
                                      class="js-form-acesso inline">
                                    <?php echo csrf_field(); ?>
                                </form>

                                <button type="submit"
                                        form="<?php echo e($idFormulario); ?>"
                                        class="rounded-md bg-brand-500 px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-600">
                                    Atualizar acesso
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="px-3 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                Nenhum usuário encontrado para controle de acesso.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    (() => {
        const normalizarPapel = (valor) => {
            const papel = String(valor || '').toLowerCase().trim();
            if (papel === 'administrador') return 'admin';
            if (papel === 'farmacia') return 'pharmacy';
            if (papel === 'paciente') return 'patient';
            return papel;
        };

        const atualizarPermissoesPorLinha = (linha) => {
            const seletor = linha.querySelector('.js-seletor-papel');
            const papel = normalizarPapel(seletor ? seletor.value : '');
            const acessoTotal = linha.querySelector('.js-admin-acesso-total');
            const listaPermissoes = linha.querySelector('.js-lista-permissoes');
            const checkboxes = Array.from(linha.querySelectorAll('.js-checkbox-permissao'));

            if (papel === 'admin') {
                if (acessoTotal) acessoTotal.classList.remove('hidden');
                if (listaPermissoes) listaPermissoes.classList.add('hidden');
                checkboxes.forEach((checkbox) => {
                    checkbox.checked = false;
                    checkbox.disabled = true;
                    const label = checkbox.closest('label');
                    if (label) label.classList.add('hidden');
                });
                return;
            }

            if (acessoTotal) acessoTotal.classList.add('hidden');
            if (listaPermissoes) listaPermissoes.classList.remove('hidden');

            checkboxes.forEach((checkbox) => {
                const escopo = String(checkbox.dataset.escopoPermissao || '');
                const mostrar = escopo === papel;
                checkbox.disabled = !mostrar;
                if (!mostrar) checkbox.checked = false;
                const label = checkbox.closest('label');
                if (label) label.classList.toggle('hidden', !mostrar);
            });
        };

        document.querySelectorAll('.js-acesso-row').forEach((linha) => {
            const seletor = linha.querySelector('.js-seletor-papel');
            if (seletor) {
                seletor.addEventListener('change', () => atualizarPermissoesPorLinha(linha));
            }
            atualizarPermissoesPorLinha(linha);
        });

        const searchInput = document.getElementById('admin-access-search');
        const roleFilter = document.getElementById('admin-access-role');
        const statusFilter = document.getElementById('admin-access-status');
        const rows = Array.from(document.querySelectorAll('.js-acesso-row'));
        const countNode = document.getElementById('admin-access-count');

        const normalize = (value) => String(value || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');

        const applyFilters = () => {
            const searchTerm = normalize(searchInput ? searchInput.value : '');
            const roleValue = normalize(roleFilter ? roleFilter.value : '');
            const statusValue = normalize(statusFilter ? statusFilter.value : '');
            let visibleCount = 0;

            rows.forEach((row) => {
                const name = normalize(row.querySelector('a')?.textContent || '');
                const email = normalize(row.querySelector('p')?.textContent || '');
                const role = normalize(row.dataset.role || '');
                const status = normalize(row.dataset.status || '');

                const matchSearch = !searchTerm || name.includes(searchTerm) || email.includes(searchTerm);
                const matchRole = !roleValue || role === roleValue;
                const matchStatus = !statusValue || status === statusValue;

                const shouldShow = matchSearch && matchRole && matchStatus;
                row.classList.toggle('hidden', !shouldShow);
                if (shouldShow) visibleCount += 1;
            });

            if (countNode) countNode.textContent = String(visibleCount);
        };

        [searchInput, roleFilter, statusFilter].forEach((el) => {
            if (!el) return;
            el.addEventListener('input', applyFilters);
            el.addEventListener('change', applyFilters);
        });
        applyFilters();

        document.querySelectorAll('.js-toggle-permissions').forEach((button) => {
            button.addEventListener('click', () => {
                const row = button.closest('tr');
                if (!row) return;
                const body = row.querySelector('.js-permissions-body');
                if (!body) return;

                const expanded = button.dataset.expanded === '1';
                body.classList.toggle('hidden', expanded);
                button.dataset.expanded = expanded ? '0' : '1';
                button.textContent = expanded ? 'Mostrar permissões' : 'Ocultar permissões';
            });
        });

        const exportBtn = document.getElementById('admin-access-export');
        if (exportBtn) {
            exportBtn.addEventListener('click', () => {
                const headers = ['Nome', 'Email', 'Perfil', 'Estado'];
                const lines = [headers.join(';')];

                rows.forEach((row) => {
                    if (row.classList.contains('hidden')) return;
                    const name = row.querySelector('a')?.textContent?.trim() || '';
                    const email = row.querySelector('p')?.textContent?.trim() || '';
                    const role = row.dataset.role || '';
                    const status = row.dataset.status || '';
                    lines.push([name, email, role, status].join(';'));
                });

                const blob = new Blob([lines.join('\n')], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = url;
                link.download = `idefarm-acessos-${new Date().toISOString().slice(0, 10)}.csv`;
                document.body.appendChild(link);
                link.click();
                link.remove();
                URL.revokeObjectURL(url);
            });
        }
    })();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views/admin/access-control.blade.php ENDPATH**/ ?>