<?php if($paginator->hasPages()): ?>
    <nav role="navigation" aria-label="Paginação" class="flex items-center justify-between gap-3 whitespace-nowrap">
        <p class="text-sm text-gray-600">
            Página <span class="font-semibold"><?php echo e($paginator->currentPage()); ?></span> de <span class="font-semibold"><?php echo e($paginator->lastPage()); ?></span>
        </p>

        <div class="inline-flex items-center gap-1">
            <?php if($paginator->onFirstPage()): ?>
                <span class="px-3 py-1.5 rounded-md border border-gray-200 text-gray-400 text-sm cursor-not-allowed">Anterior</span>
            <?php else: ?>
                <a href="<?php echo e($paginator->previousPageUrl()); ?>" class="js-admin-paginator-link px-3 py-1.5 rounded-md border border-gray-300 text-gray-700 text-sm hover:bg-gray-50">Anterior</a>
            <?php endif; ?>

            <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(is_string($element)): ?>
                    <span class="px-2 py-1 text-gray-400 text-sm"><?php echo e($element); ?></span>
                <?php endif; ?>

                <?php if(is_array($element)): ?>
                    <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($page == $paginator->currentPage()): ?>
                            <span aria-current="page" class="px-3 py-1.5 rounded-md bg-ideBlueDark text-white text-sm"><?php echo e($page); ?></span>
                        <?php else: ?>
                            <a href="<?php echo e($url); ?>" class="js-admin-paginator-link px-3 py-1.5 rounded-md border border-gray-300 text-gray-700 text-sm hover:bg-gray-50"><?php echo e($page); ?></a>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php if($paginator->hasMorePages()): ?>
                <a href="<?php echo e($paginator->nextPageUrl()); ?>" class="js-admin-paginator-link px-3 py-1.5 rounded-md border border-gray-300 text-gray-700 text-sm hover:bg-gray-50">Próxima</a>
            <?php else: ?>
                <span class="px-3 py-1.5 rounded-md border border-gray-200 text-gray-400 text-sm cursor-not-allowed">Próxima</span>
            <?php endif; ?>
        </div>
    </nav>
<?php endif; ?>
<?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views/vendor/pagination/idefarm-pt.blade.php ENDPATH**/ ?>