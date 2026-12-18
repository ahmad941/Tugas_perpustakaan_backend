
<?php $__env->startSection('title', 'Detail Peminjaman'); ?>
<?php $__env->startSection('content'); ?>
    <div class="page-heading"><div><span class="eyebrow">Sirkulasi koleksi</span><h1>Detail Peminjaman</h1><p>Transaksi #<?php echo e($borrowing->id_borrowing); ?></p></div><a class="button button-light" href="<?php echo e(route('borrowings.index')); ?>">Kembali ke Peminjaman</a></div>
    <section class="panel form-panel"><div class="detail-grid">
        <div class="detail-item"><div class="detail-label">Peminjam</div><div class="detail-value"><?php echo e($borrowing->user?->nama ?? '—'); ?></div></div><div class="detail-item"><div class="detail-label">Status</div><div class="detail-value"><?php echo e(ucfirst($borrowing->displayStatus())); ?></div></div>
        <div class="detail-item"><div class="detail-label">Tanggal pinjam</div><div class="detail-value"><?php echo e($borrowing->tanggal_pinjam?->format('d M Y') ?? '—'); ?></div></div><div class="detail-item"><div class="detail-label">Jatuh tempo</div><div class="detail-value"><?php echo e($borrowing->tanggal_kembali?->format('d M Y') ?? '—'); ?></div></div>
        <div class="detail-item"><div class="detail-label">Tanggal dikembalikan</div><div class="detail-value"><?php echo e($borrowing->returned_at?->format('d M Y') ?? 'Belum dikembalikan'); ?></div></div><div class="detail-item"><div class="detail-label">Denda</div><div class="detail-value">Rp<?php echo e(number_format($borrowing->fineAmount(), 0, ',', '.')); ?> (<?php echo e($borrowing->lateDays()); ?> hari)</div></div>
    </div>
    <div style="margin-top:22px"><h2 class="section-title">Buku yang dipinjam</h2><div class="table-scroll"><table class="data-table"><thead><tr><th>Buku</th><th>Penulis</th><th>Jumlah</th><th>Status item</th></tr></thead><tbody><?php $__empty_1 = true; $__currentLoopData = $borrowing->details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><tr><td><?php echo e($detail->book?->judul ?? 'Buku tidak tersedia'); ?></td><td><?php echo e($detail->book?->penulis ?? '—'); ?></td><td><?php echo e($detail->jumlah); ?></td><td><?php echo e(ucfirst($detail->status)); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="4">Tidak ada rincian buku.</td></tr><?php endif; ?></tbody></table></div></div>
    <div class="detail-actions">
        <?php if(auth()->user()->role === 'admin'): ?>
            <a class="button button-gold" href="<?php echo e(route('borrowings.edit', $borrowing)); ?>">Perbarui Status</a>
            <form method="POST" action="<?php echo e(route('borrowings.destroy', $borrowing)); ?>" onsubmit="return confirm('Hapus transaksi peminjaman ini?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="button button-danger" type="submit">Hapus Peminjaman</button></form>
        <?php elseif($borrowing->returned_at === null && $borrowing->status !== 'dikembalikan'): ?>
            <form method="POST" action="<?php echo e(route('borrowings.return', $borrowing)); ?>" onsubmit="return confirm('Kembalikan buku ini?')"><?php echo csrf_field(); ?><button class="button button-gold" type="submit">Kembalikan Buku</button></form>
        <?php endif; ?>
    </div></section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/borrowings/show.blade.php ENDPATH**/ ?>