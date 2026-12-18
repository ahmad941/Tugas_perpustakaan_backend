@extends('layouts.app')

@section('title', 'Profile')

@section('content')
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
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="detail-grid">
                    <div class="detail-item">
                        <div class="detail-label">Foto profil</div>
                        <div class="detail-value profile-photo-field">
                            <img id="profile-preview" class="profile-photo-preview" src="{{ $user->profile_photo_path ? '/storage/'.ltrim($user->profile_photo_path, '/') : '' }}" alt="Foto profil {{ $user->nama }}" style="display: {{ $user->profile_photo_path ? 'block' : 'none' }};">
                            @if (! $user->profile_photo_path)
                                <div id="profile-fallback" class="profile-photo-fallback">
                                    {{ strtoupper(substr($user->nama ?? 'U', 0, 1)) }}
                                </div>
                            @endif
                            <p id="profile-photo-error" class="field-error" role="alert" hidden>Foto profil tidak dapat dimuat. Pilih foto baru untuk menggantinya.</p>
                            <label class="button button-light profile-photo-button" for="photo">{{ $user->profile_photo_path ? 'Ganti Foto' : 'Pilih Foto' }}</label>
                            <input id="photo" class="profile-photo-input" name="photo" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                            <span class="form-hint profile-photo-hint">JPG, JPEG, PNG, atau WebP · Maks. 2 MB</span>
                            @error('photo')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>

                <div class="field">
                    <label for="nama">Nama lengkap</label>
                    <input id="nama" name="nama" type="text" value="{{ old('nama', $user->nama) }}" required>
                    @error('nama')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label for="email">Email kampus</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required>
                    @error('email')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="detail-actions">
                    <button class="button button-gold" type="submit">Simpan Profil</button>
                    <a class="button button-light" href="{{ route('password.edit') }}">Ubah Password</a>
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
@endsection
