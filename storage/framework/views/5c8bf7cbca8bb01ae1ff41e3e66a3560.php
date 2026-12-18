
<?php $__env->startSection('title', 'Kategori'); ?>
<?php $__env->startSection('content'); ?>
    <div class="page-heading"><div><span class="eyebrow">Susunan koleksi</span><h1>Kategori</h1><p>Kelompokkan koleksi agar mudah ditemukan.</p></div><a class="button button-gold" href="<?php echo e(route('categories.create')); ?>">+ Tambah Kategori</a></div>
    <section class="panel"><div class="panel-header"><div><h2 class="section-title">Daftar kategori</h2><p class="section-subtitle"><?php echo e($categories->total()); ?> kategori koleksi</p></div></div>
        <div class="panel-body"><div class="table-scroll"><table class="data-table"><thead><tr><th>Kategori</th><th>Deskripsi</th><th>Jumlah buku</th><th>Aksi</th></tr></thead><tbody>
            <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr><td><a class="cell-title" href="<?php echo e(route('categories.show', $category)); ?>"><?php echo e($category->nama_category); ?></a></td><td><?php echo e(\Illuminate\Support\Str::limit($category->deskripsi ?: '—', 85)); ?></td><td><span class="badge badge-gold"><?php echo e($category->books_count); ?> buku</span></td><td><div class="inline-actions"><a class="button button-light button-small" href="<?php echo e(route('categories.show', $category)); ?>">Detail</a><a class="button button-light button-small" href="<?php echo e(route('categories.edit', $category)); ?>">Edit</a><form method="POST" action="<?php echo e(route('categories.destroy', $category)); ?>" onsubmit="return confirm('Hapus kategori ini?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="button button-danger button-small" type="submit">Hapus</button></form></div></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="4"><div class="empty-state"><strong>Belum ada kategori</strong>Buat kategori untuk mengorganisasi katalog buku.</div></td></tr>
            <?php endif; ?>
        </tbody></table></div><?php if($categories->hasPages()): ?><div class="pagination-wrap"><span><?php echo e($categories->total()); ?> kategori</span><?php echo e($categories->links()); ?></div><?php endif; ?></div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/categories/index.blade.php ENDPATH**/ ?>