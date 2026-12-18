
<?php $__env->startSection('title', 'Pengelolaan Buku'); ?>
<?php $__env->startSection('content'); ?>
    <div class="page-heading">
        <div><span class="eyebrow">Area pengelolaan</span><h1>Pengelolaan Buku</h1><p>Tambah, ubah, dan kelola koleksi perpustakaan.</p></div>
        <div class="inline-actions"><a class="button button-light" href="<?php echo e(route('books.index')); ?>">Lihat katalog</a><a class="button button-gold" href="<?php echo e(route('books.create')); ?>">+ Tambah Buku</a></div>
    </div>
    <section class="panel">
        <div class="panel-header"><div><h2 class="section-title">Koleksi Buku</h2><p class="section-subtitle"><?php echo e($books->total()); ?> judul</p></div></div>
        <div class="panel-body">
            <div class="table-scroll"><table class="data-table">
                <thead><tr><th>Judul</th><th>Kategori</th><th>Stok</th><th>Aksi pengelolaan</th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><a class="cell-title" href="<?php echo e(route('books.show', $book)); ?>"><?php echo e($book->judul); ?></a><span class="cell-meta"><?php echo e($book->penulis); ?></span></td>
                            <td><?php echo e($book->category?->nama_category ?? '—'); ?></td>
                            <td><?php echo e($book->stok); ?></td>
                            <td><div class="inline-actions"><a class="button button-light button-small" href="<?php echo e(route('books.edit', $book)); ?>">Edit</a><form method="POST" action="<?php echo e(route('books.destroy', $book)); ?>" onsubmit="return confirm('Hapus buku ini?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="button button-danger button-small" type="submit">Hapus</button></form></div></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="4"><div class="empty-state"><strong>Belum ada koleksi</strong>Buku yang dikelola akan tampil di sini.</div></td></tr>
                    <?php endif; ?>
                </tbody>
            </table></div>
            <?php if($books->hasPages()): ?><div class="pagination-wrap"><?php echo e($books->links()); ?></div><?php endif; ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/books/manage.blade.php ENDPATH**/ ?>