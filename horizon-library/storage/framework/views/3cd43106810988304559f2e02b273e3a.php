<div class="form-grid">
    <div class="field field-wide"><label for="judul">Judul buku</label><input id="judul" name="judul" value="<?php echo e(old('judul', $book->judul ?? '')); ?>" required maxlength="255"><?php $__errorArgs = ['judul'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
    <div class="field"><label for="penulis">Penulis</label><input id="penulis" name="penulis" value="<?php echo e(old('penulis', $book->penulis ?? '')); ?>" required maxlength="255"><?php $__errorArgs = ['penulis'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
    <div class="field"><label for="id_category">Kategori</label><select id="id_category" name="id_category" required><option value="">Pilih kategori</option><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($category->id_category); ?>" <?php if(old('id_category', $book->id_category ?? '') == $category->id_category): echo 'selected'; endif; ?>><?php echo e($category->nama_category); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select><?php $__errorArgs = ['id_category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
    <div class="field"><label for="penerbit">Penerbit</label><input id="penerbit" name="penerbit" value="<?php echo e(old('penerbit', $book->penerbit ?? '')); ?>" maxlength="255"></div>
    <div class="field"><label for="tahun_terbit">Tahun terbit</label><input id="tahun_terbit" name="tahun_terbit" type="number" min="1" max="<?php echo e(now()->year + 1); ?>" value="<?php echo e(old('tahun_terbit', $book->tahun_terbit ?? '')); ?>"></div>
    <div class="field"><label for="isbn">ISBN</label><input id="isbn" name="isbn" value="<?php echo e(old('isbn', $book->isbn ?? '')); ?>" maxlength="20"></div>
    <div class="field"><label for="stok">Stok buku fisik</label><input id="stok" name="stok" type="number" min="0" value="<?php echo e(old('stok', $book->stok ?? 0)); ?>" required><span class="form-hint">Koleksi digital tidak menggunakan stok fisik.</span></div>
    <div class="field"><label for="book_type">Jenis koleksi</label><select id="book_type" name="book_type" required><option value="fisik" <?php if(old('book_type', $book->book_type ?? 'fisik') === 'fisik'): echo 'selected'; endif; ?>>Buku fisik</option><option value="digital" <?php if(old('book_type', $book->book_type ?? 'fisik') === 'digital'): echo 'selected'; endif; ?>>Buku digital</option></select><?php $__errorArgs = ['book_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
    <div class="field field-wide"><label for="cover_path">Path sampul (opsional)</label><input id="cover_path" name="cover_path" value="<?php echo e(old('cover_path', $book->cover_path ?? '')); ?>" maxlength="2048" placeholder="contoh: covers/nama-file.jpg"><span class="form-hint">Path relatif ke storage publik. Jika kosong atau file tidak tersedia, katalog menampilkan ilustrasi sampul otomatis.</span><?php $__errorArgs = ['cover_path'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
    <div class="field field-wide"><label for="deskripsi">Deskripsi</label><textarea id="deskripsi" name="deskripsi" maxlength="10000"><?php echo e(old('deskripsi', $book->deskripsi ?? '')); ?></textarea><?php $__errorArgs = ['deskripsi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
    <div class="field field-wide"><label for="digital_read_url">URL baca digital</label><input id="digital_read_url" name="digital_read_url" type="url" value="<?php echo e(old('digital_read_url', $book->digital_read_url ?? '')); ?>" maxlength="2048" placeholder="https://..."><?php $__errorArgs = ['digital_read_url'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
    <div class="field field-wide"><label for="digital_pdf">Unggah isi buku (PDF)</label><input id="digital_pdf" name="digital_pdf" type="file" accept="application/pdf,.pdf"><?php if(isset($book) && $book->uploadedPdfPath()): ?><span class="form-hint">PDF buku sudah tersimpan. Pilih file baru hanya jika ingin menggantinya.</span><?php else: ?><span class="form-hint">Unggah PDF yang boleh dibagikan, maksimal 20 MB, agar pengguna bisa membaca buku di situs.</span><?php endif; ?> <?php $__errorArgs = ['digital_pdf'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
    <div class="field field-wide"><label for="digital_pdf_url">URL PDF (opsional, jika tersedia dan boleh dibagikan)</label><input id="digital_pdf_url" name="digital_pdf_url" type="url" value="<?php echo e(old('digital_pdf_url', isset($book) && is_string($book->digital_pdf_url) && str_starts_with($book->digital_pdf_url, 'https://') ? $book->digital_pdf_url : '')); ?>" maxlength="2048" placeholder="https://.../buku.pdf"><?php $__errorArgs = ['digital_pdf_url'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
</div>
<div class="form-actions"><a class="button button-light" href="<?php echo e(route('books.index')); ?>">Batal</a><button class="button button-gold" type="submit"><?php echo e(isset($book) ? 'Simpan Perubahan' : 'Simpan Buku'); ?></button></div><?php /**PATH C:\laragon\www\horizon-library\resources\views/books/_form.blade.php ENDPATH**/ ?>