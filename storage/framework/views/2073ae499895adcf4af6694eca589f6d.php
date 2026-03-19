<?php $__env->startSection('title', 'IdeFarm | Comunicados da Plataforma'); ?>
<?php $__env->startSection('navbar_avatar_menu', '1'); ?>
<?php $__env->startSection('hide_footer', '1'); ?>

<?php $__env->startSection('content'); ?>
<section class="painel-dashboard">
    <div class="painel-hero" data-aos="fade-up">
        <p class="painel-hero-kicker">Comunicacao</p>
        <h1 class="painel-hero-title">Comunicados da Plataforma</h1>
        <p class="painel-hero-subtitle">Avisos institucionais configurados pelo administrador.</p>
        <div class="mt-4">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="inline-flex items-center justify-center border border-white/60 bg-white/20 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-white/30 transition">
                Voltar ao painel
            </a>
        </div>
    </div>

    <section class="painel-card p-6" data-aos="fade-up">
        <h2 class="text-lg font-bold text-ideBlueDark mb-4">Novo comunicado</h2>
        <form method="POST" action="<?php echo e(route('admin.comunicados.store')); ?>" class="grid md:grid-cols-2 gap-4">
            <?php echo csrf_field(); ?>
            <div class="md:col-span-2">
                <label for="titulo" class="block mb-1 text-sm font-semibold">Titulo</label>
                <input id="titulo" name="titulo" type="text" value="<?php echo e(old('titulo')); ?>" required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-ideBlue">
            </div>
            <div class="md:col-span-2">
                <label for="mensagem" class="block mb-1 text-sm font-semibold">Mensagem</label>
                <textarea id="mensagem" name="mensagem" rows="4" required
                          class="w-full border border-gray-300 rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-ideBlue"><?php echo e(old('mensagem')); ?></textarea>
            </div>
            <div>
                <label for="inicio_em" class="block mb-1 text-sm font-semibold">Inicio (opcional)</label>
                <input id="inicio_em" name="inicio_em" type="datetime-local" value="<?php echo e(old('inicio_em')); ?>"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-ideBlue">
            </div>
            <div>
                <label for="fim_em" class="block mb-1 text-sm font-semibold">Fim (opcional)</label>
                <input id="fim_em" name="fim_em" type="datetime-local" value="<?php echo e(old('fim_em')); ?>"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-ideBlue">
            </div>
            <div>
                <label for="duracao_toast_segundos" class="block mb-1 text-sm font-semibold">Tempo do toast</label>
                <select id="duracao_toast_segundos" name="duracao_toast_segundos" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-ideBlue">
                    <option value="8" <?php if((string) old('duracao_toast_segundos', '12') === '8'): echo 'selected'; endif; ?>>8 segundos</option>
                    <option value="12" <?php if((string) old('duracao_toast_segundos', '12') === '12'): echo 'selected'; endif; ?>>12 segundos</option>
                    <option value="20" <?php if((string) old('duracao_toast_segundos', '12') === '20'): echo 'selected'; endif; ?>>20 segundos</option>
                </select>
            </div>
            <div>
                <label for="publico" class="block mb-1 text-sm font-semibold">Exibir para</label>
                <select id="publico" name="publico" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-ideBlue">
                    <option value="ambos" <?php if(old('publico', 'ambos') === 'ambos'): echo 'selected'; endif; ?>>Paciente e Farmacia</option>
                    <option value="paciente" <?php if(old('publico') === 'paciente'): echo 'selected'; endif; ?>>Apenas Paciente</option>
                    <option value="farmacia" <?php if(old('publico') === 'farmacia'): echo 'selected'; endif; ?>>Apenas Farmacia</option>
                </select>
            </div>
            <div class="md:col-span-2 flex items-center justify-between">
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="ativo" value="1" <?php if(old('ativo')): echo 'checked'; endif; ?>
                           class="h-4 w-4 text-ideBlue rounded border-gray-300">
                    Publicar imediatamente
                </label>
                <button type="submit"
                        class="bg-ideBlue text-white px-4 py-2 rounded-lg font-semibold hover:bg-ideBlueDark transition">
                    Criar comunicado
                </button>
            </div>
        </form>
    </section>

    <section class="painel-card p-6" data-aos="fade-up">
        <h2 class="text-lg font-bold text-ideBlueDark mb-4">Historico de comunicados</h2>
        <?php if($comunicados->isEmpty()): ?>
            <p class="text-sm text-gray-600">Nenhum comunicado criado ate o momento.</p>
        <?php else: ?>
            <div class="space-y-3">
                <?php $__currentLoopData = $comunicados; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comunicado): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="rounded-xl border p-4 <?php echo e($comunicado->ativo ? 'border-green-200 bg-green-50/40' : 'border-gray-200 bg-white'); ?>">
                        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-3">
                            <div>
                                <p class="font-semibold text-ideBlueDark"><?php echo e($comunicado->titulo); ?></p>
                                <p class="text-sm text-gray-700 mt-1"><?php echo e($comunicado->mensagem); ?></p>
                                <p class="text-xs text-gray-500 mt-2">
                                    Criado por <?php echo e($comunicado->criador?->name ?: 'Sistema'); ?> em <?php echo e($comunicado->created_at?->format('d/m/Y H:i')); ?>

                                    <?php if($comunicado->inicio_em): ?>
                                        | Inicio: <?php echo e($comunicado->inicio_em->format('d/m/Y H:i')); ?>

                                    <?php endif; ?>
                                    <?php if($comunicado->fim_em): ?>
                                        | Fim: <?php echo e($comunicado->fim_em->format('d/m/Y H:i')); ?>

                                    <?php endif; ?>
                                    | Toast: <?php echo e((int) ($comunicado->duracao_toast_segundos ?: 12)); ?>s
                                </p>
                                <p class="text-xs text-gray-500 mt-1">
                                    Publico:
                                    <?php if(($comunicado->visivel_paciente ?? false) && ($comunicado->visivel_farmacia ?? false)): ?>
                                        Paciente e Farmacia
                                    <?php elseif($comunicado->visivel_paciente ?? false): ?>
                                        Apenas Paciente
                                    <?php elseif($comunicado->visivel_farmacia ?? false): ?>
                                        Apenas Farmacia
                                    <?php else: ?>
                                        Nao definido
                                    <?php endif; ?>
                                </p>
                            </div>
                            <div class="flex items-center gap-2">
                                <form method="POST" action="<?php echo e(route('admin.comunicados.alternar', $comunicado)); ?>">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>
                                    <input type="hidden" name="ativo" value="<?php echo e($comunicado->ativo ? 0 : 1); ?>">
                                    <button type="submit"
                                            class="border px-3 py-1.5 rounded-md text-xs font-semibold transition <?php echo e($comunicado->ativo ? 'border-amber-500 text-amber-700 hover:bg-amber-500 hover:text-white' : 'border-green-600 text-green-700 hover:bg-green-600 hover:text-white'); ?>">
                                        <?php echo e($comunicado->ativo ? 'Desativar' : 'Ativar'); ?>

                                    </button>
                                </form>
                                <form method="POST" action="<?php echo e(route('admin.comunicados.remover', $comunicado)); ?>" onsubmit="return confirm('Deseja remover este comunicado?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit"
                                            class="border border-red-500 text-red-600 px-3 py-1.5 rounded-md text-xs font-semibold hover:bg-red-500 hover:text-white transition">
                                        Remover
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </section>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\admin\comunicados.blade.php ENDPATH**/ ?>