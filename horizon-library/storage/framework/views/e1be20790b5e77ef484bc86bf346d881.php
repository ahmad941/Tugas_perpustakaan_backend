
<?php $__env->startSection('title', 'Data Pengguna'); ?>
<?php $__env->startSection('content'); ?>
    <div class="page-heading"><div><span class="eyebrow">Administrasi akun</span><h1>Data Pengguna</h1><p>Kelola profil pengguna berdasarkan kelompok akun yang sudah tersedia.</p></div></div>
    <section class="stats-grid">
        <a class="stat-card" href="<?php echo e(route('mahasiswa.index')); ?>"><span class="stat-mark">M</span><div class="stat-label">Mahasiswa</div><div class="stat-number"><?php echo e(number_format($memberCount)); ?></div><span class="text-link">Kelola mahasiswa</span></a>
        <a class="stat-card" href="<?php echo e(route('dosen.index')); ?>"><span class="stat-mark">D</span><div class="stat-label">Dosen</div><div class="stat-number"><?php echo e(number_format($lecturerCount)); ?></div><span class="text-link">Kelola dosen</span></a>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/admin/users/index.blade.php ENDPATH**/ ?>