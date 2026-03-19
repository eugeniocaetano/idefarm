

<?php $__env->startSection('title', 'IdeFarm | Cadastro Paciente'); ?>
<?php $__env->startSection('hide_footer', '1'); ?>
<?php $__env->startSection('basic_footer', '1'); ?>

<?php $__env->startSection('content'); ?>
<section class="card-pro p-6 lg:p-12" data-aos="fade-up">
    <div class="flex flex-wrap justify-between items-center mb-6 gap-2">
        <div>
            <h1 class="text-2xl font-extrabold mb-1">Cadastro de Paciente</h1>
            <p class="text-gray-400 mb-0">Crie seu acesso para buscar fármacos próximos.</p>
        </div>
        <span class="bg-yellow-400 text-yellow-900 font-semibold px-3 py-1 rounded">Paciente</span>
    </div>

    <form method="POST" action="<?php echo e(route('register.patient.submit')); ?>" class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <?php echo csrf_field(); ?>

        <div>
            <label for="name" class="block font-semibold mb-1">Nome completo</label>
            <input id="name" name="name" type="text" value="<?php echo e(old('name')); ?>" required
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
        </div>

        <div>
            <label for="phone" class="block font-semibold mb-1">Telefone</label>
            <input id="phone" name="phone" type="text" value="<?php echo e(old('phone')); ?>"
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
        </div>

        <div class="md:col-span-2">
            <label for="email" class="block font-semibold mb-1">Email</label>
            <input id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" required
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
        </div>

        <div class="md:col-span-2">
            <label for="address" class="block font-semibold mb-1">Endereço</label>
            <input id="address" name="address" type="text" value="<?php echo e(old('address')); ?>" required
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
        </div>

        <div>
            <label for="password" class="block font-semibold mb-1">Senha</label>
            <input id="password" name="password" type="password" required
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
        </div>

        <div>
            <label for="password_confirmation" class="block font-semibold mb-1">Confirmar senha</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
        </div>

        <div class="md:col-span-2 flex flex-wrap gap-2 mt-2">
            <button type="submit"
                class="bg-blue-800 hover:bg-blue-900 text-white font-semibold px-4 py-2 rounded-md transition">
                Criar conta de paciente
            </button>
            <a href="<?php echo e(route('login')); ?>"
                class="border border-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-100 transition">
                Ja tenho conta
            </a>
           
        </div>
    </form>
</section>
<?php $__env->stopSection(); ?>





<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\auth\register-patient.blade.php ENDPATH**/ ?>