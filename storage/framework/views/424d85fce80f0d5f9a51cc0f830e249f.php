
<?php $__env->startSection('title', 'Denda'); ?>
<?php $__env->startSection('content'); ?>
    <div class="page-heading"><div><span class="eyebrow">Sirkulasi koleksi</span><h1>Denda</h1><p>Denda dihitung dari keterlambatan berdasarkan tanggal pinjam dan pengembalian yang tersimpan.</p></div></div>
    <section class="stats-grid"><div class="stat-card"><span class="stat-mark">D</span><div class="stat-label">Total denda tercatat</div><div class="stat-number">Rp<?php echo e(number_format($fineTotal, 0, ',', '.')); ?></div></div></section>
    <section class="panel"><div class="panel-header"><div><h2 class="section-title">Peminjaman dengan denda</h2><p class="section-subtitle"><?php echo e($borrowings->count()); ?> transaksi</p></div></div>
        <div class="panel-body"><div class="table-scroll"><table class="data-table"><thead><tr><th>Peminjam</th><th>Buku</th><th>Jatuh tempo</th><th>Hari terlambat</th><th>Jumlah</th><th>Status</th></tr></thead><tbody>
            <?php $__empty_1 = true; $__currentLoopData = $borrowings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $borrowing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr><td><?php echo e($borrowing->user?->nama ?? '—'); ?></td><td><?php echo e($borrowing->details->pluck('book.judul')->filter()->join(', ') ?: '—'); ?></td><td><?php echo e($borrowing->tanggal_kembali?->format('d M Y') ?? '—'); ?></td><td><?php echo e($borrowing->lateDays()); ?></td><td>Rp<?php echo e(number_format($borrowing->fineAmount(), 0, ',', '.')); ?></td><td><?php echo e(ucfirst($borrowing->displayStatus())); ?></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="6"><div class="empty-state"><strong>Tidak ada denda</strong>Denda keterlambatan akan tampil di sini.</div></td></tr><?php endif; ?>
        </tbody></table></div></div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/admin/fines/index.blade.php ENDPATH**/ ?>