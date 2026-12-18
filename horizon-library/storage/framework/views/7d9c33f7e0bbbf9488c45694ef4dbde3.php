<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
    <section class="dashboard-banner">
        <div>
            <span class="eyebrow banner-kicker">Ruang <?php echo e($audience ?? 'Mahasiswa'); ?></span>
            <h1>Selamat datang, <?php echo e($user->nama); ?></h1>
            <p>Kelola peminjaman, denda, kunjungan, dan koleksi buku Anda di LIBRARY.</p>
        </div>
        <div class="banner-stamp" aria-hidden="true">LEARN<br>·<br>GROW</div>
    </section>

    <section class="stats-grid" aria-label="Ringkasan pengguna">
        <div class="stat-card">
            <span class="stat-mark">P</span>
            <div class="stat-label">Buku pernah dipinjam</div>
            <div class="stat-number"><?php echo e($booksEverBorrowed); ?></div>
        </div>
        <div class="stat-card">
            <span class="stat-mark">J</span>
            <div class="stat-label">Sedang dipinjam</div>
            <div class="stat-number"><?php echo e($booksCurrentlyBorrowed); ?></div>
        </div>
        <div class="stat-card">
            <span class="stat-mark">D</span>
            <div class="stat-label">Sudah dikembalikan</div>
            <div class="stat-number"><?php echo e($booksReturned); ?></div>
        </div>
        <div class="stat-card">
            <span class="stat-mark">F</span>
            <div class="stat-label">Kunjungan Buku Tamu</div>
            <div class="stat-number"><?php echo e($guestbookVisits); ?></div>
        </div>
    </section>

    <div class="dashboard-grid">
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2 class="section-title">Ringkasan akun</h2>
                    <p class="section-subtitle">Data transaksi yang tercatat</p>
                </div>
            </div>
            <div class="panel-body dashboard-summary">
                <a class="activity-row" href="<?php echo e(route('user.fines')); ?>"><span>Denda belum dibayar</span><strong>Rp<?php echo e(number_format($fineTotal, 0, ',', '.')); ?></strong></a>
                <a class="activity-row" href="<?php echo e(route('books.index', ['favorites' => 1])); ?>"><span>Buku favorit</span><strong><?php echo e($favorites->count()); ?></strong></a>
                <a class="activity-row" href="<?php echo e(route('user.transactions')); ?>"><span>Total peminjaman</span><strong><?php echo e($borrowings->count()); ?></strong></a>
                <a class="activity-row" href="<?php echo e(route('user.borrowings')); ?>"><span>Peminjaman aktif</span><strong><?php echo e($activeBorrowings->count()); ?></strong></a>
                <a class="activity-row" href="<?php echo e(route('user.transactions')); ?>"><span>Transaksi dikembalikan</span><strong><?php echo e($returnedBorrowings->count()); ?></strong></a>
                <div class="cell-meta">Jatuh tempo terdekat: <?php echo e($nearestReturn?->tanggal_kembali?->format('d M Y') ?? 'Tidak ada'); ?></div>
            </div>
        </section>
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2 class="section-title">Aktivitas terbaru</h2>
                    <p class="section-subtitle">Riwayat peminjaman terbaru pada akun Anda</p>
                </div>
                <a class="text-link" href="<?php echo e(route('user.transactions')); ?>">Lihat semua &rarr;</a>
            </div>
            <div class="panel-body">
                <?php $__empty_1 = true; $__currentLoopData = $recentActivities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $borrowing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="activity-row">
                        <div>
                            <a class="cell-title" href="<?php echo e(route('borrowings.show', $borrowing)); ?>">
                                <?php echo e($borrowing->details->pluck('book.judul')->filter()->join(', ') ?: 'Rincian buku belum tersedia'); ?>

                            </a>
                            <span class="cell-meta">
                                Pinjam: <?php echo e($borrowing->tanggal_pinjam?->format('d M Y') ?? '-'); ?> · Jatuh tempo: <?php echo e($borrowing->tanggal_kembali?->format('d M Y') ?? '-'); ?>

                            </span>
                        </div>
                        <div class="activity-meta">
                            <span class="badge <?php echo e($borrowing->displayStatus() === 'dikembalikan' ? 'badge-green' : ($borrowing->displayStatus() === 'terlambat' ? 'badge-red' : 'badge-gold')); ?>">
                                <?php echo e(ucfirst($borrowing->displayStatus())); ?>

                            </span>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="empty-state">
                        <strong>Belum ada peminjaman</strong>
                        Mulai jelajahi katalog dan ajukan buku yang Anda butuhkan.
                    </div>
                <?php endif; ?>
            </div>
        </section>
        <section class="panel">
            <div class="panel-header"><div><h2 class="section-title">Riwayat pengembalian</h2><p class="section-subtitle">Buku yang sudah Anda kembalikan</p></div><a class="text-link" href="<?php echo e(route('user.transactions')); ?>">Semua transaksi &rarr;</a></div>
            <div class="panel-body">
                <?php $__empty_1 = true; $__currentLoopData = $returnedBorrowings->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $borrowing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="activity-row"><div><span class="cell-title"><?php echo e($borrowing->details->pluck('book.judul')->filter()->join(', ') ?: 'Rincian buku belum tersedia'); ?></span><span class="cell-meta">Dikembalikan: <?php echo e($borrowing->returned_at?->format('d M Y') ?? '—'); ?></span></div></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="empty-state"><strong>Belum ada pengembalian</strong>Riwayat pengembalian Anda akan tampil di sini.</div>
                <?php endif; ?>
            </div>
        </section>
        <section class="panel">
            <div class="panel-header"><div><h2 class="section-title">Buku favorit</h2><p class="section-subtitle">Koleksi yang Anda simpan</p></div><a class="text-link" href="<?php echo e(route('books.index', ['favorites' => 1])); ?>">Semua favorit &rarr;</a></div>
            <div class="panel-body">
                <?php $__empty_1 = true; $__currentLoopData = $favorites->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="activity-row"><div><a class="cell-title" href="<?php echo e(route('books.show', $book)); ?>"><?php echo e($book->judul); ?></a><span class="cell-meta"><?php echo e($book->penulis); ?></span></div></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="empty-state"><strong>Belum ada buku favorit</strong>Simpan buku dari halaman detail untuk menemukannya kembali.</div>
                <?php endif; ?>
            </div>
        </section>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/user-dashboard.blade.php ENDPATH**/ ?>