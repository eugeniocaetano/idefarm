

<?php $__env->startSection('title', 'IdeFarm | Cadastro Farmácia'); ?>
<?php $__env->startSection('hide_footer', '1'); ?>
<?php $__env->startSection('basic_footer', '1'); ?>
<?php $__env->startSection('hide_guest_login_button', '1'); ?>

<?php $__env->startSection('content'); ?>
<section class="card-pro p-6 lg:p-12" data-aos="fade-up">
    <div class="flex flex-wrap justify-between items-center mb-6 gap-2">
        <div>
            <h1 class="text-2xl font-extrabold mb-1">Cadastro de Farmácia</h1>
            <p class="text-gray-500 mb-0">Registre sua farmácia para aparecer nas buscas dos pacientes.</p>
        </div>
        <span class="bg-ideBlue text-white font-semibold px-3 py-1 rounded">Farmácia</span>
    </div>

    <form method="POST" action="<?php echo e(route('register.pharmacy.submit')); ?>" class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <?php echo csrf_field(); ?>

        <div>
            <label for="name" class="block font-semibold mb-1">Responsável (usuário)</label>
            <input id="name" name="name" type="text" value="<?php echo e(old('name')); ?>" required
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
        </div>

        <div>
            <label for="email" class="block font-semibold mb-1">Email (acesso e contacto da farmácia)</label>
            <input id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" required
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
        </div>

        <div>
            <label for="nome" class="block font-semibold mb-1">Nome da farmácia</label>
            <input id="nome" name="nome" type="text" value="<?php echo e(old('nome')); ?>" required
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
        </div>

        <div>
            <label for="numero_licenca" class="block font-semibold mb-1">Número de licença</label>
            <input id="numero_licenca" name="numero_licenca" type="text" value="<?php echo e(old('numero_licenca')); ?>" required
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
        </div>

        <div>
            <label for="telefone" class="block font-semibold mb-1">Telefone</label>
            <input id="telefone" name="telefone" type="text" value="<?php echo e(old('telefone')); ?>"
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
        </div>

        <div class="md:col-span-2">
            <label for="endereco" class="block font-semibold mb-1">Endereço</label>
            <input id="endereco" name="endereco" type="text" value="<?php echo e(old('endereco')); ?>" required
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
        </div>

        <div>
            <label for="cidade" class="block font-semibold mb-1">Cidade</label>
            <input id="cidade" name="cidade" type="text" value="<?php echo e(old('cidade')); ?>" required
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
        </div>

        <div>
            <label for="provincia" class="block font-semibold mb-1">Província</label>
            <input id="provincia" name="provincia" type="text" value="<?php echo e(old('provincia')); ?>" required
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
        </div>

        <div>
            <label for="latitude" class="block font-semibold mb-1">Latitude</label>
            <input id="latitude" name="latitude" type="number" step="0.0000001" value="<?php echo e(old('latitude')); ?>" required
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
        </div>

        <div>
            <label for="longitude" class="block font-semibold mb-1">Longitude</label>
            <input id="longitude" name="longitude" type="number" step="0.0000001" value="<?php echo e(old('longitude')); ?>" required
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
        </div>

        <div>
            <label for="horario_funcionamento" class="block font-semibold mb-1">Horário de funcionamento</label>
            <input id="horario_funcionamento" name="horario_funcionamento" type="text" value="<?php echo e(old('horario_funcionamento', '08:00 - 20:00')); ?>" required
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
            <label class="mt-2 inline-flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" id="atendimento_24h" name="atendimento_24h" value="1" <?php if(old('atendimento_24h')): echo 'checked'; endif; ?>
                    class="h-4 w-4 text-ideBlue rounded border-gray-300">
                Atendimento 24h (dia todo)
            </label>
        </div>

        <div class="md:col-span-2">
            <p class="text-sm text-gray-600 rounded-md border border-gray-200 bg-gray-50 px-3 py-2">
                A senha será gerada automaticamente pelo sistema e exibida após o cadastro.
                No primeiro login, será obrigatório alterar a senha.
            </p>
        </div>
        <div class="md:col-span-2 flex flex-wrap gap-2 mt-2">
            <button type="submit"
                class="bg-ideBlue hover:bg-ideBlueDark text-white font-semibold px-4 py-2 rounded-md transition">
                Cadastrar farmácia
            </button>
            <a href="<?php echo e(route('login')); ?>"
                class="border border-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-100 transition">
                Ja tenho conta
            </a>
        </div>
    </form>
</section>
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
        } else {
            horarioInput.readOnly = false;
            if (horarioInput.value.trim().toLowerCase() === '24h') {
                horarioInput.value = '08:00 - 20:00';
            }
        }
    });

    if (atendimento24hInput?.checked && horarioInput) {
        horarioInput.value = '24h';
        horarioInput.readOnly = true;
    }
</script>
<?php $__env->stopPush(); ?>





<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\auth\register-pharmacy.blade.php ENDPATH**/ ?>