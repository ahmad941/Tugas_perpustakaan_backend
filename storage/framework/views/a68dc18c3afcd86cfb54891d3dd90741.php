

<?php $__env->startSection('title', 'Data Buku'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-heading">
        <div>
            <span class="eyebrow">Katalog perpustakaan</span>
            <h1>Data Buku</h1>
            <p>Jelajahi koleksi fisik dan sumber belajar digital LIBRARY.</p>
        </div>
    </div>

    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 class="section-title">Katalog</h2>
                <p class="section-subtitle"><?php echo e($books->total()); ?> judul ditemukan</p>
            </div>
        </div>
        <div class="panel-body">
            <div class="toolbar">
                <form class="filter-form book-filter-form" method="GET" action="<?php echo e(route('books.index')); ?>">
                    <div class="filter-search">
                        <label class="field" for="book-search">
                            <span>Cari buku</span>
                            <input id="book-search" name="q" type="search" value="<?php echo e(request('q')); ?>" placeholder="Judul, penulis, kategori, ISBN...">
                        </label>
                    </div>
                    <div class="filter-select">
                        <label class="field" for="book-type">
                            <span>Jenis koleksi</span>
                            <select id="book-type" name="type">
                                <option value="">Semua buku</option>
                                <option value="fisik" <?php if(request('type') === 'fisik'): echo 'selected'; endif; ?>>Buku fisik</option>
                                <option value="digital" <?php if(request('type') === 'digital'): echo 'selected'; endif; ?>>Buku digital</option>
                            </select>
                        </label>
                    </div>
                    <div class="filter-select">
                        <label class="field" for="book-category">
                            <span>Kategori</span>
                            <select id="book-category" name="category">
                                <option value="">Semua kategori</option>
                                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($category->id_category); ?>" <?php if(request('category') == $category->id_category): echo 'selected'; endif; ?>><?php echo e($category->nama_category); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </label>
                    </div>
                    <button class="button button-light" type="submit">Terapkan</button>
                    <?php if(request()->hasAny(['q', 'category', 'type'])): ?>
                        <a class="button button-light" href="<?php echo e(route('books.index')); ?>">Reset</a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="book-grid">
                <?php $__empty_1 = true; $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <article class="book-card">
                        <a class="book-cover-frame cover-tone-<?php echo e(($book->id_book % 5) + 1); ?>" href="<?php echo e(route('books.show', $book)); ?>" aria-label="Lihat detail buku <?php echo e($book->judul); ?>">
                            <div class="book-cover-illustration" aria-hidden="true">
                                <span class="cover-brand">LIBRARY</span>
                                <span class="cover-rule"></span>
                                <strong><?php echo e($book->judul); ?></strong>
                                <span class="cover-author"><?php echo e($book->penulis); ?></span>
                                <span class="cover-category"><?php echo e($book->category?->nama_category ?? 'Koleksi'); ?></span>
                            </div>
                            <?php if($book->cover_path): ?>
                                <img class="book-cover-image" src="<?php echo e(asset('storage/' . ltrim($book->cover_path, '/'))); ?>" alt="Sampul buku <?php echo e($book->judul); ?>" loading="lazy" onerror="this.remove();">
                            <?php elseif($book->isbn): ?>
                                <img class="book-cover-image" src="https://covers.openlibrary.org/b/isbn/<?php echo e(rawurlencode($book->isbn)); ?>-L.jpg?default=false" alt="Sampul edisi ISBN <?php echo e($book->isbn); ?> untuk <?php echo e($book->judul); ?>" loading="lazy" referrerpolicy="no-referrer" onerror="this.remove();">
                            <?php endif; ?>
                            <span class="book-type-badge <?php echo e($book->book_type === 'digital' ? 'is-digital' : ''); ?>"><?php echo e($book->book_type === 'digital' ? 'Digital' : 'Fisik'); ?></span>
                        </a>

                        <div class="book-card-body">
                            <div class="book-card-category"><?php echo e($book->category?->nama_category ?? 'Tanpa kategori'); ?></div>
                            <h3><a href="<?php echo e(route('books.show', $book)); ?>"><?php echo e($book->judul); ?></a></h3>
                            <p class="book-card-author"><?php echo e($book->penulis); ?></p>

                            <?php if($book->book_type === 'digital'): ?>
                                <p class="book-card-description"><?php echo e($book->deskripsi ?: 'Deskripsi buku belum tersedia.'); ?></p>
                                <div class="book-card-actions">
                                    <span class="stock-indicator is-available"><?php echo e($book->hasReadableDigitalContent() || $book->uploadedPdfPath() ? 'Sumber baca tersedia' : 'Panduan baca tersedia'); ?></span>
                                    <a class="button button-gold button-small" href="<?php echo e(route('books.read', $book)); ?>">Baca Buku</a>
                                    <a class="text-link" href="<?php echo e(route('books.show', $book)); ?>">Detail</a>
                                </div>
                            <?php else: ?>
                                <div class="book-card-meta">
                                    <span><?php echo e($book->penerbit ?: 'Penerbit belum dicatat'); ?></span>
                                    <span><?php echo e($book->tahun_terbit ?: 'Tahun belum dicatat'); ?></span>
                                </div>
                                <div class="book-card-actions">
                                    <span class="stock-indicator <?php echo e($book->stok > 0 ? 'is-available' : 'is-unavailable'); ?>">
                                        <span aria-hidden="true"></span>
                                        Stok <?php echo e($book->stok); ?>

                                    </span>
                                    <span class="stock-indicator is-available">Panduan baca tersedia</span>
                                    <a class="button button-gold button-small" href="<?php echo e(route('books.read', $book)); ?>">Baca Buku</a>
                                    <a class="text-link" href="<?php echo e(route('books.show', $book)); ?>">Detail buku</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="empty-state book-empty-state">
                        <strong>Buku tidak ditemukan</strong>
                        Coba ubah kata kunci atau filter katalog.
                    </div>
                <?php endif; ?>
            </div>

            <?php if($books->hasPages()): ?>
                <div class="pagination-wrap">
                    <span>Menampilkan <?php echo e($books->firstItem()); ?>–<?php echo e($books->lastItem()); ?> dari <?php echo e($books->total()); ?></span>
                    <?php echo e($books->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/books/index.blade.php ENDPATH**/ ?>