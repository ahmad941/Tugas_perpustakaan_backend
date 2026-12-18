<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> | LIBRARY</title>
    <?php if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'))): ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php else: ?>
        <style><?php echo file_get_contents(resource_path('css/app.css')); ?></style>
    <?php endif; ?>
</head>
<body>
    <?php ($isAdmin = auth()->user()->role === 'admin'); ?>
    <div class="app-shell">
        <aside class="sidebar" id="app-sidebar">
            <a class="brand" href="<?php echo e(route('dashboard')); ?>">
                <span class="brand-mark"><img src="<?php echo e(asset('images/horizon-library-mark.svg')); ?>" alt=""></span>
                <span><span class="brand-name">LIBRARY</span><span class="brand-caption">Campus Library</span></span>
            </a>

            <div class="nav-label">Menu utama</div>
            <nav class="side-nav" aria-label="Navigasi utama">
                <a class="nav-link <?php echo e(request()->routeIs('dashboard', 'user.dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">
                    <span class="nav-icon">D</span>Dashboard
                </a>

                <details class="nav-group <?php echo e(request()->routeIs('books.*', 'categories.*') ? 'nav-group-active' : ''); ?>"
                    <?php echo e(request()->routeIs('books.*', 'categories.*') ? 'open' : ''); ?>>
                    <summary class="nav-group-toggle"><span class="nav-icon">B</span>Koleksi Buku<span class="nav-chevron"></span></summary>
                    <div class="nav-submenu">
                        <a class="nav-link <?php echo e(request()->routeIs('books.*') ? 'active' : ''); ?>" href="<?php echo e($isAdmin ? route('books.manage') : route('books.index')); ?>"><?php echo e($isAdmin ? 'Daftar Buku' : 'Data Buku'); ?></a>
                        <?php if($isAdmin): ?>
                            <a class="nav-link <?php echo e(request()->routeIs('categories.*') ? 'active' : ''); ?>" href="<?php echo e(route('categories.index')); ?>">Kategori</a>
                        <?php else: ?>
                            <a class="nav-link <?php echo e(request()->fullUrlIs(route('books.index').'?favorites=1') ? 'active' : ''); ?>" href="<?php echo e(route('books.index', ['favorites' => 1])); ?>">Buku Favorit</a>
                        <?php endif; ?>
                    </div>
                </details>

                <?php if($isAdmin): ?>
                    <details class="nav-group <?php echo e(request()->routeIs('admin.users.*', 'mahasiswa.*', 'dosen.*') ? 'nav-group-active' : ''); ?>"
                        <?php echo e(request()->routeIs('admin.users.*', 'mahasiswa.*', 'dosen.*') ? 'open' : ''); ?>>
                        <summary class="nav-group-toggle"><span class="nav-icon">P</span>Pengguna<span class="nav-chevron"></span></summary>
                        <div class="nav-submenu">
                            <a class="nav-link <?php echo e(request()->routeIs('admin.users.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.users.index')); ?>">Data Pengguna</a>
                            <a class="nav-link <?php echo e(request()->routeIs('mahasiswa.*') ? 'active' : ''); ?>" href="<?php echo e(route('mahasiswa.index')); ?>">Mahasiswa</a>
                            <a class="nav-link <?php echo e(request()->routeIs('dosen.*') ? 'active' : ''); ?>" href="<?php echo e(route('dosen.index')); ?>">Dosen</a>
                        </div>
                    </details>

                    <details class="nav-group <?php echo e(request()->routeIs('borrowings.*', 'returns.*', 'admin.fines.*') ? 'nav-group-active' : ''); ?>"
                        <?php echo e(request()->routeIs('borrowings.*', 'returns.*', 'admin.fines.*') ? 'open' : ''); ?>>
                        <summary class="nav-group-toggle"><span class="nav-icon">S</span>Sirkulasi<span class="nav-chevron"></span></summary>
                        <div class="nav-submenu">
                            <a class="nav-link <?php echo e(request()->routeIs('borrowings.*') ? 'active' : ''); ?>" href="<?php echo e(route('borrowings.index')); ?>">Peminjaman</a>
                            <a class="nav-link <?php echo e(request()->routeIs('returns.*') ? 'active' : ''); ?>" href="<?php echo e(route('returns.index')); ?>">Pengembalian</a>
                            <a class="nav-link <?php echo e(request()->routeIs('admin.fines.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.fines.index')); ?>">Denda</a>
                        </div>
                    </details>

                    <details class="nav-group <?php echo e(request()->routeIs('guestbook.*', 'admin.reviews.*', 'admin.reports.*') ? 'nav-group-active' : ''); ?>"
                        <?php echo e(request()->routeIs('guestbook.*', 'admin.reviews.*', 'admin.reports.*') ? 'open' : ''); ?>>
                        <summary class="nav-group-toggle"><span class="nav-icon">L</span>Layanan<span class="nav-chevron"></span></summary>
                        <div class="nav-submenu">
                            <a class="nav-link <?php echo e(request()->routeIs('guestbook.*') ? 'active' : ''); ?>" href="<?php echo e(route('guestbook.index')); ?>">Buku Tamu</a>
                            <a class="nav-link <?php echo e(request()->routeIs('admin.reviews.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.reviews.index')); ?>">Ulasan Buku</a>
                            <a class="nav-link <?php echo e(request()->routeIs('admin.reports.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.reports.index')); ?>">Laporan</a>
                        </div>
                    </details>
                <?php else: ?>
                    <details class="nav-group <?php echo e(request()->routeIs('user.*', 'borrowings.*', 'guestbook.*') ? 'nav-group-active' : ''); ?>"
                        <?php echo e(request()->routeIs('user.*', 'borrowings.*', 'guestbook.*') ? 'open' : ''); ?>>
                        <summary class="nav-group-toggle"><span class="nav-icon">S</span>Sirkulasi<span class="nav-chevron"></span></summary>
                        <div class="nav-submenu">
                            <a class="nav-link <?php echo e(request()->routeIs('user.borrowings') ? 'active' : ''); ?>" href="<?php echo e(route('user.borrowings')); ?>">Peminjaman Aktif</a>
                            <a class="nav-link <?php echo e(request()->routeIs('user.transactions') ? 'active' : ''); ?>" href="<?php echo e(route('user.transactions')); ?>">Riwayat Transaksi</a>
                            <a class="nav-link <?php echo e(request()->routeIs('user.fines') ? 'active' : ''); ?>" href="<?php echo e(route('user.fines')); ?>">Denda</a>
                        </div>
                    </details>
                    <a class="nav-link <?php echo e(request()->routeIs('guestbook.*') ? 'active' : ''); ?>" href="<?php echo e(route('guestbook.index')); ?>">
                        <span class="nav-icon">T</span>Buku Tamu
                    </a>
                <?php endif; ?>
            </nav>

            <div class="nav-label">Akun</div>
            <nav class="side-nav" aria-label="Navigasi akun">
                <a class="nav-link <?php echo e(request()->routeIs('profile.*') ? 'active' : ''); ?>" href="<?php echo e(route('profile.edit')); ?>">
                    <span class="nav-icon">A</span>Profil Saya
                </a>
                <a class="nav-link <?php echo e(request()->routeIs('password.*') ? 'active' : ''); ?>" href="<?php echo e(route('password.edit')); ?>">
                    <span class="nav-icon">K</span>Ubah Password
                </a>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button class="nav-link nav-logout" type="submit"><span class="nav-icon">↪</span>Logout</button>
                </form>
            </nav>

            <div class="sidebar-bottom">
                <strong><?php echo e(auth()->user()->nama); ?></strong>
                <?php echo e($isAdmin ? 'Administrator' : ucfirst(auth()->user()->role)); ?> · LIBRARY
            </div>
        </aside>
        <button class="mobile-scrim" id="sidebar-scrim" type="button" aria-label="Tutup menu"></button>

        <div class="main-shell">
            <header class="topbar">
                <div class="topbar-left">
                    <button class="menu-toggle" id="menu-toggle" type="button" aria-label="Buka menu" aria-controls="app-sidebar" aria-expanded="false">☰</button>
                    <div>
                        <div class="topbar-kicker">LIBRARY · <?php echo e($isAdmin ? 'ADMINISTRATOR' : 'PORTAL PENGGUNA'); ?></div>
                        <h1 class="topbar-title"><?php echo $__env->yieldContent('title', 'Dashboard'); ?></h1>
                    </div>
                </div>
                <div class="topbar-right">
                    <span class="topbar-note">Halo, <?php echo e(auth()->user()->nama); ?></span>
                    <a class="button button-light button-small" href="<?php echo e(route('profile.edit')); ?>">Akun Saya</a>
                </div>
            </header>

            <main class="page-wrap">
                <?php if(session('success')): ?>
                    <div class="alert" role="status"><?php echo e(session('success')); ?></div>
                <?php endif; ?>
                <?php if(session('error')): ?>
                    <div class="alert alert-error" role="alert"><?php echo e(session('error')); ?></div>
                <?php endif; ?>
                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>

    <script>
        const sidebar = document.getElementById('app-sidebar');
        const sidebarScrim = document.getElementById('sidebar-scrim');
        const menuToggle = document.getElementById('menu-toggle');
        const closeSidebar = () => {
            sidebar.classList.remove('is-open');
            sidebarScrim.classList.remove('is-visible');
            menuToggle.setAttribute('aria-expanded', 'false');
        };

        menuToggle.addEventListener('click', () => {
            const isOpen = sidebar.classList.toggle('is-open');
            sidebarScrim.classList.toggle('is-visible', isOpen);
            menuToggle.setAttribute('aria-expanded', String(isOpen));
        });
        sidebarScrim.addEventListener('click', closeSidebar);
        sidebar.querySelectorAll('.nav-link').forEach((link) => link.addEventListener('click', closeSidebar));
    </script>
</body>
</html>
<?php /**PATH C:\laragon\www\horizon-library\resources\views/layouts/app.blade.php ENDPATH**/ ?>