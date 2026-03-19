

<?php $__env->startSection('title', 'IdeFarm | Comunicados da Plataforma'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Comunicação</p>
            <h1 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">Comunicados da Plataforma</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Avisos institucionais configurados pelo administrador.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="<?php echo e(route('admin.dashboard')); ?>"
               class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                Voltar ao painel
            </a>
            <button type="button" id="admin-announcement-clear"
                    class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-semibold text-white shadow-theme-xs hover:bg-brand-600">
                Limpar formulário
            </button>
        </div>
    </div>

    <section class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <h2 class="text-lg font-bold text-gray-800 dark:text-white">Novo comunicado</h2>
            <form id="admin-announcement-form" method="POST" action="<?php echo e(route('admin.comunicados.store')); ?>" class="mt-4 grid gap-4 md:grid-cols-2">
                <?php echo csrf_field(); ?>
                <div class="md:col-span-2">
                    <label for="titulo" class="block mb-1 text-sm font-semibold text-gray-700 dark:text-gray-200">Título</label>
                    <input id="titulo" name="titulo" type="text" maxlength="120" value="<?php echo e(old('titulo')); ?>" required
                           class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Caracteres: <span id="titulo-count">0</span>/120</p>
                </div>
                <div class="md:col-span-2">
                    <label for="mensagem" class="block mb-1 text-sm font-semibold text-gray-700 dark:text-gray-200">Mensagem</label>
                    <textarea id="mensagem" name="mensagem" rows="5" maxlength="2000" required
                              class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900 dark:text-white"><?php echo e(old('mensagem')); ?></textarea>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Caracteres: <span id="mensagem-count">0</span>/2000</p>
                </div>
                <div>
                    <label for="inicio_em" class="block mb-1 text-sm font-semibold text-gray-700 dark:text-gray-200">Início (opcional)</label>
                    <input id="inicio_em" name="inicio_em" type="datetime-local" value="<?php echo e(old('inicio_em')); ?>"
                           class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                </div>
                <div>
                    <label for="fim_em" class="block mb-1 text-sm font-semibold text-gray-700 dark:text-gray-200">Fim (opcional)</label>
                    <input id="fim_em" name="fim_em" type="datetime-local" value="<?php echo e(old('fim_em')); ?>"
                           class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                </div>
                <div>
                    <label for="duracao_toast_segundos" class="block mb-1 text-sm font-semibold text-gray-700 dark:text-gray-200">Tempo do toast</label>
                    <select id="duracao_toast_segundos" name="duracao_toast_segundos" required
                            class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                        <option value="8" <?php if((string) old('duracao_toast_segundos', '12') === '8'): echo 'selected'; endif; ?>>8 segundos</option>
                        <option value="12" <?php if((string) old('duracao_toast_segundos', '12') === '12'): echo 'selected'; endif; ?>>12 segundos</option>
                        <option value="20" <?php if((string) old('duracao_toast_segundos', '12') === '20'): echo 'selected'; endif; ?>>20 segundos</option>
                    </select>
                </div>
                <div>
                    <label for="publico" class="block mb-1 text-sm font-semibold text-gray-700 dark:text-gray-200">Exibir para</label>
                    <select id="publico" name="publico" required
                            class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                        <option value="ambos" <?php if(old('publico', 'ambos') === 'ambos'): echo 'selected'; endif; ?>>Paciente e Farmácia</option>
                        <option value="paciente" <?php if(old('publico') === 'paciente'): echo 'selected'; endif; ?>>Apenas Paciente</option>
                        <option value="farmacia" <?php if(old('publico') === 'farmacia'): echo 'selected'; endif; ?>>Apenas Farmácia</option>
                    </select>
                </div>
                <div>
                    <label for="segmento_provincias" class="block mb-1 text-sm font-semibold text-gray-700 dark:text-gray-200">Segmentar por província</label>
                    <select id="segmento_provincias" name="segmento_provincias[]" multiple
                            class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                        <?php $__currentLoopData = ($provincias ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $provincia): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($provincia); ?>" <?php if(collect(old('segmento_provincias', []))->contains($provincia)): echo 'selected'; endif; ?>><?php echo e($provincia); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Opcional. Aplica-se somente a farmácias.</p>
                </div>
                <div>
                    <label for="segmento_cidades" class="block mb-1 text-sm font-semibold text-gray-700 dark:text-gray-200">Segmentar por cidade</label>
                    <select id="segmento_cidades" name="segmento_cidades[]" multiple
                            class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                        <?php $__currentLoopData = ($cidades ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cidade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($cidade); ?>" <?php if(collect(old('segmento_cidades', []))->contains($cidade)): echo 'selected'; endif; ?>><?php echo e($cidade); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Opcional. Use para segmentar farmácias específicas (ex.: Maputo).</p>
                </div>
                <div class="md:col-span-2 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <label class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
                        <input type="checkbox" name="ativo" value="1" <?php if(old('ativo')): echo 'checked'; endif; ?>
                               class="h-4 w-4 rounded border-gray-300 text-brand-500 dark:border-gray-700">
                        Publicar imediatamente
                    </label>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" id="admin-announcement-now"
                                class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                            Início agora
                        </button>
                        <button type="submit"
                                class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-600">
                            Criar comunicado
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <aside class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <h3 class="text-lg font-bold text-gray-800 dark:text-white">Pré-visualização</h3>
            <div class="mt-4 rounded-xl border border-dashed border-gray-200 bg-gray-50 p-4 dark:border-gray-800 dark:bg-gray-800/60">
                <p id="preview-title" class="font-semibold text-gray-800 dark:text-white">Título do comunicado</p>
                <p id="preview-message" class="mt-2 text-sm text-gray-600 dark:text-gray-300">A mensagem aparecerá aqui conforme você digita.</p>
                <div class="mt-3 text-xs text-gray-500 dark:text-gray-400 space-y-1">
                    <p>Exibir para: <span id="preview-publico">Paciente e Farmácia</span></p>
                    <p>Início: <span id="preview-inicio">Imediato</span></p>
                    <p>Fim: <span id="preview-fim">Sem data final</span></p>
                    <p>Toast: <span id="preview-toast">12s</span></p>
                    <p>Segmento: <span id="preview-segmento">Todas as farmácias</span></p>
                </div>
            </div>
            <div class="mt-4 rounded-xl border border-gray-200 bg-white px-4 py-3 text-xs text-gray-500 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
                Dica: Utilize comunicados para avisos críticos, manutenção ou campanhas sazonais.
            </div>
        </aside>
    </section>

    <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-lg font-bold text-gray-800 dark:text-white">Histórico de comunicados</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">Filtre por status e encontre comunicados rapidamente.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <div class="relative">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input id="admin-announcement-search" type="text" placeholder="Pesquisar comunicado"
                           class="h-10 w-64 rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                </div>
                <select id="admin-announcement-filter"
                        class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                    <option value="">Todos</option>
                    <option value="ativo">Ativos</option>
                    <option value="inativo">Inativos</option>
                </select>
            </div>
        </div>

        <?php if($comunicados->isEmpty()): ?>
            <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">Nenhum comunicado criado até o momento.</p>
        <?php else: ?>
            <div class="mt-4 space-y-3" id="admin-announcement-list">
                <?php $__currentLoopData = $comunicados; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comunicado): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $status = $comunicado->ativo ? 'ativo' : 'inativo';
                    ?>
                    <article class="rounded-xl border p-4 <?php echo e($comunicado->ativo ? 'border-emerald-200 bg-emerald-50/50 dark:border-emerald-500/30 dark:bg-emerald-500/10' : 'border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900'); ?>" data-status="<?php echo e($status); ?>" data-text="<?php echo e(strtolower($comunicado->titulo . ' ' . $comunicado->mensagem)); ?>">
                        <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
                            <div>
                                <p class="font-semibold text-gray-800 dark:text-white"><?php echo e($comunicado->titulo); ?></p>
                                <p class="text-sm text-gray-700 dark:text-gray-300 mt-1"><?php echo e($comunicado->mensagem); ?></p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                                    Criado por <?php echo e($comunicado->criador?->name ?: 'Sistema'); ?> em <?php echo e($comunicado->created_at?->format('d/m/Y H:i')); ?>

                                    <?php if($comunicado->inicio_em): ?>
                                        | Início: <?php echo e($comunicado->inicio_em->format('d/m/Y H:i')); ?>

                                    <?php endif; ?>
                                    <?php if($comunicado->fim_em): ?>
                                        | Fim: <?php echo e($comunicado->fim_em->format('d/m/Y H:i')); ?>

                                    <?php endif; ?>
                                    | Toast: <?php echo e((int) ($comunicado->duracao_toast_segundos ?: 12)); ?>s
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    Público:
                                    <?php if(($comunicado->visivel_paciente ?? false) && ($comunicado->visivel_farmacia ?? false)): ?>
                                        Paciente e Farmácia
                                    <?php elseif($comunicado->visivel_paciente ?? false): ?>
                                        Apenas Paciente
                                    <?php elseif($comunicado->visivel_farmacia ?? false): ?>
                                        Apenas Farmácia
                                    <?php else: ?>
                                        Não definido
                                    <?php endif; ?>
                                </p>
                                <?php
                                    $segmentoCidades = is_array($comunicado->segmento_cidades ?? null) ? $comunicado->segmento_cidades : [];
                                    $segmentoProvincias = is_array($comunicado->segmento_provincias ?? null) ? $comunicado->segmento_provincias : [];
                                    $segmentoCidades = array_map(fn ($item) => ucwords((string) $item), $segmentoCidades);
                                    $segmentoProvincias = array_map(fn ($item) => ucwords((string) $item), $segmentoProvincias);
                                ?>
                                <?php if(! empty($segmentoCidades) || ! empty($segmentoProvincias)): ?>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                        Segmento:
                                        <?php if(! empty($segmentoProvincias)): ?>
                                            Províncias: <?php echo e(implode(', ', $segmentoProvincias)); ?>

                                        <?php endif; ?>
                                        <?php if(! empty($segmentoCidades)): ?>
                                            <?php if(! empty($segmentoProvincias)): ?> | <?php endif; ?>
                                            Cidades: <?php echo e(implode(', ', $segmentoCidades)); ?>

                                        <?php endif; ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                            <div class="flex items-center gap-2">
                                <form method="POST" action="<?php echo e(route('admin.comunicados.alternar', $comunicado)); ?>">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>
                                    <input type="hidden" name="ativo" value="<?php echo e($comunicado->ativo ? 0 : 1); ?>">
                                    <button type="submit"
                                            class="rounded-md border px-3 py-1.5 text-xs font-semibold transition <?php echo e($comunicado->ativo ? 'border-amber-500 text-amber-700 hover:bg-amber-500 hover:text-white' : 'border-emerald-600 text-emerald-700 hover:bg-emerald-600 hover:text-white'); ?>">
                                        <?php echo e($comunicado->ativo ? 'Desativar' : 'Ativar'); ?>

                                    </button>
                                </form>
                                <form method="POST" action="<?php echo e(route('admin.comunicados.remover', $comunicado)); ?>" onsubmit="return confirm('Deseja remover este comunicado?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit"
                                            class="rounded-md border border-red-500 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-500 hover:text-white">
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
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    (() => {
        const titulo = document.getElementById('titulo');
        const mensagem = document.getElementById('mensagem');
        const inicio = document.getElementById('inicio_em');
        const fim = document.getElementById('fim_em');
        const publico = document.getElementById('publico');
        const toast = document.getElementById('duracao_toast_segundos');
        const segmentoCidades = document.getElementById('segmento_cidades');
        const segmentoProvincias = document.getElementById('segmento_provincias');

        const tituloCount = document.getElementById('titulo-count');
        const mensagemCount = document.getElementById('mensagem-count');

        const previewTitle = document.getElementById('preview-title');
        const previewMessage = document.getElementById('preview-message');
        const previewPublico = document.getElementById('preview-publico');
        const previewInicio = document.getElementById('preview-inicio');
        const previewFim = document.getElementById('preview-fim');
        const previewToast = document.getElementById('preview-toast');
        const previewSegmento = document.getElementById('preview-segmento');

        const updateCounts = () => {
            if (titulo && tituloCount) tituloCount.textContent = String(titulo.value.length || 0);
            if (mensagem && mensagemCount) mensagemCount.textContent = String(mensagem.value.length || 0);
        };

        const updatePreview = () => {
            if (previewTitle && titulo) previewTitle.textContent = titulo.value || 'Título do comunicado';
            if (previewMessage && mensagem) previewMessage.textContent = mensagem.value || 'A mensagem aparecerá aqui conforme você digita.';
            if (previewPublico && publico) {
                const map = { ambos: 'Paciente e Farmácia', paciente: 'Apenas Paciente', farmacia: 'Apenas Farmácia' };
                previewPublico.textContent = map[publico.value] || 'Paciente e Farmácia';
            }
            if (previewInicio && inicio) previewInicio.textContent = inicio.value ? inicio.value.replace('T', ' ') : 'Imediato';
            if (previewFim && fim) previewFim.textContent = fim.value ? fim.value.replace('T', ' ') : 'Sem data final';
            if (previewToast && toast) previewToast.textContent = `${toast.value || 12}s`;
            if (previewSegmento) {
                const cidadesSelecionadas = segmentoCidades
                    ? Array.from(segmentoCidades.selectedOptions).map((opt) => opt.value)
                    : [];
                const provinciasSelecionadas = segmentoProvincias
                    ? Array.from(segmentoProvincias.selectedOptions).map((opt) => opt.value)
                    : [];
                if (cidadesSelecionadas.length === 0 && provinciasSelecionadas.length === 0) {
                    previewSegmento.textContent = 'Todas as farmácias';
                } else {
                    const partes = [];
                    if (provinciasSelecionadas.length > 0) {
                        partes.push(`Províncias: ${provinciasSelecionadas.join(', ')}`);
                    }
                    if (cidadesSelecionadas.length > 0) {
                        partes.push(`Cidades: ${cidadesSelecionadas.join(', ')}`);
                    }
                    previewSegmento.textContent = partes.join(' | ');
                }
            }
        };

        [titulo, mensagem, inicio, fim, publico, toast, segmentoCidades, segmentoProvincias].forEach((el) => {
            if (!el) return;
            el.addEventListener('input', () => {
                updateCounts();
                updatePreview();
            });
            el.addEventListener('change', updatePreview);
        });

        updateCounts();
        updatePreview();

        const nowBtn = document.getElementById('admin-announcement-now');
        if (nowBtn && inicio) {
            nowBtn.addEventListener('click', () => {
                const now = new Date();
                const pad = (n) => String(n).padStart(2, '0');
                const value = `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}T${pad(now.getHours())}:${pad(now.getMinutes())}`;
                inicio.value = value;
                updatePreview();
            });
        }

        const clearBtn = document.getElementById('admin-announcement-clear');
        if (clearBtn) {
            clearBtn.addEventListener('click', () => {
                if (titulo) titulo.value = '';
                if (mensagem) mensagem.value = '';
                if (inicio) inicio.value = '';
                if (fim) fim.value = '';
                if (publico) publico.value = 'ambos';
                if (toast) toast.value = '12';
                if (segmentoCidades) {
                    Array.from(segmentoCidades.options).forEach((opt) => (opt.selected = false));
                }
                if (segmentoProvincias) {
                    Array.from(segmentoProvincias.options).forEach((opt) => (opt.selected = false));
                }
                updateCounts();
                updatePreview();
            });
        }

        const searchInput = document.getElementById('admin-announcement-search');
        const filterSelect = document.getElementById('admin-announcement-filter');
        const cards = Array.from(document.querySelectorAll('#admin-announcement-list article'));
        const normalize = (value) => String(value || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');

        const applyFilters = () => {
            const term = normalize(searchInput ? searchInput.value : '');
            const status = normalize(filterSelect ? filterSelect.value : '');
            cards.forEach((card) => {
                const text = normalize(card.dataset.text || card.textContent);
                const cardStatus = normalize(card.dataset.status || '');
                const matchText = !term || text.includes(term);
                const matchStatus = !status || status === cardStatus;
                card.classList.toggle('hidden', !(matchText && matchStatus));
            });
        };

        [searchInput, filterSelect].forEach((el) => {
            if (!el) return;
            el.addEventListener('input', applyFilters);
            el.addEventListener('change', applyFilters);
        });
        applyFilters();
    })();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views/admin/comunicados.blade.php ENDPATH**/ ?>