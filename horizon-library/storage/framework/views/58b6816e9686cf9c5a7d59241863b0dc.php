

<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
    <section class="dashboard-banner">
        <div><span class="eyebrow banner-kicker">Pusat koleksi kampus</span><h1>LIBRARY</h1><p>Jelajahi koleksi, kelola sirkulasi, dan dukung perjalanan belajar kampus dalam satu ruang.</p></div>
        <div class="banner-stamp" aria-hidden="true">LEARN<br>·<br>GROW</div>
    </section>

    <section class="stats-grid" aria-label="Statistik perpustakaan">
        <a class="stat-card" href="<?php echo e(route('books.index')); ?>"><span class="stat-mark">B</span><div class="stat-label">Total Buku</div><div class="stat-number"><?php echo e(number_format($stats['books'])); ?></div></a>
        <a class="stat-card" href="<?php echo e(route('categories.index')); ?>"><span class="stat-mark">K</span><div class="stat-label">Total Kategori</div><div class="stat-number"><?php echo e(number_format($stats['categories'])); ?></div></a>
        <a class="stat-card" href="<?php echo e(route('admin.users.index')); ?>"><span class="stat-mark">U</span><div class="stat-label">Total Pengguna</div><div class="stat-number"><?php echo e(number_format($stats['users'])); ?></div></a>
        <a class="stat-card" href="<?php echo e(route('borrowings.index')); ?>"><span class="stat-mark">P</span><div class="stat-label">Total Peminjaman</div><div class="stat-number"><?php echo e(number_format($stats['borrowings'])); ?></div></a>
        <a class="stat-card" href="<?php echo e(route('returns.index')); ?>"><span class="stat-mark">K</span><div class="stat-label">Total Pengembalian</div><div class="stat-number"><?php echo e(number_format($stats['returns'])); ?></div></a>
        <a class="stat-card" href="<?php echo e(route('borrowings.index')); ?>"><span class="stat-mark">A</span><div class="stat-label">Sedang Dipinjam</div><div class="stat-number"><?php echo e(number_format($stats['active'])); ?></div></a>
        <a class="stat-card" href="<?php echo e(route('admin.fines.index')); ?>"><span class="stat-mark">D</span><div class="stat-label">Total Denda</div><div class="stat-number">Rp<?php echo e(number_format($stats['fines'], 0, ',', '.')); ?></div></a>
        <a class="stat-card" href="<?php echo e(route('guestbook.index')); ?>"><span class="stat-mark">T</span><div class="stat-label">Kunjungan Buku Tamu</div><div class="stat-number"><?php echo e(number_format($stats['visits'])); ?></div></a>
    </section>

    <div class="dashboard-grid">
        <section class="panel">
            <div class="panel-header"><div><h2 class="section-title">Buku terbaru</h2><p class="section-subtitle">Koleksi yang terakhir dicatat</p></div><a class="text-link" href="<?php echo e(route('books.index')); ?>">Semua buku &rarr;</a></div>
            <div class="table-scroll"><table class="data-table">
                <thead><tr><th>Judul</th><th>Kategori</th><th>Stok</th></tr></thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $recentBooks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr><td><a class="cell-title" href="<?php echo e(route('books.show', $book)); ?>"><?php echo e($book->judul); ?></a><span class="cell-meta"><?php echo e($book->penulis); ?></span></td><td><?php echo e($book->category?->nama_category ?? 'Tanpa kategori'); ?></td><td><span class="badge <?php echo e($book->stok > 0 ? 'badge-green' : 'badge-red'); ?>"><?php echo e($book->stok); ?> tersedia</span></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="3"><div class="empty-state"><strong>Belum ada koleksi</strong>Tambahkan buku pertama untuk mulai mengisi katalog.</div></td></tr>
                <?php endif; ?>
                </tbody>
            </table></div>
        </section>

        <section class="panel">
            <div class="panel-header"><div><h2 class="section-title">Aktivitas transaksi terbaru</h2><p class="section-subtitle">Peminjaman dan pengembalian terakhir</p></div><a class="text-link" href="<?php echo e(route('borrowings.index')); ?>">Semua peminjaman &rarr;</a></div>
            <div class="panel-body">
                <?php $__empty_1 = true; $__currentLoopData = $recentBorrowings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $borrowing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="activity-row">
                        <div><a class="cell-title" href="<?php echo e(route('borrowings.show', $borrowing)); ?>"><?php echo e($borrowing->user?->nama ?? 'Pengguna tidak tersedia'); ?></a><span class="cell-meta"><?php echo e($borrowing->details->pluck('book.judul')->filter()->join(', ') ?: 'Rincian buku tidak tersedia'); ?></span></div>
                        <div class="activity-meta"><span class="badge <?php echo e($borrowing->displayStatus() === 'dikembalikan' ? 'badge-green' : 'badge-gold'); ?>"><?php echo e(ucfirst($borrowing->displayStatus())); ?></span><span class="cell-meta"><?php echo e($borrowing->tanggal_pinjam?->format('d M Y') ?? '-'); ?></span></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="empty-state"><strong>Belum ada peminjaman</strong>Transaksi baru akan muncul di sini.</div>
                <?php endif; ?>
            </div>
        </section>
        <section class="panel">
            <div class="panel-header"><div><h2 class="section-title">Kunjungan Buku Tamu terbaru</h2><p class="section-subtitle">Kedatangan yang tercatat</p></div><a class="text-link" href="<?php echo e(route('guestbook.index')); ?>">Semua kunjungan &rarr;</a></div>
            <div class="panel-body">
                <?php $__empty_1 = true; $__currentLoopData = $recentVisits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $visit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="activity-row"><div><strong class="cell-title"><?php echo e($visit->user?->nama ?? 'Akun tidak tersedia'); ?></strong><span class="cell-meta"><?php echo e($visit->visited_at?->translatedFormat('d M Y · H:i') ?? '—'); ?></span></div></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="empty-state"><strong>Belum ada kunjungan</strong>Kunjungan yang dikonfirmasi akan tampil di sini.</div>
                <?php endif; ?>
            </div>
        </section>
        <section class="panel">
            <div class="panel-header"><div><h2 class="section-title">Rating dan komentar</h2><p class="section-subtitle">Ringkasan ulasan yang tampil pada katalog</p></div><a class="text-link" href="<?php echo e(route('admin.reviews.index')); ?>">Kelola ulasan &rarr;</a></div>
            <div class="panel-body"><div class="detail-grid"><div class="detail-item"><div class="detail-label">Rating rata-rata</div><div class="detail-value"><?php echo e(number_format($reviewSummary['average'], 1, ',', '.')); ?> / 5</div></div><div class="detail-item"><div class="detail-label">Jumlah ulasan terlihat</div><div class="detail-value"><?php echo e(number_format($reviewSummary['count'])); ?></div></div></div></div>
        </section>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/dashboard.blade.php ENDPATH**/ ?>