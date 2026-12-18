
<?php $__env->startSection('title', 'Pengembalian Buku'); ?>
<?php $__env->startSection('content'); ?>
    <div class="page-heading">
        <div>
            <span class="eyebrow">Sirkulasi koleksi</span>
            <h1>Pengembalian Buku</h1>
            <p><?php echo e(auth()->user()->role === 'admin' ? 'Pantau status pengembalian dan denda keterlambatan.' : 'Pantau buku yang masih dipinjam dan riwayat pengembalian Anda.'); ?></p>
        </div>
        <a class="button button-light" href="<?php echo e(auth()->user()->role === 'admin' ? route('borrowings.index') : route('user.borrowings')); ?>">Kembali ke Peminjaman</a>
    </div>
    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 class="section-title"><?php echo e(auth()->user()->role === 'admin' ? 'Daftar pengembalian' : 'Peminjaman dan pengembalian'); ?></h2>
                <p class="section-subtitle"><?php echo e($borrowings->total()); ?> transaksi</p>
            </div>
        </div>
        <div class="panel-body">
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <?php if(auth()->user()->role === 'admin'): ?>
                                <th>Peminjam</th>
                            <?php endif; ?>
                            <th>Buku</th>
                            <th>Tanggal pinjam</th>
                            <th>Jatuh tempo</th>
                            <th>Status</th>
                            <th>Denda</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $borrowings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $borrowing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php ($status = $borrowing->displayStatus()); ?>
                            <tr>
                                <?php if(auth()->user()->role === 'admin'): ?>
                                    <td>
                                        <a class="cell-title" href="<?php echo e(route('borrowings.show', $borrowing)); ?>"><?php echo e($borrowing->user?->nama ?? '—'); ?></a>
                                        <span class="cell-meta"><?php echo e($borrowing->user?->email); ?></span>
                                    </td>
                                <?php endif; ?>
                                <td>
                                    <?php $__currentLoopData = $borrowing->details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span class="cell-title"><?php echo e($detail->book?->judul ?? 'Buku tidak tersedia'); ?></span>
                                        <span class="cell-meta"><?php echo e($detail->jumlah); ?> eksemplar · <?php echo e(ucfirst($detail->status)); ?></span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </td>
                                <td><?php echo e($borrowing->tanggal_pinjam?->format('d M Y') ?? '—'); ?></td>
                                <td><?php echo e($borrowing->tanggal_kembali?->format('d M Y') ?? '—'); ?></td>
                                <td><span class="badge <?php echo e($status === 'dikembalikan' ? 'badge-green' : ($status === 'terlambat' ? 'badge-red' : 'badge-gold')); ?>"><?php echo e(ucfirst($status)); ?></span></td>
                                <td>Rp<?php echo e(number_format($borrowing->fineAmount(), 0, ',', '.')); ?><span class="cell-meta"><?php echo e($borrowing->lateDays()); ?> hari terlambat × Rp1.000</span></td>
                                <td>
                                    <?php if(auth()->user()->role === 'admin'): ?>
                                        <div class="inline-actions">
                                            <a class="button button-light button-small" href="<?php echo e(route('borrowings.show', $borrowing)); ?>">Detail</a>
                                            <a class="button button-light button-small" href="<?php echo e(route('borrowings.edit', $borrowing)); ?>">Proses</a>
                                        </div>
                                    <?php else: ?>
                                        <?php if($status !== 'dikembalikan'): ?>
                                            <form method="POST" action="<?php echo e(route('borrowings.return', $borrowing)); ?>" onsubmit="return confirm('Kembalikan buku ini?')">
                                                <?php echo csrf_field(); ?>
                                                <button class="button button-gold button-small" type="submit">Kembalikan Buku</button>
                                            </form>
                                        <?php else: ?>
                                            <span class="cell-meta">Selesai dikembalikan</span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="<?php echo e(auth()->user()->role === 'admin' ? 7 : 6); ?>">
                                    <div class="empty-state">
                                        <strong><?php echo e(auth()->user()->role === 'admin' ? 'Belum ada transaksi pengembalian' : 'Tidak ada buku yang perlu dikembalikan'); ?></strong>
                                        <?php echo e(auth()->user()->role === 'admin' ? 'Data peminjaman akan tampil di sini.' : 'Buku aktif yang Anda pinjam akan tampil di sini.'); ?>

                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php if($borrowings->hasPages()): ?>
                <div class="pagination-wrap"><span><?php echo e($borrowings->total()); ?> transaksi</span><?php echo e($borrowings->links()); ?></div>
            <?php endif; ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/borrowings/returns.blade.php ENDPATH**/ ?>