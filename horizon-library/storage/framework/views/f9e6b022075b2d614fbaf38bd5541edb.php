
<?php $__env->startSection('title', 'Detail Buku'); ?>
<?php $__env->startSection('content'); ?>
    <div class="page-heading"><div><span class="eyebrow">Katalog perpustakaan · <?php echo e($book->book_type === 'digital' ? 'Buku digital' : 'Buku fisik'); ?></span><h1><?php echo e($book->judul); ?></h1><p><?php echo e($book->penulis); ?></p></div><a class="button button-light" href="<?php echo e(route('books.index', request()->only(['q', 'category', 'type']))); ?>">Kembali ke Buku</a></div>
    <section class="panel form-panel">
        <p class="book-detail-description"><?php echo e($book->deskripsi ?: 'Deskripsi buku belum tersedia.'); ?></p>
        <div class="detail-grid">
            <div class="detail-item"><div class="detail-label">Judul</div><div class="detail-value"><?php echo e($book->judul); ?></div></div>
            <div class="detail-item"><div class="detail-label">Penulis</div><div class="detail-value"><?php echo e($book->penulis); ?></div></div>
            <div class="detail-item"><div class="detail-label">Kategori</div><div class="detail-value"><?php echo e($book->category?->nama_category ?? '—'); ?></div></div>
            <div class="detail-item"><div class="detail-label">Penerbit</div><div class="detail-value"><?php echo e($book->penerbit ?: '—'); ?></div></div>
            <div class="detail-item"><div class="detail-label">Tahun terbit</div><div class="detail-value"><?php echo e($book->tahun_terbit ?: '—'); ?></div></div>
            <div class="detail-item"><div class="detail-label">ISBN</div><div class="detail-value"><?php echo e($book->isbn ?: '—'); ?></div></div>
            <?php if($book->book_type === 'fisik'): ?>
                <div class="detail-item"><div class="detail-label">Stok tersedia</div><div class="detail-value"><?php echo e($book->stok); ?></div></div>
            <?php else: ?>
                <div class="detail-item"><div class="detail-label">Jenis koleksi</div><div class="detail-value">Buku digital</div></div>
            <?php endif; ?>
        </div>
        <div class="review-summary">
            <span class="review-stars" aria-label="Rata-rata <?php echo e($averageRating); ?> dari 5 bintang"><?php echo e(str_repeat('★', (int) round($averageRating))); ?><?php echo e(str_repeat('☆', 5 - (int) round($averageRating))); ?></span>
            <strong><?php echo e(number_format($averageRating, 1, ',', '.')); ?> / 5</strong>
            <span><?php echo e($reviewCount); ?> ulasan terlihat</span>
        </div>
        <div class="detail-actions">
            <a class="button button-gold" href="<?php echo e(route('books.read', ['book' => $book] + request()->only(['q', 'category', 'type']))); ?>">Baca Buku</a>
            <?php if($book->book_type === 'fisik' && auth()->user()->role !== 'admin'): ?>
                <?php if($book->stok > 0): ?>
                    <form method="POST" action="<?php echo e(route('books.borrow', $book)); ?>">
                        <?php echo csrf_field(); ?>
                        <button class="button button-gold" type="submit">Pinjam Buku</button>
                    </form>
                <?php else: ?>
                    <span class="access-unavailable">Stok buku sedang tidak tersedia.</span>
                <?php endif; ?>
            <?php endif; ?>
            <a class="button button-light" href="<?php echo e(route('books.reviews', $book)); ?>">Ulasan &amp; Rating</a>
            <?php if(auth()->user()->role !== 'admin'): ?>
                <form method="POST" action="<?php echo e(route('books.favorite', $book)); ?>">
                    <?php echo csrf_field(); ?>
                    <button class="button button-light" type="submit"><?php echo e($isFavorite ? 'Hapus dari Favorit' : 'Tambah ke Favorit'); ?></button>
                </form>
            <?php endif; ?>
        </div>
    </section>
    <section class="panel">
        <div class="panel-header"><div><h2 class="section-title">Rating dan komentar</h2><p class="section-subtitle">Ulasan yang ditampilkan dari pembaca</p></div></div>
        <div class="panel-body">
            <?php $__empty_1 = true; $__currentLoopData = $visibleReviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <article class="review-row">
                    <div class="review-row-heading"><strong><?php echo e($review->user?->nama ?? 'Pengguna'); ?></strong><span class="review-stars" aria-label="<?php echo e($review->rating); ?> dari 5 bintang"><?php echo e(str_repeat('★', $review->rating)); ?><?php echo e(str_repeat('☆', 5 - $review->rating)); ?></span></div>
                    <span class="cell-meta"><?php echo e($review->created_at?->format('d M Y') ?? '—'); ?></span>
                    <?php if($review->komentar): ?><p><?php echo e($review->komentar); ?></p><?php endif; ?>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="empty-state"><strong>Belum ada ulasan</strong>Ulasan pembaca akan tampil di sini.</div>
            <?php endif; ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/books/show.blade.php ENDPATH**/ ?>