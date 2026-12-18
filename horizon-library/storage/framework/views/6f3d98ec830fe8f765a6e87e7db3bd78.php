<?php
    $studentName = $student->nama ?: $student->user?->nama ?: 'Mahasiswa';
    $initials = $initials ?? mb_strtoupper(
        mb_substr($studentName, 0, 1)
        .(str_contains($studentName, ' ') ? mb_substr(substr($studentName, strrpos($studentName, ' ') + 1), 0, 1) : '')
    );
    $samplePhotoSuffixes = [
        1 => 'pria.jpg', 2 => 'hijab_hitam.jpg', 3 => 'pria.jpg', 4 => 'perempuan.jpg',
        5 => 'pria_kacamata.jpg', 6 => 'hijab_krem.jpg', 7 => 'perempuan.jpg', 8 => 'pria.jpg',
        9 => 'hijab_taupe.jpg', 10 => 'pria.jpg', 11 => 'perempuan_kacamata.jpg', 12 => 'pria.jpg',
        13 => 'hijab_hitam.jpg', 14 => 'pria.jpg', 15 => 'perempuan.jpg', 16 => 'hijab_marun.jpg',
        17 => 'pria.jpg', 18 => 'perempuan.jpg',
    ];
    $photoNumber = ((int) substr((string) $student->NIM, -3) + 2) % 18 + 1;
    $studentPhoto = $student->user?->profile_photo_path
        ? asset('storage/' . ltrim($student->user->profile_photo_path, '/'))
        : asset('images/student-avatars/mahasiswa_' . str_pad((string) $photoNumber, 2, '0', STR_PAD_LEFT) . '_' . $samplePhotoSuffixes[$photoNumber]);
?>
<span class="student-avatar <?php echo e($sizeClass ?? ''); ?>">
    <img src="<?php echo e($studentPhoto); ?>" alt="Foto profil <?php echo e($studentName); ?>" loading="lazy" onerror="this.hidden=true; this.nextElementSibling.hidden=false;">
    <span class="student-avatar-fallback" aria-hidden="true" hidden><?php echo e($initials); ?></span>
</span><?php /**PATH C:\laragon\www\horizon-library\resources\views/mahasiswa/partials/avatar.blade.php ENDPATH**/ ?>