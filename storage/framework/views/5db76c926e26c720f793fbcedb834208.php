

<?php $__env->startSection('title', 'IdeFarm | Catalogo da Farmacia'); ?>

<?php $__env->startPush('head'); ?>
    <?php echo $__env->make('pharmacy.partials.paper-styles', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
            <section class="paper-card paper-pane" data-aos="fade-up">
                <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h2 class="paper-section-title">Todos os itens cadastrados</h2>
                        <p class="text-sm text-gray-500">Gerencie farmacos, visibilidade e validade.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="<?php echo e(route('pharmacy.medicines.create')); ?>"
                           class="inline-flex items-center gap-2 rounded-lg bg-ideBlue px-4 py-2 text-sm font-semibold text-white shadow-theme-xs hover:bg-ideBlueDark transition">
                            <i class="bi bi-plus-lg"></i>
                            <span>Novo farmaco</span>
                        </a>
                    </div>
                </div>
                <div class="mt-4 flex flex-wrap items-center gap-2" data-pharmacy-table-filter data-table-id="pharmacy-catalog-table">
                    <div class="relative">
                        <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text"
                               data-table-search
                                   placeholder="Pesquisar fármaco"
                                   class="h-10 w-64 rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-ideBlue focus:outline-none">
                        </div>
                        <select data-table-filter data-filter-key="visibility"
                                class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-ideBlue focus:outline-none">
                            <option value="">Visibilidade: todas</option>
                            <option value="visivel">Visível</option>
                            <option value="oculto">Oculto</option>
                        </select>
                        <select data-table-filter data-filter-key="validade"
                                class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-ideBlue focus:outline-none">
                            <option value="">Validade: todas</option>
                            <option value="valido">Válido</option>
                            <option value="a-vencer">Vence em 30 dias</option>
                            <option value="vencido">Vencido</option>
                        </select>
                        <select data-table-filter data-filter-key="receita"
                                class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-ideBlue focus:outline-none">
                            <option value="">Receita: todas</option>
                            <option value="sim">Exige receita</option>
                            <option value="nao">Sem receita</option>
                        </select>
                </div>
                <?php if(!empty($searchQuery)): ?>
                    <p class="text-sm text-gray-500 mb-3">
                        Resultados para <span class="font-semibold text-ideBlueDark">"<?php echo e($searchQuery); ?>"</span>
                        <a href="<?php echo e(route('pharmacy.catalog')); ?>" class="ml-2 text-ideBlue hover:underline">Limpar</a>
                    </p>
                <?php endif; ?>

                <?php if($medicines->isEmpty()): ?>
                    <p class="text-gray-600">
                        <?php echo e(!empty($searchQuery) ? 'Nenhum resultado encontrado para a pesquisa.' : 'Nenhum farmaco cadastrado ainda.'); ?>

                    </p>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm" id="pharmacy-catalog-table">
                            <thead class="bg-gray-50 border-y border-gray-200 text-left text-gray-600">
                                <tr>
                                    <th class="px-3 py-3">Acoes</th>
                                    <th class="px-3 py-3">Nome</th>
                                    <th class="px-3 py-3">Nome generico</th>
                                    <th class="px-3 py-3">Categoria</th>
                                    <th class="px-3 py-3">Dosagem</th>
                                    <th class="px-3 py-3">Unidade</th>
                                    <th class="px-3 py-3">Concentracao</th>
                                    <th class="px-3 py-3">Forma</th>
                                    <th class="px-3 py-3">Apresentacao</th>
                                    <th class="px-3 py-3">Tipo embalagem</th>
                                    <th class="px-3 py-3">Qtd/embalagem</th>
                                    <th class="px-3 py-3">Fabricante</th>
                                    <th class="px-3 py-3">Pais origem</th>
                                    <th class="px-3 py-3">FNM</th>
                                    <th class="px-3 py-3">Validade</th>
                                    <th class="px-3 py-3">Exige receita</th>
                                    <th class="px-3 py-3">Estoque</th>
                                    <th class="px-3 py-3">Preco</th>
                                    <th class="px-3 py-3">Visibilidade</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php $__currentLoopData = $medicines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $medicine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $today = now()->startOfDay();
                                        $isExpired = $medicine->data_validade && $medicine->data_validade->lt($today);
                                        $isExpiringSoon = $medicine->data_validade
                                            && $medicine->data_validade->gte($today)
                                            && $medicine->data_validade->lte($today->copy()->addDays(30));
                                        $isActive = (bool) $medicine->pivot->ativo;
                                        $medicineNameRaw = (string) ($medicine->nome ?: $medicine->name);
                                        $medicineName = preg_replace('/\s*\((?:Lote\s*Teste\s*)?(?:Vencido|Vence (?:em|dentro de) 30 dias)\)\s*$/iu', '', $medicineNameRaw) ?: $medicineNameRaw;
                                        $highlightId = request('highlight');
                                    ?>
                                    <tr data-highlight-id="medicine-<?php echo e($medicine->id); ?>"
                                        data-visibility="<?php echo e($isActive ? 'visivel' : 'oculto'); ?>"
                                        data-validade="<?php echo e($isExpired ? 'vencido' : ($isExpiringSoon ? 'a-vencer' : 'valido')); ?>"
                                        data-receita="<?php echo e($medicine->exige_receita ? 'sim' : 'nao'); ?>"
                                        class="<?php echo e($isExpiringSoon ? 'bg-orange-50 hover:bg-orange-100 pharm-expiring-row' : 'hover:bg-gray-50'); ?> <?php echo e($highlightId === 'medicine-'.$medicine->id ? 'paper-highlight' : ''); ?>">
                                        <td class="px-3 py-3">
                                            <div class="flex gap-2">
                                                <a href="<?php echo e(route('pharmacy.medicines.edit', $medicine)); ?>"
                                                   class="inline-flex items-center justify-center w-8 h-8 border border-ideBlue text-ideBlue rounded-md hover:bg-ideBlue hover:text-white transition"
                                                   title="Editar">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                                <form method="POST"
                                                      action="<?php echo e(route('pharmacy.medicines.destroy', $medicine)); ?>"
                                                      onsubmit="return confirm('Deseja remover este farmaco do catalogo?')">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit"
                                                            class="inline-flex items-center justify-center w-8 h-8 border border-red-500 text-red-500 rounded-md hover:bg-red-500 hover:text-white transition"
                                                            title="Remover">
                                                        <i class="bi bi-trash3"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                        <td class="px-3 py-3 font-semibold">
                                            <?php echo e($medicineName); ?>

                                            <?php if($isExpired): ?>
                                                <span class="text-xs font-semibold text-red-600">(Vencido)</span>
                                            <?php elseif($isExpiringSoon): ?>
                                                <span class="text-xs font-semibold text-amber-500">(Vence dentro de 30 dias)</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-3 py-3"><?php echo e($medicine->nome_generico ?: $medicine->active_ingredient ?: 'N/A'); ?></td>
                                        <td class="px-3 py-3"><?php echo e($medicine->categoria?->nome ?: 'N/A'); ?></td>
                                        <td class="px-3 py-3"><?php echo e($medicine->dosage ?: 'N/A'); ?></td>
                                        <td class="px-3 py-3"><?php echo e($medicine->unidade_dosagem ?: 'N/A'); ?></td>
                                        <td class="px-3 py-3"><?php echo e($medicine->concentracao ?: 'N/A'); ?></td>
                                        <td class="px-3 py-3"><?php echo e($medicine->forma_farmaceutica ?: 'N/A'); ?></td>
                                        <td class="px-3 py-3"><?php echo e($medicine->presentation ?: 'N/A'); ?></td>
                                        <td class="px-3 py-3"><?php echo e($medicine->tipo_embalagem ?: 'N/A'); ?></td>
                                        <td class="px-3 py-3"><?php echo e($medicine->quantidade_por_embalagem ?: 'N/A'); ?></td>
                                        <td class="px-3 py-3"><?php echo e($medicine->fabricante ?: 'N/A'); ?></td>
                                        <td class="px-3 py-3"><?php echo e($medicine->pais_de_origem ?: 'N/A'); ?></td>
                                        <td class="px-3 py-3"><?php echo e($medicine->codigo_fnm ?: 'N/A'); ?></td>
                                        <td class="px-3 py-3">
                                            <?php if($medicine->data_validade): ?>
                                                <span class="<?php echo e($isExpired ? 'text-red-600 font-semibold' : ($isExpiringSoon ? 'text-amber-500 font-semibold' : '')); ?>">
                                                    <?php echo e($medicine->data_validade->format('d/m/Y')); ?>

                                                </span>
                                            <?php else: ?>
                                                N/A
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-3 py-3"><?php echo e($medicine->exige_receita ? 'Sim' : 'Nao'); ?></td>
                                        <td class="px-3 py-3"><?php echo e($medicine->pivot->estoque); ?></td>
                                        <td class="px-3 py-3">MZN <?php echo e(number_format($medicine->pivot->preco, 2, ',', '.')); ?></td>
                                        <td class="px-3 py-3">
                                            <?php if($isExpired && ! $isActive): ?>
                                                <button type="button"
                                                        data-expired-visibility-trigger="1"
                                                        class="inline-flex items-center px-2 py-1 text-xs rounded-full bg-gray-200 text-gray-500 cursor-not-allowed opacity-70"
                                                        title="Farmaco vencido nao pode ser exibido na busca.">
                                                    Oculto
                                                </button>
                                            <?php else: ?>
                                                <form method="POST" action="<?php echo e(route('pharmacy.medicines.visibility', $medicine)); ?>" class="inline">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('PATCH'); ?>
                                                    <input type="hidden" name="ativo" value="<?php echo e($isActive ? 0 : 1); ?>">
                                                    <button type="submit"
                                                            class="inline-flex items-center px-2 py-1 text-xs rounded-full <?php echo e($isActive ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'); ?>">
                                                        <?php echo e($isActive ? 'Visivel' : 'Oculto'); ?>

                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>
        </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.pharmacy', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\pharmacy\catalog.blade.php ENDPATH**/ ?>