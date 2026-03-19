

<?php $__env->startSection('title', 'IdeFarm | Configuracoes da Farmacia'); ?>

<?php $__env->startPush('head'); ?>
    <?php echo $__env->make('pharmacy.partials.paper-styles', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
            <?php
                $highlightId = request('highlight');
            ?>
            <?php if($errors->any()): ?>
                <div class="paper-card paper-form-card border border-red-200 bg-red-50">
                    <h3 class="text-red-600">Ajuste suas configuracoes</h3>
                    <ul class="text-sm text-red-600 space-y-1">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('pharmacy.settings.update')); ?>">
                <?php echo csrf_field(); ?>
                <div class="grid gap-6 lg:grid-cols-2">
                    <div data-highlight-id="settings"
                         class="paper-card paper-form-card <?php echo e($highlightId === 'settings' ? 'paper-highlight' : ''); ?>">
                        <h3>Notificacoes e alertas</h3>
                        <div class="space-y-4">
                            <input type="hidden" name="notificar_vencidos" value="0">
                            <label class="flex items-center gap-3">
                                <input type="checkbox" name="notificar_vencidos" value="1" <?php echo e(!empty($pharmacySettings['notificar_vencidos']) ? 'checked' : ''); ?>

                                       class="h-4 w-4 text-ideBlue rounded border-gray-300">
                                <span class="text-sm">Alertar produtos vencidos</span>
                            </label>
                            <input type="hidden" name="notificar_vencimento_proximo" value="0">
                            <label class="flex items-center gap-3">
                                <input type="checkbox" name="notificar_vencimento_proximo" value="1" <?php echo e(!empty($pharmacySettings['notificar_vencimento_proximo']) ? 'checked' : ''); ?>

                                       class="h-4 w-4 text-ideBlue rounded border-gray-300">
                                <span class="text-sm">Alertar vencimento em ate 30 dias</span>
                            </label>
                        </div>
                    </div>

                    <div class="paper-card paper-form-card">
                        <h3>Visibilidade na busca</h3>
                        <div class="space-y-4">
                            <input type="hidden" name="mostrar_estoque_busca" value="0">
                            <label class="flex items-center gap-3">
                                <input type="checkbox" name="mostrar_estoque_busca" value="1" <?php echo e(!empty($pharmacySettings['mostrar_estoque_busca']) ? 'checked' : ''); ?>

                                       class="h-4 w-4 text-ideBlue rounded border-gray-300">
                                <span class="text-sm">Mostrar estoque no resultado da pesquisa</span>
                            </label>
                            <p class="text-xs text-gray-500">
                                Quando desativado, os pacientes veem apenas "Disponivel" no lugar do estoque.
                            </p>
                        </div>
                    </div>

                    <div class="paper-card paper-form-card lg:col-span-2">
                        <h3>Padroes de exibicao do catalogo</h3>
                        <p class="text-sm text-gray-500 mb-4">
                            Defina o que aparece por padrao na busca para novos farmacos adicionados ao catalogo.
                        </p>
                        <div class="grid gap-4 md:grid-cols-2">
                            <input type="hidden" name="mostrar_nome_generico_busca_default" value="0">
                            <label class="flex items-center gap-3">
                                <input type="checkbox" name="mostrar_nome_generico_busca_default" value="1"
                                       <?php echo e(!empty($pharmacySettings['mostrar_nome_generico_busca_default']) ? 'checked' : ''); ?>

                                       class="h-4 w-4 text-ideBlue rounded border-gray-300">
                                <span class="text-sm">Mostrar nome generico</span>
                            </label>
                            <input type="hidden" name="mostrar_dosagem_busca_default" value="0">
                            <label class="flex items-center gap-3">
                                <input type="checkbox" name="mostrar_dosagem_busca_default" value="1"
                                       <?php echo e(!empty($pharmacySettings['mostrar_dosagem_busca_default']) ? 'checked' : ''); ?>

                                       class="h-4 w-4 text-ideBlue rounded border-gray-300">
                                <span class="text-sm">Mostrar dosagem</span>
                            </label>
                            <input type="hidden" name="mostrar_preco_busca_default" value="0">
                            <label class="flex items-center gap-3">
                                <input type="checkbox" name="mostrar_preco_busca_default" value="1"
                                       <?php echo e(!empty($pharmacySettings['mostrar_preco_busca_default']) ? 'checked' : ''); ?>

                                       class="h-4 w-4 text-ideBlue rounded border-gray-300">
                                <span class="text-sm">Mostrar preco</span>
                            </label>
                            <input type="hidden" name="mostrar_receita_busca_default" value="0">
                            <label class="flex items-center gap-3">
                                <input type="checkbox" name="mostrar_receita_busca_default" value="1"
                                       <?php echo e(!empty($pharmacySettings['mostrar_receita_busca_default']) ? 'checked' : ''); ?>

                                       class="h-4 w-4 text-ideBlue rounded border-gray-300">
                                <span class="text-sm">Mostrar exigencia de receita</span>
                            </label>
                            <input type="hidden" name="mostrar_estoque_item_busca_default" value="0">
                            <label class="flex items-center gap-3">
                                <input type="checkbox" name="mostrar_estoque_item_busca_default" value="1"
                                       <?php echo e(!empty($pharmacySettings['mostrar_estoque_item_busca_default']) ? 'checked' : ''); ?>

                                       class="h-4 w-4 text-ideBlue rounded border-gray-300">
                                <span class="text-sm">Mostrar estoque por item</span>
                            </label>
                        </div>
                        <div class="mt-4">
                            <label class="flex items-center gap-3">
                                <input type="checkbox" name="aplicar_padroes_catalogo" value="1"
                                       class="h-4 w-4 text-ideBlue rounded border-gray-300">
                                <span class="text-sm">Aplicar estes padroes a todos os itens ja cadastrados</span>
                            </label>
                        </div>
                    </div>

                    <div class="paper-card paper-form-card">
                        <h3>Aparencia</h3>
                        <div class="space-y-4">
                            <input type="hidden" name="dark_mode" value="0">
                            <label class="flex items-center gap-3">
                                <input type="checkbox" name="dark_mode" value="1" <?php echo e(!empty($user->dark_mode) ? 'checked' : ''); ?>

                                       class="h-4 w-4 text-ideBlue rounded border-gray-300">
                                <span class="text-sm">Ativar modo escuro</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end mt-6">
                    <button type="submit" class="bg-ideBlue text-white px-4 py-2 rounded-lg hover:bg-ideBlueDark transition">
                        Salvar configuracoes
                    </button>
                </div>
            </form>
        </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.pharmacy', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views/pharmacy/settings.blade.php ENDPATH**/ ?>