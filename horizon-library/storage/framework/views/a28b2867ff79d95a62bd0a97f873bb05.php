

<?php $__env->startSection('title', 'Detail Sesi Absensi'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-heading">
        <div>
            <span class="eyebrow">Layanan akademik</span>
            <h1><?php echo e($pertemuan->session_name ?: 'Pertemuan '.$pertemuan->pertemuan_ke); ?></h1>
            <p><?php echo e($pertemuan->tanggal?->format('d M Y') ?? 'Tanggal belum ditentukan'); ?></p>
        </div>
        <div class="inline-actions">
            <a class="button button-light" href="<?php echo e(route('admin.attendance.index')); ?>">Kembali ke Absensi</a>
            <?php if($attendanceQrReady && $pertemuan->kode_absensi && $pertemuan->status === 'active'): ?>
                <a class="button button-gold" href="<?php echo e(route('admin.attendance.sessions.qr', $pertemuan)); ?>">Unduh QR Sesi</a>
            <?php endif; ?>
        </div>
    </div>

    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 class="section-title">Mahasiswa hadir</h2>
                <p class="section-subtitle"><?php echo e($pertemuan->absensi->count()); ?> mahasiswa tercatat hadir.</p>
            </div>
        </div>
        <div class="panel-body">
            <div class="table-scroll">
                <table class="data-table">
                    <thead><tr><th>Nama</th><th>NIM</th><th>Tanggal</th><th>Jam masuk</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $pertemuan->absensi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $absensi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($absensi->mahasiswa?->nama ?? 'Mahasiswa tidak tersedia'); ?></td>
                                <td><?php echo e($absensi->mahasiswa?->NIM ?? '—'); ?></td>
                                <td><?php echo e($absensi->tanggal_absen?->format('d M Y') ?? '—'); ?></td>
                                <td><?php echo e($absensi->jam_masuk ?? '—'); ?></td>
                                <td><?php echo e($absensi->status); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="5"><div class="empty-state"><strong>Belum ada kehadiran</strong>Catatan mahasiswa akan tampil setelah check-in.</div></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 class="section-title">Belum hadir</h2>
                <p class="section-subtitle"><?php echo e($belumHadir->count()); ?> mahasiswa belum tercatat hadir.</p>
            </div>
        </div>
        <div class="panel-body">
            <div class="table-scroll">
                <table class="data-table">
                    <thead><tr><th>Nama</th><th>NIM</th><th>Program studi</th></tr></thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $belumHadir; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mahasiswa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr><td><?php echo e($mahasiswa->nama); ?></td><td><?php echo e($mahasiswa->NIM); ?></td><td><?php echo e($mahasiswa->prodi); ?></td></tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="3"><div class="empty-state"><strong>Semua mahasiswa telah tercatat</strong>Tidak ada mahasiswa lain yang menunggu konfirmasi.</div></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/absensi/show.blade.php ENDPATH**/ ?>