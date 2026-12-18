

<?php $__env->startSection('title', 'Baca Buku'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-heading">
        <div>
            <span class="eyebrow"><?php echo e($learningGuide ? 'Panduan belajar · Materi orisinal' : 'Koleksi digital · '.($book->category?->nama_category ?? 'Buku')); ?></span>
            <h1><?php echo e($book->judul); ?></h1>
            <p><?php echo e($book->penulis); ?><?php if($book->deskripsi): ?> · <?php echo e($book->deskripsi); ?><?php endif; ?></p>
        </div>
        <a class="button button-light" href="<?php echo e(route('books.show', $book)); ?>">Kembali ke detail buku</a>
    </div>

    <section class="panel reader-panel">
        <div class="reader-toolbar">
            <div>
                <strong><?php echo e($uploadedPdfPath || $book->digital_pdf_url ? 'Pembaca PDF' : ($learningGuide ? 'Panduan belajar' : ($localDocumentExists ? 'Pembaca dokumen digital' : 'Buka sumber buku'))); ?></strong>
                <span><?php echo e($learningGuide ? 'Materi belajar orisinal dari perpustakaan, bukan salinan isi buku cetak.' : ($uploadedPdfPath ? 'PDF buku yang disimpan pada katalog.' : ($book->digital_pdf_url ? 'PDF dari sumber yang tercatat pada katalog.' : 'Buku dibaca melalui sumber yang tercatat pada katalog.'))); ?></span>
            </div>
            <?php if($uploadedPdfPath): ?>
                <a class="button button-gold" href="<?php echo e($uploadedPdfUrl); ?>" target="_blank" rel="noopener noreferrer">Buka PDF di tab baru</a>
            <?php elseif($book->digital_pdf_url): ?>
                <a class="button button-gold" href="<?php echo e($book->digital_pdf_url); ?>" target="_blank" rel="noopener noreferrer">Unduh PDF</a>
            <?php endif; ?>
        </div>

        <?php if($uploadedPdfPath): ?>
            <iframe class="book-pdf-viewer" src="<?php echo e($uploadedPdfUrl); ?>" title="Isi buku <?php echo e($book->judul); ?>" loading="lazy"></iframe>
            <p class="reader-note">PDF resmi yang diunggah ke katalog. <a class="text-link" href="<?php echo e($uploadedPdfUrl); ?>" target="_blank" rel="noopener noreferrer">Buka PDF di tab baru</a>.</p>
        <?php elseif($book->digital_pdf_url): ?>
            <iframe class="book-pdf-viewer" src="<?php echo e($book->digital_pdf_url); ?>" title="PDF <?php echo e($book->judul); ?>" loading="lazy"></iframe>
            <p class="reader-note">Jika PDF tidak tampil di dalam halaman, <a class="text-link" href="<?php echo e($book->digital_pdf_url); ?>" target="_blank" rel="noopener noreferrer">buka PDF di tab baru</a>.</p>
        <?php elseif($learningGuide): ?>
            <?php echo $__env->make('books.reading-guides.'.$learningGuide, array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php elseif($isLocalDocument && $localDocumentExists): ?>
            <iframe class="book-pdf-viewer" src="<?php echo e($book->digital_read_url); ?>" title="Isi buku <?php echo e($book->judul); ?>" loading="lazy"></iframe>
        <?php elseif($isExternalReadUrl): ?>
            <div class="reader-external">
                <span class="reader-external-mark" aria-hidden="true">↗</span>
                <h2>Buku tersedia di situs penyedia</h2>
                <p>Isi buku dibuka melalui sumber digital HTTPS yang tercatat pada katalog.</p>
                <a class="button button-gold" href="<?php echo e($book->digital_read_url); ?>" target="_blank" rel="noopener noreferrer">Buka Buku Digital</a>
            </div>
        <?php else: ?>
            <div class="reader-external">
                <span class="reader-external-mark" aria-hidden="true">i</span>
                <h2>Isi digital buku belum tersedia</h2>
                <p>Belum ada file atau sumber digital yang dapat dibuka untuk buku ini.</p>
                <a class="button button-light" href="<?php echo e(route('books.show', $book)); ?>">Kembali ke detail buku</a>
            </div>
        <?php endif; ?>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/books/read.blade.php ENDPATH**/ ?>