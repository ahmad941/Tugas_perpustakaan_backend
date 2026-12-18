

<?php $__env->startSection('title', 'Denda'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-heading">
        <div>
            <span class="eyebrow">Informasi denda</span>
            <h1>Denda</h1>
        </div>
    </div>

    <section class="panel">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Jumlah denda</th>
                        <th>Alasan</th>
                        <th>Status pembayaran</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $borrowings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php $borrowing = $entry['borrowing']; ?>
                        <tr>
                            <td>
                                <a class="cell-title" href="<?php echo e(route('books.show', $borrowing->details->first()?->book)); ?>">
                                    <?php echo e($borrowing->details->pluck('book.judul')->filter()->join(', ') ?: 'Judul buku tidak tersedia'); ?>

                                </a>
                                <span class="cell-meta"><?php echo e($borrowing->tanggal_kembali?->format('d M Y') ?? '-'); ?></span>
                            </td>
                            <td>Rp<?php echo e(number_format($entry['amount'], 0, ',', '.')); ?></td>
                            <td><?php echo e($entry['reason']); ?></td>
                            <td>
                                <span class="badge <?php echo e($entry['status'] === 'Belum dibayar' ? 'badge-red' : 'badge-green'); ?>">
                                    <?php echo e($entry['status']); ?>

                                </span>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <strong>Tidak ada denda</strong>
                                    Semua peminjaman Anda sudah dalam kondisi aman.
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/user/fines.blade.php ENDPATH**/ ?>