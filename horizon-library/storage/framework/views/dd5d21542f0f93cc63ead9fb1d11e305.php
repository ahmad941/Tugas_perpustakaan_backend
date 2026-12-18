<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Export Peminjaman</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #26384a; font-size: 9px; }
        h1 { margin: 0 0 4px; font-size: 18px; }
        p { margin: 0 0 14px; color: #6b7684; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 7px 6px; border: 1px solid #dfe3e6; text-align: left; vertical-align: top; }
        th { color: #142a43; background: #f1f3f4; font-size: 8px; text-transform: uppercase; }
        .muted { color: #6b7684; }
    </style>
</head>
<body>
    <h1>Data Peminjaman</h1>
    <p>Diekspor pada <?php echo e(now()->format('d-m-Y H:i')); ?> · <?php echo e($borrowings->count()); ?> transaksi</p>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Peminjam</th>
                <th>Buku</th>
                <th>Tanggal pinjam</th>
                <th>Jatuh tempo</th>
                <th>Status</th>
                <th>Denda</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $borrowings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $borrowing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($borrowing->id_borrowing); ?></td>
                    <td><?php echo e($borrowing->user?->nama ?? '—'); ?><br><span class="muted"><?php echo e($borrowing->user?->email ?? ''); ?></span></td>
                    <td>
                        <?php $__empty_2 = true; $__currentLoopData = $borrowing->details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                            <?php echo e($detail->book?->judul ?? 'Buku tidak tersedia'); ?> (<?php echo e($detail->jumlah); ?>)
                            <?php if(! $loop->last): ?><br><?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                            —
                        <?php endif; ?>
                    </td>
                    <td><?php echo e($borrowing->tanggal_pinjam?->format('d-m-Y') ?? '—'); ?></td>
                    <td><?php echo e($borrowing->tanggal_kembali?->format('d-m-Y') ?? '—'); ?></td>
                    <td><?php echo e(ucfirst($borrowing->displayStatus())); ?></td>
                    <td>Rp<?php echo e(number_format($borrowing->fineAmount(), 0, ',', '.')); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7">Belum ada data peminjaman.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
<?php /**PATH C:\laragon\www\horizon-library\resources\views/borrowings/pdf.blade.php ENDPATH**/ ?>