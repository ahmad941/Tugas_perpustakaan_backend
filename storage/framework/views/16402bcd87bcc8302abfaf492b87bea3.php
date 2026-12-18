
<?php $__env->startSection('title', 'Rating dan Komentar'); ?>
<?php $__env->startSection('content'); ?>
    <div class="page-heading"><div><span class="eyebrow">Moderasi katalog</span><h1>Rating dan Komentar</h1><p>Semua ulasan yang tersimpan. Komentar tersembunyi tidak tampil pada katalog pengguna.</p></div></div>
    <section class="panel"><div class="panel-header"><div><h2 class="section-title">Ulasan buku</h2><p class="section-subtitle"><?php echo e($reviews->total()); ?> ulasan</p></div></div>
        <div class="panel-body"><div class="table-scroll"><table class="data-table"><thead><tr><th>Buku</th><th>Pengguna</th><th>Rating</th><th>Komentar</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
            <?php $__empty_1 = true; $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr><td><?php echo e($review->book?->judul ?? 'Buku tidak tersedia'); ?></td><td><?php echo e($review->user?->nama ?? 'Pengguna'); ?></td><td><?php echo e(str_repeat('★', $review->rating)); ?><?php echo e(str_repeat('☆', 5 - $review->rating)); ?></td><td><?php echo e($review->komentar ?: '—'); ?></td><td><?php echo e($review->is_hidden ? 'Disembunyikan' : 'Ditampilkan'); ?></td><td><form method="POST" action="<?php echo e(route('admin.reviews.visibility', $review)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><button class="button button-light button-small" type="submit"><?php echo e($review->is_hidden ? 'Tampilkan' : 'Sembunyikan'); ?></button></form></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="6"><div class="empty-state"><strong>Belum ada rating atau komentar</strong>Ulasan yang dikirim pengguna akan tampil di sini.</div></td></tr><?php endif; ?>
        </tbody></table></div><?php if($reviews->hasPages()): ?><div class="pagination-wrap"><?php echo e($reviews->links()); ?></div><?php endif; ?></div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/admin/reviews/index.blade.php ENDPATH**/ ?>