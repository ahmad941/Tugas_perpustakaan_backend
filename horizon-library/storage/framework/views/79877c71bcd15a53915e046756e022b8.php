

<?php $__env->startSection('title', 'Peminjaman'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-heading">
        <div>
            <span class="eyebrow">Riwayat peminjaman</span>
            <h1>Peminjaman</h1>
        </div>
    </div>

    <section class="panel">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Tanggal pinjam</th>
                        <th>Jatuh tempo</th>
                        <th>Status</th>
                        <th>Pengembalian</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $borrowings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $borrowing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <a class="cell-title" href="<?php echo e(route('books.show', $borrowing->details->first()?->book)); ?>">
                                    <?php echo e($borrowing->details->pluck('book.judul')->filter()->join(', ') ?: 'Judul buku tidak tersedia'); ?>

                                </a>
                                <span class="cell-meta"><?php echo e($borrowing->details->sum('jumlah')); ?> item</span>
                            </td>
                            <td><?php echo e($borrowing->tanggal_pinjam?->format('d M Y') ?? '-'); ?></td>
                            <td><?php echo e($borrowing->tanggal_kembali?->format('d M Y') ?? '-'); ?></td>
                            <td>
                                <span class="badge <?php echo e($borrowing->displayStatus() === 'dikembalikan' ? 'badge-green' : ($borrowing->displayStatus() === 'terlambat' ? 'badge-red' : 'badge-gold')); ?>">
                                    <?php echo e(ucfirst($borrowing->displayStatus())); ?>

                                </span>
                            </td>
                            <td><?php echo e($borrowing->returned_at?->format('d M Y') ?? '-'); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <strong>Belum ada peminjaman</strong>
                                    Anda belum memiliki riwayat peminjaman saat ini.
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/user/borrowings.blade.php ENDPATH**/ ?>