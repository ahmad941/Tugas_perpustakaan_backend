
<?php $__env->startSection('title', 'Detail Mahasiswa'); ?>
<?php $__env->startSection('content'); ?>
    <?php
        $studentName = $mahasiswa->nama ?: $mahasiswa->user?->nama ?: 'Mahasiswa';
        $nameParts = preg_split('/\s+/u', trim($studentName), -1, PREG_SPLIT_NO_EMPTY);
        $initials = mb_strtoupper(mb_substr($nameParts[0] ?? 'M', 0, 1).(count($nameParts) > 1 ? mb_substr($nameParts[count($nameParts) - 1], 0, 1) : ''));
    ?>
    <div class="page-heading student-detail-heading"><div class="student-detail-identity"><?php echo $__env->make('mahasiswa.partials.avatar', ['student' => $mahasiswa, 'initials' => $initials, 'sizeClass' => 'student-avatar-large'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><span><span class="eyebrow">Komunitas kampus</span><h1><?php echo e($studentName); ?></h1><p>Profil anggota perpustakaan.</p></span></div><a class="button button-light" href="<?php echo e(route('mahasiswa.index')); ?>">Kembali ke Mahasiswa</a></div>
    <section class="panel form-panel"><div class="detail-grid">
        <div class="detail-item"><div class="detail-label">NIM</div><div class="detail-value"><?php echo e($mahasiswa->NIM); ?></div></div><div class="detail-item"><div class="detail-label">Program studi</div><div class="detail-value"><?php echo e($mahasiswa->prodi); ?></div></div>
        <div class="detail-item"><div class="detail-label">Angkatan</div><div class="detail-value"><?php echo e($mahasiswa->angkatan); ?></div></div><div class="detail-item"><div class="detail-label">Status</div><div class="detail-value"><?php echo e(ucfirst($mahasiswa->status)); ?></div></div>
        <div class="detail-item"><div class="detail-label">Email akun</div><div class="detail-value"><?php echo e($mahasiswa->user?->email ?: '—'); ?></div></div>
    </div><div class="detail-actions"><a class="button button-gold" href="<?php echo e(route('mahasiswa.edit', $mahasiswa)); ?>">Edit Mahasiswa</a></div></section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/mahasiswa/show.blade.php ENDPATH**/ ?>