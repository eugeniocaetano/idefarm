<?php $__env->startSection('title', 'IdeFarm | Detalhes do Usuário'); ?>
<?php $__env->startSection('navbar_avatar_menu', '1'); ?>
<?php $__env->startSection('hide_footer', '1'); ?>

<?php $__env->startSection('content'); ?>
<section class="painel-dashboard">
    <div class="painel-hero" data-aos="fade-up">
        <p class="painel-hero-kicker">Administrador</p>
        <h1 class="painel-hero-title">Detalhes do Usuário</h1>
        <p class="painel-hero-subtitle"><?php echo e($user->name); ?> | <?php echo e($perfil); ?></p>
        <div class="mt-4 flex gap-2">
            <a href="<?php echo e(route('admin.dashboard', ['aba' => 'admin-users'])); ?>"
               class="inline-flex items-center justify-center border border-white/60 bg-white/20 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-white/30 transition">
                Voltar ao painel
            </a>
        </div>
    </div>

    <section class="card-pro p-6" data-aos="fade-up">
        <h2 class="text-lg font-bold text-ideBlueDark mb-4">Informações gerais</h2>
        <div class="grid md:grid-cols-3 gap-4">
            <div class="metric-box p-4">
                <small class="text-gray-500">Perfil</small>
                <h3 class="text-xl font-bold text-ideBlueDark"><?php echo e($perfil); ?></h3>
            </div>
            <div class="metric-box p-4">
                <small class="text-gray-500">Estado da conta</small>
                <h3 class="text-xl font-bold <?php echo e((bool) ($user->is_active ?? true) ? 'text-green-700' : 'text-red-700'); ?>">
                    <?php echo e((bool) ($user->is_active ?? true) ? 'Ativa' : 'Inativa'); ?>

                </h3>
            </div>
            <div class="metric-box p-4">
                <small class="text-gray-500">Cadastro</small>
                <h3 class="text-xl font-bold text-ideBlueDark"><?php echo e($user->created_at?->format('d/m/Y H:i') ?: 'N/A'); ?></h3>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-4 mt-4 text-sm">
            <div class="card-pro p-4">
                <p><strong>Nome:</strong> <?php echo e($user->name); ?></p>
                <p class="mt-1"><strong>Email:</strong> <?php echo e($user->email); ?></p>
                <p class="mt-1"><strong>Telefone:</strong> <?php echo e($user->phone ?: 'N/A'); ?></p>
                <p class="mt-1"><strong>Endereço:</strong> <?php echo e($user->address ?: 'N/A'); ?></p>
            </div>
            <div class="card-pro p-4">
                <p><strong>ID:</strong> <?php echo e($user->id); ?></p>
                <p class="mt-1"><strong>Última atualização:</strong> <?php echo e($user->updated_at?->format('d/m/Y H:i') ?: 'N/A'); ?></p>
                <p class="mt-1"><strong>Modo escuro:</strong> <?php echo e((bool) ($user->dark_mode ?? false) ? 'Ativo' : 'Inativo'); ?></p>
                <p class="mt-1"><strong>Painel compacto:</strong> <?php echo e((bool) ($user->painel_compacto ?? false) ? 'Ativo' : 'Inativo'); ?></p>
            </div>
        </div>
    </section>

    <?php if($papelNormalizado === 'admin'): ?>
        <section class="card-pro p-6" data-aos="fade-up">
            <h2 class="text-lg font-bold text-ideBlueDark mb-4">Permissões administrativas</h2>
            <?php
                $permissoes = is_array($user->permissions) ? $user->permissions : [];
            ?>
            <?php if(empty($permissoes)): ?>
                <p class="text-sm text-gray-600">Sem permissões específicas. Usa permissões padrão de administrador.</p>
            <?php else: ?>
                <ul class="grid sm:grid-cols-2 gap-2 text-sm">
                    <?php $__currentLoopData = $permissoes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permissao): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="border border-gray-200 rounded-lg px-3 py-2"><?php echo e($permissao); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <?php if($farmaciaPrincipal): ?>
        <section class="card-pro p-6" data-aos="fade-up">
            <h2 class="text-lg font-bold text-ideBlueDark mb-4">Farmácia principal do usuário</h2>
            <div class="grid md:grid-cols-2 gap-4 text-sm">
                <div class="card-pro p-4">
                    <p><strong>Nome:</strong> <?php echo e($farmaciaPrincipal->nome); ?></p>
                    <p class="mt-1"><strong>Licença:</strong> <?php echo e($farmaciaPrincipal->numero_licenca ?: $farmaciaPrincipal->cnpj ?: 'N/A'); ?></p>
                    <p class="mt-1"><strong>Email:</strong> <?php echo e($farmaciaPrincipal->email ?: 'N/A'); ?></p>
                    <p class="mt-1"><strong>Telefone:</strong> <?php echo e($farmaciaPrincipal->phone ?: 'N/A'); ?></p>
                    <p class="mt-1"><strong>Estado:</strong> <?php echo e(ucfirst((string) ($farmaciaPrincipal->estado ?: 'N/A'))); ?></p>
                </div>
                <div class="card-pro p-4">
                    <p><strong>Endereço:</strong> <?php echo e($farmaciaPrincipal->endereco ?: $farmaciaPrincipal->address ?: 'N/A'); ?></p>
                    <p class="mt-1"><strong>Cidade:</strong> <?php echo e($farmaciaPrincipal->cidade ?: 'N/A'); ?></p>
                    <p class="mt-1"><strong>Província:</strong> <?php echo e($farmaciaPrincipal->provincia ?: 'N/A'); ?></p>
                    <p class="mt-1"><strong>Horário:</strong> <?php echo e($farmaciaPrincipal->horario_funcionamento ?: 'N/A'); ?></p>
                    <p class="mt-1"><strong>Localização:</strong> <?php echo e($farmaciaPrincipal->latitude && $farmaciaPrincipal->longitude ? $farmaciaPrincipal->latitude.', '.$farmaciaPrincipal->longitude : 'N/A'); ?></p>
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-4 mt-4">
                <div class="metric-box p-4">
                    <small class="text-gray-500">Reservas vendidas</small>
                    <h3 class="text-2xl font-bold text-ideBlueDark"><?php echo e((int) ($resumoFarmacia->total_reservas ?? 0)); ?></h3>
                </div>
                <div class="metric-box p-4">
                    <small class="text-gray-500">Itens vendidos</small>
                    <h3 class="text-2xl font-bold text-ideBlueDark"><?php echo e((int) ($resumoFarmacia->total_itens ?? 0)); ?></h3>
                </div>
                <div class="metric-box p-4">
                    <small class="text-gray-500">Total vendido</small>
                    <h3 class="text-2xl font-bold text-ideBlueDark">MZN <?php echo e(number_format((float) ($resumoFarmacia->total_vendas ?? 0), 2, ',', '.')); ?></h3>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if($farmaciasComoGestor->isNotEmpty()): ?>
        <section class="card-pro p-6" data-aos="fade-up">
            <h2 class="text-lg font-bold text-ideBlueDark mb-4">Farmácias relacionadas como gestor</h2>
            <ul class="grid md:grid-cols-2 gap-2 text-sm">
                <?php $__currentLoopData = $farmaciasComoGestor; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $farmaciaGestao): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="border border-gray-200 rounded-lg px-3 py-2">
                        <strong><?php echo e($farmaciaGestao->nome); ?></strong>
                        <span class="text-gray-600">(<?php echo e($farmaciaGestao->cidade ?: 'Cidade N/A'); ?>)</span>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </section>
    <?php endif; ?>

    <section class="card-pro p-6" data-aos="fade-up">
        <h2 class="text-lg font-bold text-ideBlueDark mb-4">Histórico de reservas do paciente</h2>
        <div class="grid md:grid-cols-2 gap-4 mb-4">
            <div class="metric-box p-4">
                <small class="text-gray-500">Total de reservas</small>
                <h3 class="text-2xl font-bold text-ideBlueDark"><?php echo e((int) ($resumoPaciente->total_reservas ?? 0)); ?></h3>
            </div>
            <div class="metric-box p-4">
                <small class="text-gray-500">Reservas levantadas</small>
                <h3 class="text-2xl font-bold text-ideBlueDark"><?php echo e((int) ($resumoPaciente->total_levantadas ?? 0)); ?></h3>
            </div>
        </div>

        <?php if($reservasRecentesPaciente->isEmpty()): ?>
            <p class="text-sm text-gray-600">Sem reservas como paciente.</p>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-y border-gray-200 text-left text-gray-600">
                        <tr>
                            <th class="px-3 py-2">Reserva</th>
                            <th class="px-3 py-2">Farmácia</th>
                            <th class="px-3 py-2">Estado</th>
                            <th class="px-3 py-2">Data</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php $__currentLoopData = $reservasRecentesPaciente; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reservaPaciente): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="px-3 py-2">#<?php echo e($reservaPaciente->farmacia_reserva_id ?: $reservaPaciente->id); ?></td>
                                <td class="px-3 py-2"><?php echo e($reservaPaciente->farmacia?->nome ?: 'N/A'); ?></td>
                                <td class="px-3 py-2"><?php echo e(ucfirst((string) $reservaPaciente->estado)); ?></td>
                                <td class="px-3 py-2"><?php echo e($reservaPaciente->criado_em?->format('d/m/Y H:i') ?: 'N/A'); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <?php if($farmaciaPrincipal): ?>
        <section class="card-pro p-6" data-aos="fade-up">
            <h2 class="text-lg font-bold text-ideBlueDark mb-4">Últimas reservas da farmácia</h2>
            <?php if($reservasRecentesFarmacia->isEmpty()): ?>
                <p class="text-sm text-gray-600">Sem reservas recebidas para esta farmácia.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 border-y border-gray-200 text-left text-gray-600">
                            <tr>
                                <th class="px-3 py-2">Reserva</th>
                                <th class="px-3 py-2">Paciente</th>
                                <th class="px-3 py-2">Estado</th>
                                <th class="px-3 py-2">Data</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php $__currentLoopData = $reservasRecentesFarmacia; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reservaFarmacia): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td class="px-3 py-2">#<?php echo e($reservaFarmacia->farmacia_reserva_id ?: $reservaFarmacia->id); ?></td>
                                    <td class="px-3 py-2"><?php echo e($reservaFarmacia->paciente?->name ?: 'N/A'); ?></td>
                                    <td class="px-3 py-2"><?php echo e(ucfirst((string) $reservaFarmacia->estado)); ?></td>
                                    <td class="px-3 py-2"><?php echo e($reservaFarmacia->criado_em?->format('d/m/Y H:i') ?: 'N/A'); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\admin\user-show.blade.php ENDPATH**/ ?>