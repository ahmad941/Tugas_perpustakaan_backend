

<?php $__env->startSection('title', 'Konfirmasi Absensi'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-heading">
        <div>
            <span class="eyebrow">Layanan akademik</span>
            <h1>Konfirmasi Absensi</h1>
            <p>Pastikan sesi dan akun Anda sudah benar sebelum mencatat kehadiran.</p>
        </div>
    </div>

    <section class="panel form-panel">
        <div class="panel-header">
            <div>
                <h2 class="section-title"><?php echo e($pertemuan->session_name ?: 'Pertemuan '.$pertemuan->pertemuan_ke); ?></h2>
                <p class="section-subtitle"><?php echo e($pertemuan->tanggal?->format('d M Y') ?? 'Tanggal belum ditentukan'); ?></p>
            </div>
        </div>
        <div class="panel-body">
            <div class="detail-grid">
                <div class="detail-item">
                    <div class="detail-label">Nama mahasiswa</div>
                    <div class="detail-value"><?php echo e(auth()->user()->nama); ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Jadwal sesi</div>
                    <div class="detail-value"><?php echo e($pertemuan->waktu_mulai?->format('H:i') ?? '—'); ?>–<?php echo e($pertemuan->waktu_selesai?->format('H:i') ?? '—'); ?></div>
                </div>
            </div>

            <?php if($attendance): ?>
                <div class="alert" role="status">Kehadiran Anda sudah tercatat pada <?php echo e($attendance->jam_masuk ?? 'waktu yang tercatat'); ?>.</div>
            <?php elseif(! $isOpen): ?>
                <div class="alert alert-error" role="alert">Sesi ini belum dimulai atau sudah ditutup. Kehadiran tidak dapat dicatat saat ini.</div>
            <?php else: ?>
                <p class="form-hint">Waktu dan tanggal kehadiran dicatat otomatis oleh server.</p>
                <form method="POST" action="<?php echo e(route('attendance.check-in.store', [$pertemuan, $kodeAbsensi])); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="form-actions">
                        <button class="button button-gold" type="submit">Konfirmasi Kehadiran</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/absensi/check-in.blade.php ENDPATH**/ ?>