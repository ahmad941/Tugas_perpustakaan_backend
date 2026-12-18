
<?php $__env->startSection('title', 'Daftar Akun'); ?>
<?php $__env->startSection('content'); ?>
    <main class="auth-shell">
        <section class="auth-card">
            <a class="brand auth-brand" href="<?php echo e(route('login')); ?>">
                <span class="brand-mark"><img src="<?php echo e(asset('images/horizon-library-mark.svg')); ?>" alt=""></span>
                <span><span class="brand-name">LIBRARY</span><span class="brand-caption">Campus Library</span></span>
            </a>
            <div class="auth-heading">
                <span class="eyebrow">Akun kampus</span>
                <h1>Daftar</h1>
                <p>Buat akun mahasiswa atau dosen menggunakan email kampus.</p>
            </div>
            <?php if($errors->any()): ?>
                <div class="alert alert-error" role="alert"><?php echo e($errors->first()); ?></div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('register.store')); ?>" id="registration-form">
                <?php echo csrf_field(); ?>
                <div class="field">
                    <label for="nama">Nama lengkap</label>
                    <input id="nama" name="nama" type="text" value="<?php echo e(old('nama')); ?>" autocomplete="name" maxlength="255" required autofocus>
                    <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="field">
                    <label for="email">Email kampus</label>
                    <input id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" placeholder="nama@krw.horizon.ac.id" autocomplete="username" required>
                    <span class="form-hint">Gunakan alamat dengan domain @krw.horizon.ac.id.</span>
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
                    <label for="role">Daftar sebagai</label>
                    <select id="role" name="role" required>
                        <option value="">Pilih jenis akun</option>
                        <option value="mahasiswa" <?php if(old('role') === 'mahasiswa'): echo 'selected'; endif; ?>>Mahasiswa</option>
                        <option value="dosen" <?php if(old('role') === 'dosen'): echo 'selected'; endif; ?>>Dosen</option>
                    </select>
                    <?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="field">
                    <label for="prodi">Program studi</label>
                    <input id="prodi" name="prodi" type="text" value="<?php echo e(old('prodi')); ?>" maxlength="255" required>
                    <?php $__errorArgs = ['prodi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="field" data-registration-field="mahasiswa">
                    <label for="NIM">NIM</label>
                    <input id="NIM" name="NIM" type="text" value="<?php echo e(old('NIM')); ?>" inputmode="numeric" pattern="[0-9]{16}" maxlength="16" autocomplete="off">
                    <span class="form-hint">16 digit angka, tanpa spasi atau huruf.</span>
                    <?php $__errorArgs = ['NIM'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="field" data-registration-field="mahasiswa">
                    <label for="angkatan">Tahun angkatan</label>
                    <input id="angkatan" name="angkatan" type="text" value="<?php echo e(old('angkatan')); ?>" inputmode="numeric" pattern="[0-9]{4}" maxlength="4" autocomplete="off">
                    <?php $__errorArgs = ['angkatan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="field" data-registration-field="dosen">
                    <label for="NIDN">NIDN</label>
                    <input id="NIDN" name="NIDN" type="text" value="<?php echo e(old('NIDN')); ?>" maxlength="255" autocomplete="off">
                    <?php $__errorArgs = ['NIDN'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required>
                    <span class="form-hint">Minimal 8 karakter.</span>
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="field">
                    <label for="password_confirmation">Konfirmasi password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" required>
                </div>
                <button class="button button-gold auth-submit" type="submit">Buat Akun</button>
            </form>
            <p class="auth-register-link">Sudah punya akun? <a class="text-link" href="<?php echo e(route('login')); ?>">Login</a></p>
        </section>
    </main>
    <script>
        (() => {
            const role = document.getElementById('role');
            const fields = document.querySelectorAll('[data-registration-field]');

            const updateProfileFields = () => {
                fields.forEach((field) => {
                    const visible = field.dataset.registrationField === role.value;
                    field.hidden = !visible;
                    const input = field.querySelector('input');
                    input.required = visible;
                    input.disabled = !visible;
                });
            };

            role.addEventListener('change', updateProfileFields);
            updateProfileFields();
        })();
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/auth/register.blade.php ENDPATH**/ ?>