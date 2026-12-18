

<?php $__env->startSection('title', 'Absensi'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-heading">
        <div>
            <span class="eyebrow">Layanan akademik</span>
            <h1>Absensi</h1>
            <p>Kelola sesi dan bagikan QR absensi kepada mahasiswa.</p>
        </div>
    </div>

    <section class="panel guestbook-qr-panel">
        <div class="panel-header">
            <div>
                <h2 class="section-title">QR Website Horizon Library</h2>
                <p class="section-subtitle">QR ini membuka alamat website dari konfigurasi APP_URL, bukan alamat IP laptop.</p>
            </div>
        </div>
        <div class="panel-body guestbook-qr-content">
            <?php if($websiteQrReady): ?>
                <img
                    class="guestbook-qr"
                    src="<?php echo e(route('admin.website.qr.preview')); ?>"
                    alt="QR Code website Horizon Library"
                    width="240"
                    height="240"
                >
                <div>
                    <strong>Alamat website</strong>
                    <p><a class="text-link" href="<?php echo e(rtrim(config('app.url'), '/')); ?>/"><?php echo e(rtrim(config('app.url'), '/')); ?>/</a></p>
                    <div class="inline-actions">
                        <a class="button button-light button-small" href="<?php echo e(route('admin.website.qr')); ?>">Unduh QR Website (SVG)</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert" role="status">
                    QR permanen belum tersedia. Setelah domain dan HTTPS siap, atur APP_URL ke alamat seperti
                    <code>https://library.domainanda.id</code>. QR buku tamu yang lama tetap tidak diubah.
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="panel form-panel">
        <div class="panel-header">
            <div>
                <h2 class="section-title">Buat sesi absensi</h2>
                <p class="section-subtitle">Sesi harus aktif dan waktu saat ini berada di antara waktu mulai dan selesai agar check-in dibuka.</p>
            </div>
        </div>
        <div class="panel-body">
            <form method="POST" action="<?php echo e(route('admin.attendance.sessions.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="form-grid">
                    <div class="field field-wide">
                        <label for="session_name">Nama sesi</label>
                        <input id="session_name" name="session_name" value="<?php echo e(old('session_name')); ?>" maxlength="120" required>
                        <?php $__errorArgs = ['session_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="field">
                        <label for="tanggal">Tanggal</label>
                        <input id="tanggal" name="tanggal" type="date" value="<?php echo e(old('tanggal', today()->toDateString())); ?>" required>
                        <?php $__errorArgs = ['tanggal'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="field">
                        <label for="status">Status sesi</label>
                        <select id="status" name="status" required>
                            <option value="inactive" <?php if(old('status', 'inactive') === 'inactive'): echo 'selected'; endif; ?>>Tidak aktif</option>
                            <option value="active" <?php if(old('status') === 'active'): echo 'selected'; endif; ?>>Aktif</option>
                        </select>
                        <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="field">
                        <label for="waktu_mulai">Waktu mulai</label>
                        <input id="waktu_mulai" name="waktu_mulai" type="datetime-local" value="<?php echo e(old('waktu_mulai')); ?>" required>
                        <?php $__errorArgs = ['waktu_mulai'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="field">
                        <label for="waktu_selesai">Waktu selesai</label>
                        <input id="waktu_selesai" name="waktu_selesai" type="datetime-local" value="<?php echo e(old('waktu_selesai')); ?>" required>
                        <?php $__errorArgs = ['waktu_selesai'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
                <div class="form-actions">
                    <button class="button button-gold" type="submit">Buat Sesi</button>
                </div>
            </form>
        </div>
    </section>

    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 class="section-title">Sesi absensi</h2>
                <p class="section-subtitle"><?php echo e($sessions->total()); ?> sesi tercatat</p>
            </div>
        </div>
        <div class="panel-body">
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Sesi</th>
                            <th>Waktu</th>
                            <th>Status</th>
                            <th>Hadir</th>
                            <th>Aksi</th>
                            <?php if($websiteQrReady): ?><th>QR Sesi</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $sessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $session): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <a class="cell-title" href="<?php echo e(route('admin.attendance.sessions.show', $session)); ?>"><?php echo e($session->session_name ?: 'Pertemuan '.$session->pertemuan_ke); ?></a>
                                    <span class="cell-meta"><?php echo e($session->tanggal?->format('d M Y') ?? '—'); ?></span>
                                </td>
                                <td><?php echo e($session->waktu_mulai?->format('H:i') ?? '—'); ?>–<?php echo e($session->waktu_selesai?->format('H:i') ?? '—'); ?></td>
                                <td><span class="badge <?php echo e($session->status === 'active' ? 'badge-green' : 'badge-gold'); ?>"><?php echo e($session->status === 'active' ? 'Aktif' : 'Tidak aktif'); ?></span></td>
                                <td><?php echo e($session->absensi_count); ?></td>
                                <td>
                                    <div class="inline-actions">
                                        <a class="button button-light button-small" href="<?php echo e(route('admin.attendance.sessions.show', $session)); ?>">Detail</a>
                                        <form method="POST" action="<?php echo e(route('admin.attendance.sessions.toggle', $session)); ?>">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>
                                            <button class="button button-light button-small" type="submit"><?php echo e($session->status === 'active' ? 'Nonaktifkan' : 'Aktifkan'); ?></button>
                                        </form>
                                    </div>
                                </td>
                                <?php if($websiteQrReady): ?>
                                    <td>
                                        <?php if($session->kode_absensi): ?>
                                            <a href="<?php echo e(route('admin.attendance.sessions.qr.preview', $session)); ?>" target="_blank" rel="noopener">Lihat QR</a>
                                            <a href="<?php echo e(route('admin.attendance.sessions.qr', $session)); ?>">Unduh</a>
                                        <?php else: ?>
                                            —
                                        <?php endif; ?>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="<?php echo e($websiteQrReady ? 6 : 5); ?>"><div class="empty-state"><strong>Belum ada sesi</strong>Sesi yang dibuat akan tampil di sini.</div></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php if($sessions->hasPages()): ?><div class="pagination-wrap"><?php echo e($sessions->links()); ?></div><?php endif; ?>
        </div>
    </section>

    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 class="section-title">Riwayat kehadiran</h2>
                <p class="section-subtitle">Filter data absensi yang tersimpan.</p>
            </div>
        </div>
        <div class="panel-body">
            <form method="GET" action="<?php echo e(route('admin.attendance.index')); ?>" class="filter-form">
                <select name="session_id" aria-label="Filter sesi">
                    <option value="">Semua sesi</option>
                    <?php $__currentLoopData = $sessionOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($option->id_pertemuan); ?>" <?php if(request('session_id') == $option->id_pertemuan): echo 'selected'; endif; ?>>
                            <?php echo e($option->session_name ?: 'Pertemuan '.$option->pertemuan_ke); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <input type="date" name="tanggal" value="<?php echo e(request('tanggal')); ?>" aria-label="Filter tanggal">
                <input type="search" name="q" value="<?php echo e(request('q')); ?>" placeholder="Nama atau NIM" aria-label="Cari mahasiswa">
                <button class="button button-light button-small" type="submit">Filter</button>
            </form>
            <div class="table-scroll">
                <table class="data-table">
                    <thead><tr><th>Mahasiswa</th><th>Sesi</th><th>Tanggal</th><th>Jam masuk</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $absensis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $absensi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($absensi->mahasiswa?->nama ?? 'Mahasiswa tidak tersedia'); ?><span class="cell-meta"><?php echo e($absensi->mahasiswa?->NIM ?? '—'); ?></span></td>
                                <td><?php echo e($absensi->pertemuan?->session_name ?: 'Pertemuan '.$absensi->pertemuan?->pertemuan_ke); ?></td>
                                <td><?php echo e($absensi->tanggal_absen?->format('d M Y') ?? '—'); ?></td>
                                <td><?php echo e($absensi->jam_masuk ?? '—'); ?></td>
                                <td><?php echo e($absensi->status); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="5"><div class="empty-state"><strong>Belum ada catatan kehadiran</strong>Absensi akan tampil di sini setelah mahasiswa melakukan check-in.</div></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php if($absensis->hasPages()): ?><div class="pagination-wrap"><?php echo e($absensis->links()); ?></div><?php endif; ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/absensi/index.blade.php ENDPATH**/ ?>