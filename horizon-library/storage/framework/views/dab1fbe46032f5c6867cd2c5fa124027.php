
<?php $__env->startSection('title', 'Perbarui Peminjaman'); ?>
<?php $__env->startSection('content'); ?>
    <div class="page-heading"><div><span class="eyebrow">Sirkulasi koleksi</span><h1>Perbarui Status</h1><p><?php echo e($borrowing->user?->nama ?? 'Peminjam'); ?> · <?php echo e($borrowing->tanggal_pinjam?->format('d M Y') ?? '—'); ?></p></div></div>
    <section class="panel form-panel"><form method="POST" action="<?php echo e(route('borrowings.update', $borrowing)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <div class="field"><label for="status">Status peminjaman</label><select id="status" name="status" required <?php if($borrowing->returned_at !== null): echo 'disabled'; endif; ?>><?php $__currentLoopData = ['dipinjam' => 'Dipinjam', 'dikembalikan' => 'Dikembalikan', 'terlambat' => 'Terlambat']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($value); ?>" <?php if(old('status', $borrowing->displayStatus()) === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select><?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
        <p class="form-hint">Pengembalian mencatat tanggal hari ini dan mengembalikan stok. Denda dihitung otomatis Rp1.000 per hari setelah jatuh tempo (saat ini: Rp<?php echo e(number_format($borrowing->fineAmount(), 0, ',', '.')); ?>).</p>
        <div class="form-actions"><a class="button button-light" href="<?php echo e(route('borrowings.show', $borrowing)); ?>">Batal</a><button class="button button-gold" type="submit" <?php if($borrowing->returned_at !== null): echo 'disabled'; endif; ?>>Simpan Status</button></div>
    </form></section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/borrowings/edit.blade.php ENDPATH**/ ?>