
<?php $__env->startSection('title', 'Edit Buku'); ?>
<?php $__env->startSection('content'); ?>
    <div class="page-heading"><div><span class="eyebrow">Katalog perpustakaan</span><h1>Edit Buku</h1><p>Perbarui informasi <?php echo e($book->judul); ?>.</p></div></div>
    <section class="panel form-panel"><form method="POST" action="<?php echo e(route('books.update', $book)); ?>" enctype="multipart/form-data"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?> <?php echo $__env->make('books._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></form></section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/books/edit.blade.php ENDPATH**/ ?>