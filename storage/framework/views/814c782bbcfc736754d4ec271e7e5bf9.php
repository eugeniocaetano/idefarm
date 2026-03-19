<?php $__env->startSection('title', 'IdeFarm | Controle de Acesso'); ?>
<?php $__env->startSection('navbar_avatar_menu', '1'); ?>
<?php $__env->startSection('hide_footer', '1'); ?>

<?php $__env->startSection('content'); ?>
<section class="painel-dashboard">
    <div class="painel-hero">
        <p class="painel-hero-kicker">Administrador</p>
        <h1 class="painel-hero-title">Controle de Acesso</h1>
        <p class="painel-hero-subtitle">Atribuição de papéis e permissões de todo o sistema por usuário.</p>
        <div class="mt-4">
            <a href="<?php echo e(route('admin.dashboard')); ?>"
               class="inline-flex items-center justify-center border border-white/60 bg-white/20 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-white/30 transition">
                Voltar ao painel
            </a>
        </div>
    </div>

    <section class="painel-card p-6">
        <h2 class="text-lg font-bold text-ideBlueDark mb-4">Resumo por perfil</h2>
        <div class="grid md:grid-cols-3 gap-4 mb-6">
            <div class="metric-box p-4"><small class="text-gray-500">Administradores</small><h3 class="text-2xl font-bold"><?php echo e((int) ($countsByRole['administradores'] ?? 0)); ?></h3></div>
            <div class="metric-box p-4"><small class="text-gray-500">Farmácias</small><h3 class="text-2xl font-bold"><?php echo e((int) ($countsByRole['farmacias'] ?? 0)); ?></h3></div>
            <div class="metric-box p-4"><small class="text-gray-500">Pacientes</small><h3 class="text-2xl font-bold"><?php echo e((int) ($countsByRole['pacientes'] ?? 0)); ?></h3></div>
        </div>

        <h3 class="font-semibold text-ideBlueDark mb-2">Gerir acessos dos usuários</h3>
        <p class="text-xs text-gray-500 mb-3">Administrador possui todos os privilégios automaticamente.</p>

        <?php
            $usuariosAcesso = $admins ?? $usuarios ?? collect();
        ?>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-y border-gray-200 text-left text-gray-600">
                    <tr>
                        <th class="px-3 py-3">Usuário</th>
                        <th class="px-3 py-3">Papel</th>
                        <th class="px-3 py-3">Estado</th>
                        <th class="px-3 py-3">Permissões do sistema</th>
                        <th class="px-3 py-3 text-right">Ação</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $usuariosAcesso; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $usuario): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $permissoesUsuario = is_array($usuario->permissions ?? null) ? $usuario->permissions : [];
                            $papelUsuario = strtolower((string) ($usuario->role ?? ''));
                            $ehAdmin = in_array($papelUsuario, ['admin', 'administrador'], true);
                            $idFormulario = 'form-acesso-' . $usuario->id;
                        ?>

                        <tr class="js-acesso-row" data-form-id="<?php echo e($idFormulario); ?>">
                            <td class="px-3 py-3 align-top">
                                <a href="<?php echo e(route('admin.users.show', $usuario)); ?>" class="font-semibold text-ideBlue hover:underline">
                                    <?php echo e($usuario->name); ?>

                                </a>
                                <p class="text-xs text-gray-500"><?php echo e($usuario->email); ?></p>
                            </td>

                            <td class="px-3 py-3 align-top">
                                <select name="role"
                                        form="<?php echo e($idFormulario); ?>"
                                        class="w-full border border-gray-300 rounded-md px-2 py-1 js-seletor-papel">
                                    <option value="admin" <?php if(in_array(strtolower((string) ($usuario->role ?? '')), ['admin', 'administrador'], true)): echo 'selected'; endif; ?>>Admin</option>
                                    <option value="pharmacy" <?php if(in_array(strtolower((string) ($usuario->role ?? '')), ['pharmacy', 'farmacia'], true)): echo 'selected'; endif; ?>>Farmácia</option>
                                    <option value="patient" <?php if(in_array(strtolower((string) ($usuario->role ?? '')), ['patient', 'paciente'], true)): echo 'selected'; endif; ?>>Paciente</option>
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
                                           class="h-4 w-4 text-ideBlue rounded border-gray-300">
                                    <span><?php echo e((bool) ($usuario->is_active ?? true) ? 'Ativo' : 'Inativo'); ?></span>
                                </label>
                            </td>

                            <td class="px-3 py-3 align-top">
                                <p class="text-xs font-semibold text-green-700 js-admin-acesso-total <?php echo e($ehAdmin ? '' : 'hidden'); ?>">Acesso total ao sistema</p>
                                <div class="grid gap-1 js-lista-permissoes <?php echo e($ehAdmin ? 'hidden' : ''); ?>">
                                    <?php $__currentLoopData = ($permissoesSistema ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $codigoPermissao => $rotuloPermissao): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $escopoPermissao = str_starts_with($codigoPermissao, 'patient_')
                                                ? 'patient'
                                                : (str_starts_with($codigoPermissao, 'pharmacy_') ? 'pharmacy' : 'admin');

                                            $mostrarPermissao = ($papelUsuario === 'patient' || $papelUsuario === 'paciente')
                                                ? $escopoPermissao === 'patient'
                                                : (($papelUsuario === 'pharmacy' || $papelUsuario === 'farmacia')
                                                    ? $escopoPermissao === 'pharmacy'
                                                    : false);
                                        ?>

                                        <label class="inline-flex items-center gap-2 text-xs <?php echo e($mostrarPermissao ? '' : 'hidden'); ?>">
                                            <input type="checkbox"
                                                   name="permissions[]"
                                                   value="<?php echo e($codigoPermissao); ?>"
                                                   form="<?php echo e($idFormulario); ?>"
                                                   <?php if(in_array($codigoPermissao, $permissoesUsuario, true)): echo 'checked'; endif; ?>
                                                   class="h-3.5 w-3.5 js-checkbox-permissao"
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
                                        class="bg-ideBlue text-white px-3 py-1.5 rounded-md text-xs hover:bg-ideBlueDark transition">
                                    Atualizar acesso
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="px-3 py-8 text-center text-sm text-gray-500">
                                Nenhum usuário encontrado para controle de acesso.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</section>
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
    })();
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\admin\access-control.blade.php ENDPATH**/ ?>