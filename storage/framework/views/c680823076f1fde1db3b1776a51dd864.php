
<?php $__env->startSection('title', 'Detail Dosen'); ?>
<?php $__env->startSection('content'); ?>
    <div class="page-heading lecturer-detail-heading"><div class="lecturer-detail-identity"><?php echo $__env->make('dosen.partials.avatar', ['lecturer' => $dosen, 'sizeClass' => 'lecturer-avatar-large'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><span><span class="eyebrow">Komunitas kampus</span><h1><?php echo e($dosen->nama); ?></h1><p>Profil dosen kampus.</p></span></div><a class="button button-light" href="<?php echo e(route('dosen.index')); ?>">Kembali ke Dosen</a></div>
    <section class="panel form-panel"><div class="detail-grid">
        <div class="detail-item"><div class="detail-label">NIDN</div><div class="detail-value"><?php echo e($dosen->NIDN); ?></div></div><div class="detail-item"><div class="detail-label">Program studi / keahlian</div><div class="detail-value"><?php echo e($dosen->prodi); ?></div></div>
        <div class="detail-item"><div class="detail-label">Status</div><div class="detail-value"><?php echo e(ucfirst($dosen->status)); ?></div></div><div class="detail-item"><div class="detail-label">Email akun</div><div class="detail-value"><?php echo e($dosen->user?->email ?: '—'); ?></div></div>
    </div><div class="detail-actions"><a class="button button-gold" href="<?php echo e(route('dosen.edit', $dosen)); ?>">Edit Dosen</a></div></section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/dosen/show.blade.php ENDPATH**/ ?>