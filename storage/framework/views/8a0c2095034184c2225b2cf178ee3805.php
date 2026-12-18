
<?php $__env->startSection('title', 'Buku Tamu'); ?>
<?php $__env->startSection('content'); ?>
    <?php if($isAdmin): ?>
        <div class="page-heading">
            <div><span class="eyebrow">Layanan perpustakaan</span><h1>Buku Tamu</h1><p>Tampilkan QR agar pengunjung dapat membuka halaman ini dan mencatat kedatangan.</p></div>
        </div>
        <section class="panel guestbook-qr-panel">
            <div class="panel-header"><div><h2 class="section-title">QR Buku Tamu</h2><p class="section-subtitle">Pindai dengan kamera HP untuk membuka halaman konfirmasi kunjungan.</p></div></div>
            <div class="panel-body guestbook-qr-content">
                <?php if($guestbookUrl): ?>
                    <img class="guestbook-qr" src="<?php echo e($guestbookQrPreviewUrl); ?>" alt="QR Code untuk <?php echo e($guestbookUrl); ?>" width="320" height="320" onerror="this.hidden=true; document.getElementById('guestbook-qr-error').hidden=false;">
                    <div>
                        <strong>Link Buku Tamu</strong>
                        <p><a class="text-link" href="<?php echo e($guestbookUrl); ?>"><?php echo e($guestbookUrl); ?></a></p>
                        <p class="form-hint">Coba buka link ini dari HP pada jaringan yang akan digunakan untuk memindai QR.</p>
                        <p id="guestbook-qr-error" class="field-error" role="alert" hidden>QR tidak dapat dimuat. Periksa koneksi internet atau coba lagi nanti.</p>
                        <div class="inline-actions">
                            <a class="button button-light button-small" href="<?php echo e($guestbookQrLargeUrl); ?>" target="_blank" rel="noopener">Perbesar QR</a>
                            <a class="button button-light button-small" href="<?php echo e(route('guestbook.qr.download')); ?>">Unduh QR (SVG)</a>
                            <button class="button button-light button-small guestbook-print" type="button" onclick="window.print()">Cetak QR</button>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-error" role="alert">
                        Alamat jaringan server belum dapat dideteksi otomatis untuk membuat QR. Pastikan server terhubung ke jaringan lokal, lalu muat ulang halaman ini.
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php else: ?>
        <div class="page-heading"><div><span class="eyebrow">Layanan perpustakaan</span><h1>Buku Tamu</h1><p>Konfirmasikan kedatangan Anda. Nama dan waktu akan dicatat dari akun serta waktu server.</p></div></div>
        <section class="panel form-panel">
            <div class="detail-grid">
                <div class="detail-item"><div class="detail-label">Nama</div><div class="detail-value"><?php echo e(auth()->user()->nama); ?></div></div>
                <div class="detail-item"><div class="detail-label">Waktu konfirmasi</div><div class="detail-value">Dicatat otomatis saat tombol dikonfirmasi</div></div>
            </div>
            <form method="POST" action="<?php echo e(route('guestbook.store')); ?>" class="detail-actions">
                <?php echo csrf_field(); ?>
                <button class="button button-gold" type="submit">Konfirmasi Kedatangan</button>
            </form>
        </section>
    <?php endif; ?>

    <section class="panel">
        <div class="panel-header"><div><h2 class="section-title"><?php echo e($isAdmin ? 'Daftar Pengunjung' : 'Riwayat Kunjungan Saya'); ?></h2><p class="section-subtitle"><?php echo e($isAdmin ? 'Semua kunjungan tercatat.' : 'Hanya riwayat akun Anda yang ditampilkan.'); ?></p></div></div>
        <div class="panel-body">
            <div class="table-scroll"><table class="data-table">
                <thead><tr><?php if($isAdmin): ?><th>Nama</th><th>Email</th><?php endif; ?><th>Tanggal</th><th>Jam kedatangan</th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $visits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $visit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <?php if($isAdmin): ?><td><?php echo e($visit->user?->nama ?? 'Akun tidak tersedia'); ?></td><td><?php echo e($visit->user?->email ?? '—'); ?></td><?php endif; ?>
                            <td><?php echo e($visit->visited_at?->translatedFormat('d M Y') ?? '—'); ?></td>
                            <td><?php echo e($visit->visited_at?->format('H:i:s') ?? '—'); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="<?php echo e($isAdmin ? 4 : 2); ?>"><div class="empty-state"><strong>Belum ada kunjungan</strong><?php echo e($isAdmin ? 'Data pengunjung akan muncul setelah konfirmasi.' : 'Kunjungan yang Anda konfirmasi akan tampil di sini.'); ?></div></td></tr>
                    <?php endif; ?>
                </tbody>
            </table></div>
            <?php if($visits->hasPages()): ?><div class="pagination-wrap"><?php echo e($visits->links()); ?></div><?php endif; ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/guestbook/index.blade.php ENDPATH**/ ?>