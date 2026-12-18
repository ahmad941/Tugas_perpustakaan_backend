

<?php $__env->startSection('title', 'Ulasan Buku'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-heading">
        <div>
            <span class="eyebrow">Katalog perpustakaan</span>
            <h1>Ulasan <?php echo e($book->judul); ?></h1>
        </div>
        <a class="button button-light" href="<?php echo e(route('books.show', $book)); ?>">Kembali ke detail</a>
    </div>

    <section class="panel form-panel">
        <div class="panel-header">
            <div>
                <h2 class="section-title">Tulis ulasan Anda</h2>
                <p class="section-subtitle">Beri rating dan komentar untuk buku ini. Rata-rata rating publik: <?php echo e(number_format($averageRating, 1, ',', '.')); ?> / 5.</p>
            </div>
        </div>
        <div class="panel-body">
            <form method="POST" action="<?php echo e(route('books.reviews.store', $book)); ?>">
                <?php echo csrf_field(); ?>
                <div class="field">
                    <span class="field-label">Rating bintang</span>
                    <div class="rating-options" role="radiogroup" aria-label="Rating bintang">
                        <?php for($rating = 5; $rating >= 1; $rating--): ?>
                            <label class="rating-option">
                                <input type="radio" name="rating" value="<?php echo e($rating); ?>" <?php if((int) old('rating', $myReview?->rating ?? 5) === $rating): echo 'checked'; endif; ?> required>
                                <span><?php echo e(str_repeat('★', $rating)); ?><?php echo e(str_repeat('☆', 5 - $rating)); ?> <small><?php echo e($rating); ?></small></span>
                            </label>
                        <?php endfor; ?>
                    </div>
                </div>
                <div class="field">
                    <label for="komentar">Ulasan</label>
                    <textarea id="komentar" name="komentar" rows="5" placeholder="Bagikan pendapat Anda tentang buku ini..." maxlength="1000"><?php echo e(old('komentar', $myReview?->komentar)); ?></textarea>
                </div>
                <button class="button button-gold" type="submit"><?php echo e($myReview ? 'Perbarui ulasan saya' : 'Simpan ulasan'); ?></button>
            </form>
        </div>
    </section>

    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 class="section-title">Daftar ulasan</h2>
                <p class="section-subtitle">Pendapat pembaca lain · <?php echo e($reviews->count()); ?> ulasan terlihat</p>
            </div>
        </div>
        <div class="panel-body">
            <?php $__empty_1 = true; $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <article class="review-row">
                    <div class="review-row-heading">
                        <div><strong><?php echo e($review->user?->nama ?? 'Pengguna'); ?></strong><div class="review-stars"><?php echo e(str_repeat('★', $review->rating)); ?><?php echo e(str_repeat('☆', 5 - $review->rating)); ?></div></div>
                        <span class="cell-meta"><?php echo e($review->created_at?->format('d M Y') ?? '-'); ?></span>
                    </div>
                    <?php if($review->komentar): ?><p><?php echo e($review->komentar); ?></p><?php endif; ?>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="empty-state">
                    <strong>Belum ada ulasan</strong>
                    Jadilah yang pertama memberi ulasan untuk buku ini.
                </div>
            <?php endif; ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/books/reviews.blade.php ENDPATH**/ ?>