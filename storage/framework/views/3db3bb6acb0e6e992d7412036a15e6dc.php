

<?php $__env->startSection('title', 'IdeFarm | Cadastro Farmácia'); ?>
<?php $__env->startSection('hide_footer', '1'); ?>
<?php $__env->startSection('basic_footer', '1'); ?>
<?php $__env->startSection('hide_guest_login_button', '1'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        
        <div class="text-center mb-10" data-aos="fade-down">
            <h1 class="text-3xl lg:text-4xl font-black text-[#F2A93B] mb-3">Seja um parceiro IdeFarm</h1>
            <p class="text-gray-500 max-w-lg mx-auto text-lg">Registre sua farmácia e ajude milhares de pacientes a encontrarem o que precisam com agilidade.</p>
        </div>

        <section class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100" data-aos="fade-up">
            <div class="bg-ideBlueDark p-6 flex items-center justify-between text-white">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-white/10 rounded-lg">
                        <i class="bi bi-hospital text-2xl"></i>
                    </div>
                    <span class="font-bold tracking-wide text-[#F2A93B] uppercase text-sm">Formulário de Credenciamento</span>
                </div>
                <span class="hidden sm:block text-xs bg-white/20 px-3 py-1 rounded-full font-medium">Passo Único</span>
            </div>

            <form method="POST" action="<?php echo e(route('register.pharmacy.submit')); ?>" enctype="multipart/form-data" class="p-8 lg:p-12">
                <?php echo csrf_field(); ?>

                <div class="mb-10">
                    <h2 class="text-sm font-black text-ideBlue uppercase tracking-widest mb-6 flex items-center gap-2">
                        <span class="w-8 h-[2px] bg-ideBlue"></span> Dados do Responsável
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-1">
                            <label for="name" class="block text-sm font-bold text-gray-700">Nome do Gestor</label>
                            <input id="name" name="name" type="text" value="<?php echo e(old('name')); ?>" required placeholder="Ex: João Manuel"
                                class="w-full border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-ideBlue focus:border-ideBlue transition-all bg-gray-50 focus:bg-white border">
                        </div>
                        <div class="space-y-1">
                            <label for="email" class="block text-sm font-bold text-gray-700">Email Profissional</label>
                            <input id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" required placeholder="gestao@suafarmacia.co.mz"
                                class="w-full border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-ideBlue focus:border-ideBlue transition-all bg-gray-50 focus:bg-white border">
                        </div>
                    </div>
                </div>

                <div class="mb-10">
                    <h2 class="text-sm font-black text-ideBlue uppercase tracking-widest mb-6 flex items-center gap-2">
                        <span class="w-8 h-[2px] bg-ideBlue"></span> Dados da Instituição
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-1">
                            <label for="nome" class="block text-sm font-bold text-gray-700">Nome Comercial da Farmácia</label>
                            <input id="nome" name="nome" type="text" value="<?php echo e(old('nome')); ?>" required placeholder="Ex: Farmácia Central"
                                class="w-full border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-ideBlue focus:border-ideBlue transition-all bg-gray-50 focus:bg-white border">
                        </div>
                        <div class="space-y-1">
                            <label for="numero_licenca" class="block text-sm font-bold text-gray-700">Nº de Alvará / Licença</label>
                            <input id="numero_licenca" name="numero_licenca" type="text" value="<?php echo e(old('numero_licenca')); ?>" required placeholder="000/MISAU/202X"
                                class="w-full border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-ideBlue focus:border-ideBlue transition-all bg-gray-50 focus:bg-white border">
                        </div>
                        <div class="space-y-1">
                            <label for="nuit" class="block text-sm font-bold text-gray-700">NUIT</label>
                            <input id="nuit" name="nuit" type="text" value="<?php echo e(old('nuit')); ?>" placeholder="Ex: 400123456"
                                class="w-full border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-ideBlue focus:border-ideBlue transition-all bg-gray-50 focus:bg-white border">
                        </div>
                        <div class="space-y-1">
                            <label for="telefone" class="block text-sm font-bold text-gray-700">Telefone de Contacto</label>
                            <input id="telefone" name="telefone" type="text" value="<?php echo e(old('telefone')); ?>" placeholder="+258 8X XXX XXXX"
                                class="w-full border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-ideBlue focus:border-ideBlue transition-all bg-gray-50 focus:bg-white border">
                        </div>
                        <div class="space-y-1">
                            <label for="horario_funcionamento" class="block text-sm font-bold text-gray-700">Horário de Atendimento</label>
                            <div class="relative">
                                <input id="horario_funcionamento" name="horario_funcionamento" type="text" value="<?php echo e(old('horario_funcionamento', '08:00 - 20:00')); ?>" required
                                    class="w-full border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-ideBlue focus:border-ideBlue transition-all bg-gray-50 focus:bg-white border">
                                <div class="mt-2 flex items-center gap-2">
                                    <input type="checkbox" id="atendimento_24h" name="atendimento_24h" value="1" <?php if(old('atendimento_24h')): echo 'checked'; endif; ?>
                                        class="h-5 w-5 text-ideBlue rounded-lg border-gray-300 focus:ring-ideBlue">
                                    <label for="atendimento_24h" class="text-sm font-medium text-gray-600 cursor-pointer">Unidade 24 Horas</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-10">
                    <h2 class="text-sm font-black text-ideBlue uppercase tracking-widest mb-6 flex items-center gap-2">
                        <span class="w-8 h-[2px] bg-ideBlue"></span> Documentos de Verificação
                    </h2>
                    <p class="mb-4 rounded-xl border border-blue-100 bg-blue-50 px-4 py-3 text-sm text-blue-800">
                        Formatos aceites para todos os documentos: <strong>PDF, JPG, JPEG, PNG e WEBP</strong>.
                        Tamanho máximo: <strong>8 MB por ficheiro</strong>.
                    </p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-1">
                            <label for="documento_alvara_licenca" class="block text-sm font-bold text-gray-700">Documento do Alvará/Licença</label>
                            <input id="documento_alvara_licenca" name="documento_alvara_licenca" type="file" required accept=".pdf,.jpg,.jpeg,.png,.webp"
                                class="w-full border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-ideBlue focus:border-ideBlue transition-all bg-gray-50 focus:bg-white border">
                            <p class="text-xs text-gray-500">Obrigatório para validação da licença.</p>
                        </div>
                        <div class="space-y-1">
                            <label for="documento_nuit" class="block text-sm font-bold text-gray-700">Comprovativo de NUIT</label>
                            <input id="documento_nuit" name="documento_nuit" type="file" required accept=".pdf,.jpg,.jpeg,.png,.webp"
                                class="w-full border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-ideBlue focus:border-ideBlue transition-all bg-gray-50 focus:bg-white border">
                            <p class="text-xs text-gray-500">Obrigatório para validação fiscal</p>
                        </div>
                        <div class="space-y-1">
                            <label for="documento_bi_responsavel" class="block text-sm font-bold text-gray-700">BI/Documento do responsável (opcional)</label>
                            <input id="documento_bi_responsavel" name="documento_bi_responsavel" type="file" accept=".pdf,.jpg,.jpeg,.png,.webp"
                                class="w-full border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-ideBlue focus:border-ideBlue transition-all bg-gray-50 focus:bg-white border">
                            <p class="text-xs text-gray-500">Opcional.</p>
                        </div>
                        <div class="space-y-1">
                            <label for="documento_comprovativo_endereco" class="block text-sm font-bold text-gray-700">Comprovativo de endereço (opcional)</label>
                            <input id="documento_comprovativo_endereco" name="documento_comprovativo_endereco" type="file" accept=".pdf,.jpg,.jpeg,.png,.webp"
                                class="w-full border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-ideBlue focus:border-ideBlue transition-all bg-gray-50 focus:bg-white border">
                            <p class="text-xs text-gray-500">Opcional.</p>
                        </div>
                    </div>
                </div>

                <div class="mb-10">
                    <h2 class="text-sm font-black text-ideBlue uppercase tracking-widest mb-6 flex items-center gap-2">
                        <span class="w-8 h-[2px] bg-ideBlue"></span> Localização Geográfica
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2 space-y-1">
                            <label for="endereco" class="block text-sm font-bold text-gray-700">Endereço Completo</label>
                            <input id="endereco" name="endereco" type="text" value="<?php echo e(old('endereco')); ?>" required placeholder="Av. Eduardo Mondlane, n-123"
                                class="w-full border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-ideBlue focus:border-ideBlue transition-all bg-gray-50 focus:bg-white border">
                        </div>
                        <div class="space-y-1">
                            <label for="cidade" class="block text-sm font-bold text-gray-700">Cidade</label>
                            <input id="cidade" name="cidade" type="text" value="<?php echo e(old('cidade')); ?>" required placeholder="Ex: Beira"
                                class="w-full border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-ideBlue focus:border-ideBlue transition-all bg-gray-50 focus:bg-white border">
                        </div>
                        <div class="space-y-1">
                            <label for="provincia" class="block text-sm font-bold text-gray-700">Província</label>
                            <input id="provincia" name="provincia" type="text" value="<?php echo e(old('provincia')); ?>" required placeholder="Ex: Sofala"
                                class="w-full border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-ideBlue focus:border-ideBlue transition-all bg-gray-50 focus:bg-white border">
                        </div>
                        <div class="space-y-1">
                            <label for="latitude" class="block text-sm font-bold text-gray-700">Latitude</label>
                            <input id="latitude" name="latitude" type="number" step="0.0000001" value="<?php echo e(old('latitude')); ?>" required placeholder="-19.83..."
                                class="w-full border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-ideBlue focus:border-ideBlue transition-all bg-gray-50 focus:bg-white border">
                        </div>
                        <div class="space-y-1">
                            <label for="longitude" class="block text-sm font-bold text-gray-700">Longitude</label>
                            <input id="longitude" name="longitude" type="number" step="0.0000001" value="<?php echo e(old('longitude')); ?>" required placeholder="34.83..."
                                class="w-full border-gray-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-ideBlue focus:border-ideBlue transition-all bg-gray-50 focus:bg-white border">
                        </div>
                    </div>
                </div>

                <div class="bg-blue-50 -mx-8 -mb-12 p-8 lg:p-12 mt-12 border-t border-blue-100 flex flex-col sm:flex-row items-center justify-between gap-6">
                    <div class="max-w-sm text-center sm:text-left">
                        <p class="text-xs text-[#F2A93B] leading-relaxed font-medium">
                            <i class="bi bi-shield-check mr-1"></i> A senha será gerada automaticamente e enviada para o seu email. No primeiro acesso, será solicitada a troca por uma senha pessoal.
                        </p>
                    </div>
                    <div class="flex items-center gap-4 w-full sm:w-auto">
                        <a href="<?php echo e(route('login')); ?>" class="text-gray-500 font-bold text-sm hover:text-gray-700 transition">Já tenho conta</a>
                        <button type="submit"
                            class="flex-1 sm:flex-none bg-ideBlue hover:bg-ideBlueDark text-white font-black px-8 py-4 rounded-2xl shadow-lg shadow-blue-200 transition-all transform hover:-translate-y-1 active:scale-95">
                            Concluir Cadastro
                        </button>
                    </div>
                </div>
            </form>
        </section>
        
        <p class="text-center mt-8 text-gray-400 text-sm italic">
            &copy; <?php echo e(date('Y')); ?> IdeFarm - Todos os direitos reservados.
        </p>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    const horarioInput = document.getElementById('horario_funcionamento');
    const atendimento24hInput = document.getElementById('atendimento_24h');

    atendimento24hInput?.addEventListener('change', () => {
        if (!horarioInput) return;
        if (atendimento24hInput.checked) {
            horarioInput.value = '24h';
            horarioInput.readOnly = true;
            horarioInput.classList.add('bg-gray-200', 'cursor-not-allowed');
        } else {
            horarioInput.readOnly = false;
            horarioInput.classList.remove('bg-gray-200', 'cursor-not-allowed');
            if (horarioInput.value.trim().toLowerCase() === '24h') {
                horarioInput.value = '08:00 - 20:00';
            }
        }
    });

    if (atendimento24hInput?.checked && horarioInput) {
        horarioInput.value = '24h';
        horarioInput.readOnly = true;
        horarioInput.classList.add('bg-gray-200', 'cursor-not-allowed');
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\auth\register-pharmacy.blade.php ENDPATH**/ ?>