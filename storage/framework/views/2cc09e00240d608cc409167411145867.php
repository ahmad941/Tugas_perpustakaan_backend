

<?php $__env->startSection('title', 'Mahasiswa'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-heading">
        <div>
            <span class="eyebrow">Komunitas kampus</span>
            <h1>Mahasiswa</h1>
            <p>Direktori anggota mahasiswa perpustakaan.</p>
        </div>
        <a class="button button-gold" href="<?php echo e(route('mahasiswa.create')); ?>">+ Tambah Mahasiswa</a>
    </div>

    <section class="panel">
        <div class="panel-header">
            <div>
                <h2 class="section-title">Direktori mahasiswa</h2>
                <p class="section-subtitle"><?php echo e($mahasiswa->total()); ?> anggota</p>
            </div>
        </div>
        <div class="panel-body">
            <div class="toolbar">
                <form class="filter-form student-search-form" method="GET" action="<?php echo e(route('mahasiswa.index')); ?>">
                    <div class="filter-search">
                        <label class="field" for="student-search">
                            <span>Cari mahasiswa</span>
                            <input id="student-search" name="q" type="search" value="<?php echo e(request('q')); ?>" placeholder="Nama atau NIM...">
                        </label>
                    </div>
                    <button class="button button-light" type="submit">Cari</button>
                    <?php if(request()->filled('q')): ?>
                        <a class="button button-light" href="<?php echo e(route('mahasiswa.index')); ?>">Reset</a>
                    <?php endif; ?>
                </form>
            </div>
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr><th>Mahasiswa</th><th>NIM</th><th>Program studi</th><th>Angkatan</th><th>Status</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $mahasiswa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $studentName = $student->nama ?: $student->user?->nama ?: 'Mahasiswa';
                                $nameParts = preg_split('/\s+/u', trim($studentName), -1, PREG_SPLIT_NO_EMPTY);
                                $initials = mb_strtoupper(mb_substr($nameParts[0] ?? 'M', 0, 1).(count($nameParts) > 1 ? mb_substr($nameParts[count($nameParts) - 1], 0, 1) : ''));
                            ?>
                            <tr>
                                <td>
                                    <div class="student-profile">
                                        <a class="student-avatar-link" href="<?php echo e(route('mahasiswa.show', $student)); ?>" aria-label="Lihat profil <?php echo e($studentName); ?>"><?php echo $__env->make('mahasiswa.partials.avatar', ['student' => $student, 'initials' => $initials], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></a>
                                        <span class="student-profile-copy">
                                            <a class="cell-title" href="<?php echo e(route('mahasiswa.show', $student)); ?>"><?php echo e($studentName); ?></a>
                                            <span class="cell-meta"><?php echo e($student->user?->email ?: 'Anggota mahasiswa'); ?></span>
                                        </span>
                                    </div>
                                </td>
                                <td><?php echo e($student->NIM); ?></td>
                                <td><?php echo e($student->prodi); ?></td>
                                <td><?php echo e($student->angkatan); ?></td>
                                <td><span class="badge <?php echo e(strtolower($student->status) === 'aktif' ? 'badge-green' : 'badge-gold'); ?>"><?php echo e(ucfirst($student->status)); ?></span></td>
                                <td>
                                    <div class="inline-actions">
                                        <a class="button button-light button-small" href="<?php echo e(route('mahasiswa.show', $student)); ?>">Detail</a>
                                        <a class="button button-light button-small" href="<?php echo e(route('mahasiswa.edit', $student)); ?>">Edit</a>
                                        <form method="POST" action="<?php echo e(route('mahasiswa.destroy', $student)); ?>" onsubmit="return confirm('Hapus data mahasiswa ini?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button class="button button-danger button-small" type="submit">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="6"><div class="empty-state"><strong>Mahasiswa tidak ditemukan</strong>Coba periksa nama atau NIM yang dicari.</div></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php if($mahasiswa->hasPages()): ?>
                <div class="pagination-wrap">
                    <span>Menampilkan <?php echo e($mahasiswa->firstItem()); ?>–<?php echo e($mahasiswa->lastItem()); ?> dari <?php echo e($mahasiswa->total()); ?> mahasiswa</span>
                    <?php echo e($mahasiswa->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\horizon-library\resources\views/mahasiswa/index.blade.php ENDPATH**/ ?>