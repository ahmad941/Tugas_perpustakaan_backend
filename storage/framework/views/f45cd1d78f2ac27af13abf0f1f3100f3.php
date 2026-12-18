
<?php $__env->startSection('title', 'Ubah Password'); ?>
<?php $__env->startSection('content'); ?>
    <section class="page-heading">
        <div>
            <span class="eyebrow">Keamanan akun</span>
            <h1>Ubah Password</h1>
            <p>Perbarui kata sandi akun <?php echo e(auth()->user()->email); ?>.</p>
        </div>
    </section>

    <section class="panel form-panel">
        <form method="POST" action="<?php echo e(route('password.update')); ?>">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="form-grid">
            <div class="field field-wide">
                <label for="current_password">Password lama</label>
                <input id="current_password" name="current_password" type="password" autocomplete="current-password" required>
                <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="field field-wide">
                <label for="password">Password baru</label>
                <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required>
                <span class="form-hint">Gunakan minimal 8 karakter dan jangan gunakan password yang sama dengan password lama.</span>
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="field field-wide">
                <label for="password_confirmation">Konfirmasi password baru</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required>
            </div>
            </div>

            <div class="form-actions">
                <button class="button button-gold" type="submit">Simpan Password</button>
                <a class="button button-light" href="<?php echo e(route('dashboard')); ?>">Batal</a>
            </div>
        </form>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/auth/password.blade.php ENDPATH**/ ?>