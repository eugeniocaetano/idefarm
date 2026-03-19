

<?php $__env->startSection('title', 'IdeFarm | Editar Fármaco'); ?>
<?php $__env->startSection('navbar_avatar_menu', '1'); ?>
<?php $__env->startSection('hide_footer', '1'); ?>
<?php $__env->startSection('basic_footer', '1'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $isExpiredForVisibility = $medicine->data_validade && $medicine->data_validade->lt(now()->startOfDay());
?>
<section class="painel-dashboard">
<section class="painel-hero" data-aos="fade-up">
    <p class="painel-hero-kicker">Catalogo</p>
    <h1 class="painel-hero-title">Editar <?php echo e($medicine->nome ?: $medicine->name); ?></h1>
    <p class="painel-hero-subtitle">Ajuste dados do medicamento, preço e disponibilidade de exibição.</p>
    <div class="mt-4">
        <a href="<?php echo e(route('pharmacy.dashboard')); ?>"
           class="inline-flex items-center justify-center border border-white/60 bg-white/20 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-white/30 transition">
            Voltar ao painel
        </a>
    </div>
</section>

<section class="painel-card p-6 lg:p-8" data-aos="fade-up">

    <form method="POST"
          action="<?php echo e(route('pharmacy.medicines.update', $medicine)); ?>"
          class="grid md:grid-cols-2 gap-6">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div>
            <label for="nome" class="block mb-2 font-semibold text-sm">Nome</label>
            <input id="nome" name="nome" type="text" value="<?php echo e(old('nome', $medicine->nome ?: $medicine->name)); ?>" required
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
        </div>

        <div>
            <label for="nome_generico" class="block mb-2 font-semibold text-sm">Nome generico</label>
            <input id="nome_generico" name="nome_generico" type="text" value="<?php echo e(old('nome_generico', $medicine->nome_generico ?: $medicine->active_ingredient)); ?>"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
        </div>

        <div>
            <label for="categoria_id" class="block mb-2 font-semibold text-sm">Catégoria</label>
            <select id="categoria_id" name="categoria_id" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                <option value="">Selecione</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($category->id); ?>" <?php if((string) old('categoria_id', $medicine->categoria_id) === (string) $category->id): echo 'selected'; endif; ?>>
                        <?php echo e($category->nome); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div>
            <label for="dosage" class="block mb-2 font-semibold text-sm">Dosagem</label>
            <input id="dosage" name="dosage" type="text" value="<?php echo e(old('dosage', $medicine->dosage)); ?>"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
        </div>

        <div>
            <label for="unidade_dosagem" class="block mb-2 font-semibold text-sm">Unidade da dosagem</label>
            <select id="unidade_dosagem" name="unidade_dosagem"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                <option value="">Selecione</option>
                <?php $__currentLoopData = ($formOptions['unidades_dosagem'] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($item); ?>" <?php if(old('unidade_dosagem', $medicine->unidade_dosagem) === $item): echo 'selected'; endif; ?>><?php echo e($item); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div>
            <label for="concentracao" class="block mb-2 font-semibold text-sm">Concentracao</label>
            <input id="concentracao" name="concentracao" type="text" value="<?php echo e(old('concentracao', $medicine->concentracao)); ?>"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
        </div>

        <div>
            <label for="tipo_embalagem" class="block mb-2 font-semibold text-sm">Tipo de embalagem</label>
            <select id="tipo_embalagem" name="tipo_embalagem"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                <option value="">Selecione</option>
                <?php $__currentLoopData = ($formOptions['tipos_embalagem'] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($item); ?>" <?php if(old('tipo_embalagem', $medicine->tipo_embalagem) === $item): echo 'selected'; endif; ?>><?php echo e($item); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div>
            <label for="quantidade_por_embalagem" class="block mb-2 font-semibold text-sm">Quantidade por embalagem</label>
            <input id="quantidade_por_embalagem" name="quantidade_por_embalagem" type="text" value="<?php echo e(old('quantidade_por_embalagem', $medicine->quantidade_por_embalagem)); ?>"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
        </div>

        <div>
            <label for="forma_farmaceutica" class="block mb-2 font-semibold text-sm">Forma farmaceutica</label>
            <select id="forma_farmaceutica" name="forma_farmaceutica"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                <option value="">Selecione</option>
                <?php $__currentLoopData = ($formOptions['formas_farmaceuticas'] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($item); ?>" <?php if(old('forma_farmaceutica', $medicine->forma_farmaceutica) === $item): echo 'selected'; endif; ?>><?php echo e($item); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div>
            <label for="fabricante" class="block mb-2 font-semibold text-sm">Fabricante</label>
            <input id="fabricante" name="fabricante" type="text" value="<?php echo e(old('fabricante', $medicine->fabricante)); ?>"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
        </div>

        <div>
            <label for="pais_de_origem" class="block mb-2 font-semibold text-sm">Pais de origem</label>
            <input id="pais_de_origem" name="pais_de_origem" type="text" value="<?php echo e(old('pais_de_origem', $medicine->pais_de_origem)); ?>"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
        </div>

        <div>
            <label for="data_validade" class="block mb-2 font-semibold text-sm">Data de validade</label>
            <input id="data_validade" name="data_validade" type="date" value="<?php echo e(old('data_validade', optional($medicine->data_validade)->format('Y-m-d'))); ?>" min="<?php echo e(now()->toDateString()); ?>"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
        </div>

        <div>
            <label for="codigo_fnm" class="block mb-2 font-semibold text-sm">Codigo FNM</label>
            <input id="codigo_fnm" name="codigo_fnm" type="number" min="0" value="<?php echo e(old('codigo_fnm', $medicine->codigo_fnm)); ?>"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
        </div>

        <div>
            <label for="presentation" class="block mb-2 font-semibold text-sm">Apresentacao</label>
            <select id="presentation" name="presentation"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                <option value="">Selecione</option>
                <?php $__currentLoopData = ($formOptions['apresentacoes'] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($item); ?>" <?php if(old('presentation', $medicine->presentation) === $item): echo 'selected'; endif; ?>><?php echo e($item); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div>
            <label for="estoque" class="block mb-2 font-semibold text-sm">Estoque</label>
            <input id="estoque" name="estoque" type="number" min="0" value="<?php echo e(old('estoque', $inventory->estoque)); ?>" required
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
        </div>

        <div>
            <label for="preco" class="block mb-2 font-semibold text-sm">Preco</label>
            <input id="preco" name="preco" type="number" min="0" step="0.01" value="<?php echo e(old('preco', $inventory->preco)); ?>" required
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
        </div>

        <div class="md:col-span-2 grid md:grid-cols-4 gap-4 mt-2">
            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="exige_receita_estoque" value="1"
                       <?php if(old('exige_receita_estoque', $inventory->exige_receita)): echo 'checked'; endif; ?>
                       class="h-4 w-4 text-ideBlue border-gray-300 rounded focus:ring-ideBlue">
                <span class="text-sm">Exige receita (estoque)</span>
            </label>

            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="exige_receita" value="1"
                       <?php if(old('exige_receita', $medicine->exige_receita)): echo 'checked'; endif; ?>
                       class="h-4 w-4 text-ideBlue border-gray-300 rounded focus:ring-ideBlue">
                <span class="text-sm">Exige receita (medicamento)</span>
            </label>

            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="is_controlled" value="1"
                       <?php if(old('is_controlled', $medicine->is_controlled)): echo 'checked'; endif; ?>
                       class="h-4 w-4 text-ideBlue border-gray-300 rounded focus:ring-ideBlue">
                <span class="text-sm">Medicamento controlado</span>
            </label>

            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="ativo" value="1"
                       <?php if(old('ativo', $inventory->ativo)): echo 'checked'; endif; ?>
                       <?php if($isExpiredForVisibility): echo 'disabled'; endif; ?>
                       class="h-4 w-4 text-ideBlue border-gray-300 rounded focus:ring-ideBlue disabled:opacity-50 disabled:cursor-not-allowed">
                <span class="text-sm">Visivel na pesquisa</span>
            </label>
        </div>

        <div class="md:col-span-2 rounded-xl border border-gray-200 bg-gray-50 p-4">
            <p class="text-sm font-semibold text-ideBlueDark mb-3">Informações visíveis na pesquisa</p>
            <div class="grid md:grid-cols-2 gap-3">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="mostrar_nome_generico_busca" value="1"
                           <?php if(old('mostrar_nome_generico_busca', $inventory->mostrar_nome_generico_busca ?? true)): echo 'checked'; endif; ?>
                           class="h-4 w-4 text-ideBlue border-gray-300 rounded focus:ring-ideBlue">
                    <span class="text-sm">Mostrar nome genérico</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="mostrar_dosagem_busca" value="1"
                           <?php if(old('mostrar_dosagem_busca', $inventory->mostrar_dosagem_busca ?? true)): echo 'checked'; endif; ?>
                           class="h-4 w-4 text-ideBlue border-gray-300 rounded focus:ring-ideBlue">
                    <span class="text-sm">Mostrar dosagem</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="mostrar_preco_busca" value="1"
                           <?php if(old('mostrar_preco_busca', $inventory->mostrar_preco_busca ?? true)): echo 'checked'; endif; ?>
                           class="h-4 w-4 text-ideBlue border-gray-300 rounded focus:ring-ideBlue">
                    <span class="text-sm">Mostrar preço</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="mostrar_receita_busca" value="1"
                           <?php if(old('mostrar_receita_busca', $inventory->mostrar_receita_busca ?? true)): echo 'checked'; endif; ?>
                           class="h-4 w-4 text-ideBlue border-gray-300 rounded focus:ring-ideBlue">
                    <span class="text-sm">Mostrar exigência de receita</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="mostrar_estoque_item_busca" value="1"
                           <?php if(old('mostrar_estoque_item_busca', $inventory->mostrar_estoque_item_busca ?? true)): echo 'checked'; endif; ?>
                           class="h-4 w-4 text-ideBlue border-gray-300 rounded focus:ring-ideBlue">
                    <span class="text-sm">Mostrar estoque</span>
                </label>
            </div>
        </div>
        <?php if($isExpiredForVisibility): ?>
            <div class="md:col-span-2">
                <p class="text-xs text-amber-700">Fármaco vencido não pode ser exibido na busca.</p>
            </div>
        <?php endif; ?>

        <div class="md:col-span-2 mt-4">
            <button type="submit"
                    class="bg-ideBlue text-white px-6 py-2.5 rounded-lg font-semibold hover:bg-ideBlueDark transition">
                Atualizar
            </button>
        </div>
    </form>
</section>
</section>
<?php $__env->stopSection(); ?>






<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\pharmacy\medicines-edit.blade.php ENDPATH**/ ?>