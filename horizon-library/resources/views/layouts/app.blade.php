<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | LIBRARY</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>{!! file_get_contents(resource_path('css/app.css')) !!}</style>
    @endif
</head>
<body>
    @php($isAdmin = auth()->user()->role === 'admin')
    <div class="app-shell">
        <aside class="sidebar" id="app-sidebar">
            <a class="brand" href="{{ route('dashboard') }}">
                <span class="brand-mark"><img src="{{ asset('images/horizon-library-mark.svg') }}" alt=""></span>
                <span><span class="brand-name">LIBRARY</span><span class="brand-caption">Campus Library</span></span>
            </a>

            <div class="nav-label">Menu utama</div>
            <nav class="side-nav" aria-label="Navigasi utama">
                <a class="nav-link {{ request()->routeIs('dashboard', 'user.dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <span class="nav-icon">D</span>Dashboard
                </a>

                <details class="nav-group {{ request()->routeIs('books.*', 'categories.*') ? 'nav-group-active' : '' }}"
                    {{ request()->routeIs('books.*', 'categories.*') ? 'open' : '' }}>
                    <summary class="nav-group-toggle"><span class="nav-icon">B</span>Koleksi Buku<span class="nav-chevron"></span></summary>
                    <div class="nav-submenu">
                        <a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}" href="{{ $isAdmin ? route('books.manage') : route('books.index') }}">{{ $isAdmin ? 'Daftar Buku' : 'Data Buku' }}</a>
                        @if ($isAdmin)
                            <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">Kategori</a>
                        @else
                            <a class="nav-link {{ request()->fullUrlIs(route('books.index').'?favorites=1') ? 'active' : '' }}" href="{{ route('books.index', ['favorites' => 1]) }}">Buku Favorit</a>
                        @endif
                    </div>
                </details>

                @if ($isAdmin)
                    <details class="nav-group {{ request()->routeIs('admin.users.*', 'mahasiswa.*', 'dosen.*') ? 'nav-group-active' : '' }}"
                        {{ request()->routeIs('admin.users.*', 'mahasiswa.*', 'dosen.*') ? 'open' : '' }}>
                        <summary class="nav-group-toggle"><span class="nav-icon">P</span>Pengguna<span class="nav-chevron"></span></summary>
                        <div class="nav-submenu">
                            <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Data Pengguna</a>
                            <a class="nav-link {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}" href="{{ route('mahasiswa.index') }}">Mahasiswa</a>
                            <a class="nav-link {{ request()->routeIs('dosen.*') ? 'active' : '' }}" href="{{ route('dosen.index') }}">Dosen</a>
                        </div>
                    </details>

                    <details class="nav-group {{ request()->routeIs('borrowings.*', 'returns.*', 'admin.fines.*') ? 'nav-group-active' : '' }}"
                        {{ request()->routeIs('borrowings.*', 'returns.*', 'admin.fines.*') ? 'open' : '' }}>
                        <summary class="nav-group-toggle"><span class="nav-icon">S</span>Sirkulasi<span class="nav-chevron"></span></summary>
                        <div class="nav-submenu">
                            <a class="nav-link {{ request()->routeIs('borrowings.*') ? 'active' : '' }}" href="{{ route('borrowings.index') }}">Peminjaman</a>
                            <a class="nav-link {{ request()->routeIs('returns.*') ? 'active' : '' }}" href="{{ route('returns.index') }}">Pengembalian</a>
                            <a class="nav-link {{ request()->routeIs('admin.fines.*') ? 'active' : '' }}" href="{{ route('admin.fines.index') }}">Denda</a>
                        </div>
                    </details>

                    <details class="nav-group {{ request()->routeIs('guestbook.*', 'admin.reviews.*', 'admin.reports.*') ? 'nav-group-active' : '' }}"
                        {{ request()->routeIs('guestbook.*', 'admin.reviews.*', 'admin.reports.*') ? 'open' : '' }}>
                        <summary class="nav-group-toggle"><span class="nav-icon">L</span>Layanan<span class="nav-chevron"></span></summary>
                        <div class="nav-submenu">
                            <a class="nav-link {{ request()->routeIs('guestbook.*') ? 'active' : '' }}" href="{{ route('guestbook.index') }}">Buku Tamu</a>
                            <a class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}" href="{{ route('admin.reviews.index') }}">Ulasan Buku</a>
                            <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">Laporan</a>
                        </div>
                    </details>
                @else
                    <details class="nav-group {{ request()->routeIs('user.*', 'borrowings.*', 'guestbook.*') ? 'nav-group-active' : '' }}"
                        {{ request()->routeIs('user.*', 'borrowings.*', 'guestbook.*') ? 'open' : '' }}>
                        <summary class="nav-group-toggle"><span class="nav-icon">S</span>Sirkulasi<span class="nav-chevron"></span></summary>
                        <div class="nav-submenu">
                            <a class="nav-link {{ request()->routeIs('user.borrowings') ? 'active' : '' }}" href="{{ route('user.borrowings') }}">Peminjaman Aktif</a>
                            <a class="nav-link {{ request()->routeIs('user.transactions') ? 'active' : '' }}" href="{{ route('user.transactions') }}">Riwayat Transaksi</a>
                            <a class="nav-link {{ request()->routeIs('user.fines') ? 'active' : '' }}" href="{{ route('user.fines') }}">Denda</a>
                        </div>
                    </details>
                    <a class="nav-link {{ request()->routeIs('guestbook.*') ? 'active' : '' }}" href="{{ route('guestbook.index') }}">
                        <span class="nav-icon">T</span>Buku Tamu
                    </a>
                @endif
            </nav>

            <div class="nav-label">Akun</div>
            <nav class="side-nav" aria-label="Navigasi akun">
                <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                    <span class="nav-icon">A</span>Profil Saya
                </a>
                <a class="nav-link {{ request()->routeIs('password.*') ? 'active' : '' }}" href="{{ route('password.edit') }}">
                    <span class="nav-icon">K</span>Ubah Password
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="nav-link nav-logout" type="submit"><span class="nav-icon">↪</span>Logout</button>
                </form>
            </nav>

            <div class="sidebar-bottom">
                <strong>{{ auth()->user()->nama }}</strong>
                {{ $isAdmin ? 'Administrator' : ucfirst(auth()->user()->role) }} · LIBRARY
            </div>
        </aside>
        <button class="mobile-scrim" id="sidebar-scrim" type="button" aria-label="Tutup menu"></button>

        <div class="main-shell">
            <header class="topbar">
                <div class="topbar-left">
                    <button class="menu-toggle" id="menu-toggle" type="button" aria-label="Buka menu" aria-controls="app-sidebar" aria-expanded="false">☰</button>
                    <div>
                        <div class="topbar-kicker">LIBRARY · {{ $isAdmin ? 'ADMINISTRATOR' : 'PORTAL PENGGUNA' }}</div>
                        <h1 class="topbar-title">@yield('title', 'Dashboard')</h1>
                    </div>
                </div>
                <div class="topbar-right">
                    <span class="topbar-note">Halo, {{ auth()->user()->nama }}</span>
                    <a class="button button-light button-small" href="{{ route('profile.edit') }}">Akun Saya</a>
                </div>
            </header>

            <main class="page-wrap">
                @if (session('success'))
                    <div class="alert" role="status">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-error" role="alert">{{ session('error') }}</div>
                @endif
                @yield('content')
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
