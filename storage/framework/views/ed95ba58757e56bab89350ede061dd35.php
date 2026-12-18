
<?php $__env->startSection('title', 'Lupa Password'); ?>
<?php $__env->startSection('content'); ?>
    <main class="auth-shell"><section class="auth-card">
        <a class="brand auth-brand" href="<?php echo e(route('login')); ?>"><span class="brand-mark"><img src="<?php echo e(asset('images/horizon-library-mark.svg')); ?>" alt=""></span><span><span class="brand-name">LIBRARY</span><span class="brand-caption">Campus Library</span></span></a>
        <div class="auth-heading"><span class="eyebrow">Pemulihan akun</span><h1>Lupa Password</h1><p>Masukkan email akun untuk menerima tautan pengaturan ulang password.</p></div>
        <?php if(session('status')): ?><div class="alert" role="status"><?php echo e(session('status')); ?></div><?php endif; ?>
        <?php if($errors->any()): ?><div class="alert alert-error" role="alert"><?php echo e($errors->first()); ?></div><?php endif; ?>
        <form method="POST" action="<?php echo e(route('password.email')); ?>"><?php echo csrf_field(); ?>
            <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" autocomplete="email" required autofocus><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
            <button class="button button-gold auth-submit" type="submit">Kirim Link Reset</button>
        </form>
        <p class="auth-register-link"><a class="text-link" href="<?php echo e(route('login')); ?>">Kembali ke Login</a></p>
    </section></main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/auth/forgot-password.blade.php ENDPATH**/ ?>