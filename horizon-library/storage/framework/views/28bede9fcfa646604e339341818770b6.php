
<?php $__env->startSection('title', 'Login'); ?>
<?php $__env->startSection('content'); ?>
    <main class="auth-shell">
        <section class="auth-card">
            <a class="brand auth-brand" href="<?php echo e(route('login')); ?>">
                <span class="brand-mark"><img src="<?php echo e(asset('images/horizon-library-mark.svg')); ?>" alt=""></span>
                <span><span class="brand-name">LIBRARY</span><span class="brand-caption">Campus Library</span></span>
            </a>
            <div class="auth-heading">
                <span class="eyebrow">Selamat datang</span>
                <h1>Masuk ke perpustakaan</h1>
                <p>Masuk dengan akun Anda untuk melanjutkan ke LIBRARY.</p>
            </div>
            <?php if(session('success')): ?>
                <div class="alert" role="status"><?php echo e(session('success')); ?></div>
            <?php endif; ?>
            <?php if(session('status')): ?>
                <div class="alert" role="status"><?php echo e(session('status')); ?></div>
            <?php endif; ?>
            <?php if($errors->any()): ?>
                <div class="alert alert-error" role="alert"><?php echo e($errors->first()); ?></div>
            <?php endif; ?>
            <form method="POST" action="<?php echo e(route('login.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="field">
                    <label for="email">Email atau username</label>
                    <input id="email" name="email" type="text" value="<?php echo e(old('email')); ?>" placeholder="nama@email.com" autocomplete="username" required autofocus>
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="field">
                    <label for="password">Kata sandi</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required>
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <p class="auth-register-link"><a class="text-link" href="<?php echo e(route('password.request')); ?>">Lupa password?</a></p>
                <button class="button button-gold auth-submit" type="submit">Masuk</button>
            </form>
            <p class="auth-register-link">Belum punya akun? <a class="text-link" href="<?php echo e(route('register')); ?>">Daftar sebagai mahasiswa atau dosen</a></p>
        </section>
    </main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/auth/login.blade.php ENDPATH**/ ?>