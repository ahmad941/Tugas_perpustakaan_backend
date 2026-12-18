
<?php $__env->startSection('title', 'Laporan'); ?>
<?php $__env->startSection('content'); ?>
    <div class="page-heading"><div><span class="eyebrow">Ringkasan perpustakaan</span><h1>Laporan</h1><p>Angka berikut diringkas dari data koleksi dan transaksi yang tersimpan.</p></div></div>
    <section class="stats-grid" aria-label="Laporan perpustakaan">
        <div class="stat-card"><span class="stat-mark">B</span><div class="stat-label">Total buku</div><div class="stat-number"><?php echo e(number_format($stats['books'])); ?></div></div>
        <div class="stat-card"><span class="stat-mark">K</span><div class="stat-label">Total kategori</div><div class="stat-number"><?php echo e(number_format($stats['categories'])); ?></div></div>
        <div class="stat-card"><span class="stat-mark">U</span><div class="stat-label">Total pengguna</div><div class="stat-number"><?php echo e(number_format($stats['users'])); ?></div></div>
        <div class="stat-card"><span class="stat-mark">P</span><div class="stat-label">Total peminjaman</div><div class="stat-number"><?php echo e(number_format($stats['borrowings'])); ?></div></div>
        <div class="stat-card"><span class="stat-mark">K</span><div class="stat-label">Total pengembalian</div><div class="stat-number"><?php echo e(number_format($stats['returns'])); ?></div></div>
        <div class="stat-card"><span class="stat-mark">A</span><div class="stat-label">Sedang dipinjam</div><div class="stat-number"><?php echo e(number_format($stats['active'])); ?></div></div>
        <div class="stat-card"><span class="stat-mark">D</span><div class="stat-label">Total denda</div><div class="stat-number">Rp<?php echo e(number_format($stats['fines'], 0, ',', '.')); ?></div></div>
        <div class="stat-card"><span class="stat-mark">T</span><div class="stat-label">Kunjungan Buku Tamu</div><div class="stat-number"><?php echo e(number_format($stats['visits'])); ?></div></div>
        <div class="stat-card"><span class="stat-mark">R</span><div class="stat-label">Rating dan komentar</div><div class="stat-number"><?php echo e(number_format($stats['reviews'])); ?></div></div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/admin/reports/index.blade.php ENDPATH**/ ?>