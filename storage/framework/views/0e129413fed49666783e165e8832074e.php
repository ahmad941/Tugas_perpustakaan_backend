
<?php $__env->startSection('title', 'Tambah Peminjaman'); ?>
<?php $__env->startSection('content'); ?>
    <div class="page-heading"><div><span class="eyebrow">Sirkulasi koleksi</span><h1>Peminjaman Baru</h1><p>Catat peminjam dan buku yang dipinjam.</p></div></div>
    <section class="panel form-panel"><form method="POST" action="<?php echo e(route('borrowings.store')); ?>"><?php echo csrf_field(); ?>
        <div class="form-grid">
            <div class="field field-wide"><label for="id_user">Peminjam</label><select id="id_user" name="id_user" required><option value="">Pilih peminjam</option><?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($user->id_user); ?>" <?php if(old('id_user') == $user->id_user): echo 'selected'; endif; ?>><?php echo e($user->nama); ?> · <?php echo e($user->email); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select><?php $__errorArgs = ['id_user'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
            <div class="field"><label for="id_book">Buku</label><select id="id_book" name="id_book" required><option value="">Pilih buku</option><?php $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($book->id_book); ?>" <?php if(old('id_book') == $book->id_book): echo 'selected'; endif; ?>><?php echo e($book->judul); ?> · stok <?php echo e($book->stok); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select><?php $__errorArgs = ['id_book'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
            <div class="field"><label for="jumlah">Jumlah</label><input id="jumlah" name="jumlah" type="number" min="1" value="<?php echo e(old('jumlah', 1)); ?>" required><?php $__errorArgs = ['jumlah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
        </div>
        <?php if($books->isEmpty()): ?><p class="notice">Tidak ada buku dengan stok tersedia saat ini.</p><?php endif; ?>
        <p class="form-hint">Tanggal pinjam dicatat hari ini dan jatuh tempo otomatis tujuh hari kemudian.</p>
        <div class="form-actions"><a class="button button-light" href="<?php echo e(route('borrowings.index')); ?>">Batal</a><button class="button button-gold" type="submit" <?php if($books->isEmpty()): echo 'disabled'; endif; ?>>Simpan Peminjaman</button></div>
    </form></section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/borrowings/create.blade.php ENDPATH**/ ?>