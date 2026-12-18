

<?php $__env->startSection('title', 'Profile'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-heading">
        <div>
            <span class="eyebrow">Akun pengguna</span>
            <h1>Profile</h1>
        </div>
    </div>

    <section class="panel form-panel">
        <div class="panel-header">
            <div>
                <h2 class="section-title">Informasi akun</h2>
                <p class="section-subtitle">Perbarui data profil Anda</p>
            </div>
        </div>
        <div class="panel-body">
            <form method="POST" action="<?php echo e(route('profile.update')); ?>" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="detail-grid">
                    <div class="detail-item">
                        <div class="detail-label">Foto profil</div>
                        <div class="detail-value profile-photo-field">
                            <img id="profile-preview" class="profile-photo-preview" src="<?php echo e($user->profile_photo_path ? '/storage/'.ltrim($user->profile_photo_path, '/') : ''); ?>" alt="Foto profil <?php echo e($user->nama); ?>" style="display: <?php echo e($user->profile_photo_path ? 'block' : 'none'); ?>;">
                            <?php if(! $user->profile_photo_path): ?>
                                <div id="profile-fallback" class="profile-photo-fallback">
                                    <?php echo e(strtoupper(substr($user->nama ?? 'U', 0, 1))); ?>

                                </div>
                            <?php endif; ?>
                            <p id="profile-photo-error" class="field-error" role="alert" hidden>Foto profil tidak dapat dimuat. Pilih foto baru untuk menggantinya.</p>
                            <label class="button button-light profile-photo-button" for="photo"><?php echo e($user->profile_photo_path ? 'Ganti Foto' : 'Pilih Foto'); ?></label>
                            <input id="photo" class="profile-photo-input" name="photo" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                            <span class="form-hint profile-photo-hint">JPG, JPEG, PNG, atau WebP · Maks. 2 MB</span>
                            <?php $__errorArgs = ['photo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                </div>

                <div class="field">
                    <label for="nama">Nama lengkap</label>
                    <input id="nama" name="nama" type="text" value="<?php echo e(old('nama', $user->nama)); ?>" required>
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
                    <input id="email" name="email" type="email" value="<?php echo e(old('email', $user->email)); ?>" required>
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="detail-actions">
                    <button class="button button-gold" type="submit">Simpan Profil</button>
                    <a class="button button-light" href="<?php echo e(route('password.edit')); ?>">Ubah Password</a>
                </div>
            </form>

            <script>
                const photoInput = document.getElementById('photo');
                const preview = document.getElementById('profile-preview');
                const fallback = document.getElementById('profile-fallback');
                const photoError = document.getElementById('profile-photo-error');
                const photoButton = document.querySelector('.profile-photo-button');

                preview.addEventListener('error', () => {
                    if (preview.dataset.selected !== 'true') {
                        photoError.hidden = false;
                    }
                });

                photoInput?.addEventListener('change', (event) => {
                    const file = event.target.files && event.target.files[0];
                    if (! file) {
                        return;
                    }

                    const validTypes = ['image/jpeg', 'image/png', 'image/webp'];
                    if (! validTypes.includes(file.type)) {
                        alert('Format foto tidak valid. Gunakan JPG, JPEG, PNG, atau WebP.');
                        photoInput.value = '';
                        return;
                    }

                    if (file.size > 2 * 1024 * 1024) {
                        alert('Ukuran foto maksimal 2 MB.');
                        photoInput.value = '';
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = (loadEvent) => {
                        preview.src = loadEvent.target.result;
                        preview.dataset.selected = 'true';
                        preview.style.display = 'block';
                        photoError.hidden = true;
                        photoButton.textContent = 'Ganti Foto';
                        if (fallback) {
                            fallback.style.display = 'none';
                        }
                    };
                    reader.readAsDataURL(file);
                });
            </script>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/user/profile.blade.php ENDPATH**/ ?>