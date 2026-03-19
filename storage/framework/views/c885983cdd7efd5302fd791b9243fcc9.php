<?php $__env->startSection('title', 'IdeFarm | Saúde do Sistema'); ?>
<?php $__env->startSection('navbar_avatar_menu', '1'); ?>
<?php $__env->startSection('hide_footer', '1'); ?>

<?php $__env->startSection('content'); ?>
<section class="painel-dashboard">
    <div class="painel-hero" data-aos="fade-up">
        <p class="painel-hero-kicker">Governança</p>
        <h1 class="painel-hero-title">Saúde do Sistema</h1>
        <p class="painel-hero-subtitle">Indicadores de qualidade de dados e pendências administrativas.</p>
        <div class="mt-4 flex flex-wrap gap-2">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="inline-flex items-center justify-center border border-white/60 bg-white/20 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-white/30 transition">
                Voltar ao painel
            </a>
            <a href="<?php echo e(route('admin.saude.exportar_csv')); ?>" class="inline-flex items-center justify-center border border-white/60 bg-white/20 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-white/30 transition">
                Exportar CSV
            </a>
        </div>
    </div>

    <section class="painel-card p-6" data-aos="fade-up">
        <h2 class="text-lg font-bold text-ideBlueDark mb-4">Resumo</h2>
        <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-4">
            <?php $__currentLoopData = $resumoSaude; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $titulo => $quantidade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="metric-box p-4">
                    <small class="text-gray-500"><?php echo e($titulo); ?></small>
                    <h3 class="text-2xl font-bold text-ideBlueDark"><?php echo e($quantidade); ?></h3>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>

    <?php
        $totalPendenciasCriticas =
            (int) $farmaciasPendentesAntigas->count()
            + (int) $farmaciasSemLocalizacao->count()
            + (int) $farmaciasSemHorario->count();
        $totalPendenciasCatalogo =
            (int) $farmacosSemCategoria->count()
            + (int) $farmacosSemValidade->count()
            + (int) $farmacosPossivelmenteDuplicados->count();
        $nivelRisco = $totalPendenciasCriticas >= 15
            ? 'Alto'
            : ($totalPendenciasCriticas >= 5 ? 'Médio' : 'Baixo');
    ?>

    <section class="painel-card p-6" data-aos="fade-up">
        <h2 class="text-lg font-bold text-ideBlueDark mb-4">Informações relevantes</h2>
        <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="metric-box p-4">
                <small class="text-gray-500">Pendências críticas (farmácias)</small>
                <h3 class="text-2xl font-bold text-red-600"><?php echo e($totalPendenciasCriticas); ?></h3>
            </div>
            <div class="metric-box p-4">
                <small class="text-gray-500">Pendências de catálogo</small>
                <h3 class="text-2xl font-bold text-amber-600"><?php echo e($totalPendenciasCatalogo); ?></h3>
            </div>
            <div class="metric-box p-4">
                <small class="text-gray-500">Risco operacional</small>
                <h3 class="text-2xl font-bold <?php echo e($nivelRisco === 'Alto' ? 'text-red-600' : ($nivelRisco === 'Médio' ? 'text-amber-600' : 'text-green-600')); ?>">
                    <?php echo e($nivelRisco); ?>

                </h3>
            </div>
            <div class="metric-box p-4">
                <small class="text-gray-500">Ação recomendada</small>
                <p class="text-sm font-semibold text-ideBlueDark mt-2">
                    <?php echo e($farmaciasPendentesAntigas->count() > 0 ? 'Priorizar aprovação/bloqueio de farmácias pendentes.' : 'Manter monitoramento e saneamento de catálogo.'); ?>

                </p>
            </div>
        </div>
    </section>

    <section class="painel-card p-6" data-aos="fade-up">
        <h2 class="text-lg font-bold text-ideBlueDark mb-4">Farmácias pendentes há mais de 3 dias</h2>
        <?php if($farmaciasPendentesAntigas->isEmpty()): ?>
            <p class="text-sm text-gray-600">Sem pendências antigas de aprovação.</p>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-y border-gray-200 text-left text-gray-600">
                    <tr>
                        <th class="px-3 py-3">Farmácia</th>
                        <th class="px-3 py-3">Licença</th>
                        <th class="px-3 py-3">Dias pendente</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                    <?php $__currentLoopData = $farmaciasPendentesAntigas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $farmacia): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-3"><?php echo e($farmacia->nome); ?></td>
                            <td class="px-3 py-3"><?php echo e($farmacia->numero_licenca ?: $farmacia->cnpj ?: 'N/A'); ?></td>
                            <td class="px-3 py-3 font-semibold text-amber-600"><?php echo e($farmacia->dias_pendente); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="grid lg:grid-cols-2 gap-6">
        <div class="painel-card p-6" data-aos="fade-up">
            <h3 class="text-lg font-bold text-ideBlueDark mb-4">Farmácias sem geolocalização</h3>
            <?php if($farmaciasSemLocalizacao->isEmpty()): ?>
                <p class="text-sm text-gray-600">Todas as farmácias possuem coordenadas.</p>
            <?php else: ?>
                <ul class="space-y-2 text-sm text-gray-700">
                    <?php $__currentLoopData = $farmaciasSemLocalizacao; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $farmacia): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="p-2 rounded border border-gray-200 bg-gray-50">
                            <?php echo e($farmacia->nome); ?> (<?php echo e($farmacia->numero_licenca ?: 'Sem licença'); ?>)
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            <?php endif; ?>
        </div>

        <div class="painel-card p-6" data-aos="fade-up">
            <h3 class="text-lg font-bold text-ideBlueDark mb-4">Farmácias sem horário completo</h3>
            <?php if($farmaciasSemHorario->isEmpty()): ?>
                <p class="text-sm text-gray-600">Todas as farmácias possuem horário completo.</p>
            <?php else: ?>
                <ul class="space-y-2 text-sm text-gray-700">
                    <?php $__currentLoopData = $farmaciasSemHorario; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $farmacia): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="p-2 rounded border border-gray-200 bg-gray-50">
                            <?php echo e($farmacia->nome); ?> (<?php echo e($farmacia->numero_licenca ?: 'Sem licença'); ?>)
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            <?php endif; ?>
        </div>
    </section>

    <section class="grid lg:grid-cols-2 gap-6">
        <div class="painel-card p-6" data-aos="fade-up">
            <h3 class="text-lg font-bold text-ideBlueDark mb-4">Fármacos sem categoria</h3>
            <?php if($farmacosSemCategoria->isEmpty()): ?>
                <p class="text-sm text-gray-600">Todos os fármacos possuem categoria.</p>
            <?php else: ?>
                <ul class="space-y-2 text-sm text-gray-700">
                    <?php $__currentLoopData = $farmacosSemCategoria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $farmaco): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="p-2 rounded border border-gray-200 bg-gray-50">
                            <?php echo e($farmaco->nome ?: $farmaco->name); ?> (ID <?php echo e($farmaco->id); ?>)
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            <?php endif; ?>
        </div>

        <div class="painel-card p-6" data-aos="fade-up">
            <h3 class="text-lg font-bold text-ideBlueDark mb-4">Fármacos sem validade</h3>
            <?php if($farmacosSemValidade->isEmpty()): ?>
                <p class="text-sm text-gray-600">Todos os fármacos possuem validade.</p>
            <?php else: ?>
                <ul class="space-y-2 text-sm text-gray-700">
                    <?php $__currentLoopData = $farmacosSemValidade; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $farmaco): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="p-2 rounded border border-gray-200 bg-gray-50">
                            <?php echo e($farmaco->nome ?: $farmaco->name); ?> (ID <?php echo e($farmaco->id); ?>)
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            <?php endif; ?>
        </div>
    </section>

    <section class="painel-card p-6" data-aos="fade-up">
        <h2 class="text-lg font-bold text-ideBlueDark mb-4">Nomes de fármacos possivelmente duplicados</h2>
        <?php if($farmacosPossivelmenteDuplicados->isEmpty()): ?>
            <p class="text-sm text-gray-600">Nenhuma duplicidade aparente encontrada.</p>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-y border-gray-200 text-left text-gray-600">
                    <tr>
                        <th class="px-3 py-3">Nome normalizado</th>
                        <th class="px-3 py-3">Ocorrências</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                    <?php $__currentLoopData = $farmacosPossivelmenteDuplicados; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-3"><?php echo e($item->chave); ?></td>
                            <td class="px-3 py-3 font-semibold text-amber-600"><?php echo e($item->quantidade); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\admin\saude-sistema.blade.php ENDPATH**/ ?>