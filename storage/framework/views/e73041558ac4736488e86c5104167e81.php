

<?php $__env->startSection('title', 'IdeFarm | Configurações do Sistema'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $notificarEstoque = !empty($adminSettings['notificar_estoque_baixo']);
    $painelCompacto = !empty($adminSettings['painel_compacto']);
    $darkMode = !empty($adminSettings['dark_mode']);
    $systemSettings = $systemSettings ?? [];
    $systemDefaults = $systemDefaults ?? [];
?>

<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Administrador</p>
            <h1 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">Configurações do Sistema</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Defina preferências de monitoramento e interface administrativa.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" id="admin-settings-reset"
                    class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                Restaurar padrões
            </button>
            <a href="<?php echo e(route('admin.dashboard')); ?>"
               class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-semibold text-white shadow-theme-xs hover:bg-brand-600">
                Voltar ao painel
            </a>
        </div>
    </div>

    <section class="grid gap-4 md:grid-cols-3">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Notificações</p>
            <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white"><?php echo e($notificarEstoque ? 'Ativas' : 'Pausadas'); ?></h3>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Alertas de estoque baixo para farmácias.</p>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Layout do painel</p>
            <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white"><?php echo e($painelCompacto ? 'Compacto' : 'Confortável'); ?></h3>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Ajuste o espaçamento das seções do dashboard.</p>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Tema</p>
            <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white"><?php echo e($darkMode ? 'Escuro' : 'Claro'); ?></h3>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Compatível com o seletor no topo.</p>
        </div>
    </section>

    <?php if($errors->any()): ?>
        <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-200">
            <p class="font-semibold">Revise as configurações antes de salvar:</p>
            <ul class="mt-2 list-disc space-y-1 pl-4">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('admin.settings.update')); ?>" class="space-y-6">
        <?php echo csrf_field(); ?>
        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <h2 class="text-lg font-bold text-gray-800 dark:text-white">Preferências administrativas</h2>
            <div class="mt-4 space-y-4">
                <label class="flex items-start gap-3">
                    <input type="checkbox" name="notificar_estoque_baixo" value="1"
                           data-default="1"
                           <?php echo e($notificarEstoque ? 'checked' : ''); ?>

                           class="mt-1 h-4 w-4 rounded border-gray-300 text-brand-500 dark:border-gray-700">
                    <span>
                        <span class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Notificar baixo estoque</span>
                        <span class="block text-xs text-gray-500 dark:text-gray-400">Receba alertas quando farmácias reportarem estoque crítico.</span>
                    </span>
                </label>
                <label class="flex items-start gap-3">
                    <input type="checkbox" name="painel_compacto" value="1"
                           data-default="0"
                           <?php echo e($painelCompacto ? 'checked' : ''); ?>

                           class="mt-1 h-4 w-4 rounded border-gray-300 text-brand-500 dark:border-gray-700">
                    <span>
                        <span class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Usar modo compacto no dashboard</span>
                        <span class="block text-xs text-gray-500 dark:text-gray-400">Reduz o espaçamento entre cartões e tabelas do painel.</span>
                    </span>
                </label>
                <label class="flex items-start gap-3">
                    <input type="checkbox" name="dark_mode" value="1"
                           data-default="0"
                           <?php echo e($darkMode ? 'checked' : ''); ?>

                           class="mt-1 h-4 w-4 rounded border-gray-300 text-brand-500 dark:border-gray-700">
                    <span>
                        <span class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Ativar modo escuro</span>
                        <span class="block text-xs text-gray-500 dark:text-gray-400">Sincroniza com o seletor de tema do topo ao salvar.</span>
                    </span>
                </label>
            </div>
        </section>

        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <h2 class="text-lg font-bold text-gray-800 dark:text-white">Configurações financeiras</h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Ajuste a comissão da plataforma aplicada nos splits e repasses.</p>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <label class="block">
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-200">Taxa da plataforma (%)</span>
                    <input type="number" name="platform_fee_percent" step="0.1" min="0" max="100"
                           data-default="<?php echo e($systemDefaults['platform_fee_percent'] ?? 10); ?>"
                           value="<?php echo e(old('platform_fee_percent', $systemSettings['platform_fee_percent'] ?? ($systemDefaults['platform_fee_percent'] ?? 10))); ?>"
                           class="mt-2 w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200">
                    <span class="mt-1 block text-xs text-gray-500 dark:text-gray-400">Percentual cobrado por reserva confirmada.</span>
                </label>
                <label class="block">
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-200">Taxa mínima (MZN)</span>
                    <input type="number" name="platform_fee_min" step="0.01" min="0"
                           data-default="<?php echo e($systemDefaults['platform_fee_min'] ?? 0); ?>"
                           value="<?php echo e(old('platform_fee_min', $systemSettings['platform_fee_min'] ?? ($systemDefaults['platform_fee_min'] ?? 0))); ?>"
                           class="mt-2 w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200">
                    <span class="mt-1 block text-xs text-gray-500 dark:text-gray-400">Valor mínimo retido por transação.</span>
                </label>
            </div>
        </section>

        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <h2 class="text-lg font-bold text-gray-800 dark:text-white">Geofencing e localização</h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Limites geográficos usados para validar coordenadas das farmácias.</p>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <label class="block">
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-200">Latitude mínima</span>
                    <input type="number" name="bounds_min_lat" step="0.0001" min="-90" max="90"
                           data-default="<?php echo e($systemDefaults['bounds_min_lat'] ?? -26.9); ?>"
                           value="<?php echo e(old('bounds_min_lat', $systemSettings['bounds_min_lat'] ?? ($systemDefaults['bounds_min_lat'] ?? -26.9))); ?>"
                           class="mt-2 w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200">
                </label>
                <label class="block">
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-200">Latitude máxima</span>
                    <input type="number" name="bounds_max_lat" step="0.0001" min="-90" max="90"
                           data-default="<?php echo e($systemDefaults['bounds_max_lat'] ?? -10.5); ?>"
                           value="<?php echo e(old('bounds_max_lat', $systemSettings['bounds_max_lat'] ?? ($systemDefaults['bounds_max_lat'] ?? -10.5))); ?>"
                           class="mt-2 w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200">
                </label>
                <label class="block">
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-200">Longitude mínima</span>
                    <input type="number" name="bounds_min_lng" step="0.0001" min="-180" max="180"
                           data-default="<?php echo e($systemDefaults['bounds_min_lng'] ?? 30.2); ?>"
                           value="<?php echo e(old('bounds_min_lng', $systemSettings['bounds_min_lng'] ?? ($systemDefaults['bounds_min_lng'] ?? 30.2))); ?>"
                           class="mt-2 w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200">
                </label>
                <label class="block">
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-200">Longitude máxima</span>
                    <input type="number" name="bounds_max_lng" step="0.0001" min="-180" max="180"
                           data-default="<?php echo e($systemDefaults['bounds_max_lng'] ?? 41.9); ?>"
                           value="<?php echo e(old('bounds_max_lng', $systemSettings['bounds_max_lng'] ?? ($systemDefaults['bounds_max_lng'] ?? 41.9))); ?>"
                           class="mt-2 w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200">
                </label>
            </div>
        </section>

        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <h2 class="text-lg font-bold text-gray-800 dark:text-white">Monitoramento e análises</h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Defina janelas de análise e alertas de saúde do sistema.</p>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <label class="block">
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-200">Dias para alerta de pendência</span>
                    <input type="number" name="pendente_limite_dias" step="1" min="1" max="30"
                           data-default="<?php echo e($systemDefaults['pendente_limite_dias'] ?? 3); ?>"
                           value="<?php echo e(old('pendente_limite_dias', $systemSettings['pendente_limite_dias'] ?? ($systemDefaults['pendente_limite_dias'] ?? 3))); ?>"
                           class="mt-2 w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200">
                    <span class="mt-1 block text-xs text-gray-500 dark:text-gray-400">Define quando uma farmácia pendente vira alerta na Saúde do Sistema.</span>
                </label>
                <label class="block">
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-200">Janela do mapa de calor (dias)</span>
                    <input type="number" name="heatmap_janela_dias" step="1" min="7" max="120"
                           data-default="<?php echo e($systemDefaults['heatmap_janela_dias'] ?? 30); ?>"
                           value="<?php echo e(old('heatmap_janela_dias', $systemSettings['heatmap_janela_dias'] ?? ($systemDefaults['heatmap_janela_dias'] ?? 30))); ?>"
                           class="mt-2 w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200">
                    <span class="mt-1 block text-xs text-gray-500 dark:text-gray-400">Número de dias analisados no mapa de calor de demanda.</span>
                </label>
                <label class="block">
                    <span class="text-sm font-semibold text-gray-700 dark:text-gray-200">Validade do código/QR de levantamento (horas)</span>
                    <input type="number" name="pickup_code_validity_hours" step="1" min="1" max="720"
                           data-default="<?php echo e($systemDefaults['pickup_code_validity_hours'] ?? 48); ?>"
                           value="<?php echo e(old('pickup_code_validity_hours', $systemSettings['pickup_code_validity_hours'] ?? ($systemDefaults['pickup_code_validity_hours'] ?? 48))); ?>"
                           class="mt-2 w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200">
                    <span class="mt-1 block text-xs text-gray-500 dark:text-gray-400">Após este prazo, o paciente deixa de ver o código e o QR no painel.</span>
                </label>
            </div>
        </section>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="text-xs text-gray-500 dark:text-gray-400">
                Dica: você pode alternar o tema instantaneamente no topo antes de salvar.
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" id="admin-settings-toggle-theme"
                        class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                    Testar tema
                </button>
                <button type="submit" class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-600">
                    Salvar configurações
                </button>
            </div>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    (() => {
        const resetBtn = document.getElementById('admin-settings-reset');
        const toggleBtn = document.getElementById('admin-settings-toggle-theme');
        const inputs = Array.from(document.querySelectorAll('input[data-default]'));

        if (resetBtn) {
            resetBtn.addEventListener('click', () => {
                inputs.forEach((input) => {
                    const defaultValue = input.dataset.default === '1';
                    if (input.type === 'checkbox') {
                        input.checked = defaultValue;
                        return;
                    }

                    input.value = input.dataset.default ?? '';
                });
            });
        }

        if (toggleBtn && window.Alpine && Alpine.store && Alpine.store('theme')) {
            toggleBtn.addEventListener('click', () => {
                Alpine.store('theme').toggle();
            });
        }
    })();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\admin\settings.blade.php ENDPATH**/ ?>