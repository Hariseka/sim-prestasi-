
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'SIM Prestasi')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f8fafc;
            font-family: Arial, Helvetica, sans-serif;
        }

        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            flex-shrink: 0;
            min-height: 100vh;
            background: #172554;
            color: white;
            transition: width .25s ease, transform .25s ease;
            overflow: hidden;
            z-index: 40;
        }

        .sidebar-header {
            min-height: 82px;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            white-space: nowrap;
        }

        .brand-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border-radius: 10px;
            background: #f97316;
            font-weight: 800;
        }

        .sidebar-menu {
            padding: 20px 12px;
        }

        .sidebar-section {
            margin: 12px 10px;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #94a3b8;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px;
            margin-bottom: 5px;
            border-radius: 9px;
            color: #dbeafe;
            text-decoration: none;
            font-size: 14px;
            white-space: nowrap;
            transition: background .2s;
        }

        .sidebar-link:hover {
            background: rgba(255,255,255,.10);
            color: white;
        }

        .sidebar-link.active {
            background: #2563eb;
            color: white;
            font-weight: 600;
        }

        .nav-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 25px;
            height: 22px;
            flex-shrink: 0;
            color: currentColor;
        }

        .nav-icon svg {
            width: 19px;
            height: 19px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .sidebar-footer {
            padding: 15px;
            margin-top: 25px;
            border-top: 1px solid rgba(255,255,255,.12);
            font-size: 12px;
            color: #cbd5e1;
            white-space: nowrap;
        }

        .app-main {
            min-width: 0;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .app-header {
            height: 70px;
            padding: 0 25px;
            background: white;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .toggle-button {
            width: 40px;
            height: 40px;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            background: white;
            cursor: pointer;
            font-size: 22px;
        }

        .toggle-button:hover {
            background: #eff6ff;
        }

        .header-account {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .account-info {
            text-align: right;
            font-size: 13px;
        }

        .account-name {
            font-weight: 700;
            color: #1e293b;
        }

        .account-role {
            margin-top: 3px;
            color: #64748b;
            font-size: 11px;
        }

        .profile-menu {
            position: relative;
        }

        .profile-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border: 1px solid #cbd5e1;
            border-radius: 50%;
            background: white;
            color: #1e3a8a;
            padding: 0;
            cursor: pointer;
            transition: background .2s, border-color .2s;
        }

        .profile-button:hover,
        .profile-button.active {
            border-color: #93c5fd;
            background: #eff6ff;
        }

        .profile-button svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .profile-dropdown {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            z-index: 60;
            width: 190px;
            padding: 6px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: white;
            box-shadow: 0 12px 28px rgba(15, 23, 42, .16);
        }

        .profile-dropdown[hidden] {
            display: none;
        }

        .profile-dropdown a,
        .profile-dropdown button {
            display: block;
            width: 100%;
            padding: 10px 12px;
            border: 0;
            border-radius: 7px;
            background: transparent;
            color: #334155;
            text-align: left;
            text-decoration: none;
            font: inherit;
            font-size: 13px;
            cursor: pointer;
        }

        .profile-dropdown a:hover,
        .profile-dropdown button:hover {
            background: #f1f5f9;
            color: #1e3a8a;
        }

        .profile-dropdown .profile-logout {
            color: #b91c1c;
        }

        .profile-dropdown .profile-logout:hover {
            background: #fef2f2;
            color: #991b1b;
        }

        .logout-button {
            border: none;
            border-radius: 8px;
            background: #f97316;
            color: white;
            padding: 9px 14px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
        }

        .logout-button:hover {
            background: #ea580c;
        }

        .page-content {
            width: 100%;
            max-width: 1500px;
            margin: 0 auto;
            padding: 25px;
        }

        .sidebar-overlay {
            display: none;
        }

        /* Desktop: sidebar collapse */
       
/* Desktop: sidebar collapse */
@media (min-width: 768px) {

    .sidebar.sidebar-collapsed {
        width: 78px;
        min-width: 78px;
    }

    /* Sembunyikan teks dan judul */
    .sidebar.sidebar-collapsed .nav-label,
    .sidebar.sidebar-collapsed .brand-label,
    .sidebar.sidebar-collapsed .sidebar-section,
    .sidebar.sidebar-collapsed .sidebar-footer {
        display: none !important;
    }

    /* Logo tetap terlihat di tengah */
    .sidebar.sidebar-collapsed .sidebar-header {
        justify-content: center;
        padding: 15px 8px;
    }

    .sidebar.sidebar-collapsed .sidebar-brand {
        justify-content: center;
        width: 100%;
    }

    /* Area menu */
    .sidebar.sidebar-collapsed .sidebar-menu {
        padding: 20px 10px;
    }

    .sidebar.sidebar-collapsed .sidebar-nav {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
    }

    /* Tombol menu hanya menampilkan ikon */
    .sidebar.sidebar-collapsed .sidebar-link {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        padding: 10px;
        margin: 0 auto;
        gap: 0;
    }

    .sidebar.sidebar-collapsed .nav-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        min-width: 30px;
        height: 30px;
    }
}


        /* Mobile: sidebar drawer */
        @media (max-width: 767px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                width: 260px;
                transform: translateX(-100%);
                overflow-y: auto;
            }

            .sidebar.sidebar-open {
                transform: translateX(0);
            }

            .sidebar-overlay.overlay-visible {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 30;
                background: rgba(15, 23, 42, .55);
            }

            .app-header {
                padding: 0 14px;
            }

            .page-content {
                padding: 17px;
            }

            .account-info {
                display: none;
            }
        }



    </style>
</head>

<body>

<div class="app-shell">

    {{-- SIDEBAR --}}
    <aside id="sidebar" class="sidebar">

        <div class="sidebar-header">

            <div class="sidebar-brand">
                <div class="brand-icon">SP</div>

                <div class="brand-label">
                    <p class="font-bold text-sm">SIM PRESTASI</p>
                    <p class="mt-1 text-xs text-blue-200">
                        Sistem Informasi Prestasi
                    </p>
                </div>
            </div>

        </div>

       
<div class="sidebar-menu">

    <p class="sidebar-section">Menu Utama</p>

    {{-- MENU KAPRODI --}}
    @if (strtolower((string) auth()->user()->role) === 'kaprodi')

        <nav class="sidebar-nav">

            <a href="{{ route('kaprodi.dashboard') }}"
               title="Dashboard"
               class="sidebar-link {{ request()->routeIs('kaprodi.dashboard') ? 'active' : '' }}">

                <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/></svg></span>
                <span class="nav-label">Dashboard</span>

            </a>

            <a href="{{ route('kaprodi.prestasi.index') }}"
               title="Data Prestasi"
               class="sidebar-link {{ request()->routeIs('kaprodi.prestasi.*') ? 'active' : '' }}">

                <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/><path d="M8 6H5v2a4 4 0 0 0 4 4M16 6h3v2a4 4 0 0 1-4 4M12 13v4m-4 3h8m-7-3h6"/></svg></span>
                <span class="nav-label">Data Prestasi</span>

            </a>

            <a href="{{ route('kaprodi.dosen.index') }}"
               title="Data Dosen"
               class="sidebar-link {{ request()->routeIs('kaprodi.dosen.*') ? 'active' : '' }}">

                <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="7.5" r="3.5"/><path d="M5 20a7 7 0 0 1 14 0M17 4.5a3.5 3.5 0 0 1 0 6.8M19 14a5.5 5.5 0 0 1 2 4.2"/></svg></span>
                <span class="nav-label">Data Dosen</span>

            </a>

        </nav>

    @endif


    {{-- MENU MAHASISWA --}}
    @if (strtolower((string) auth()->user()->role) === 'mahasiswa')

        <nav class="sidebar-nav">

            <a href="{{ route('mahasiswa.dashboard') }}"
               title="Dashboard"
               class="sidebar-link {{ request()->routeIs('mahasiswa.dashboard') ? 'active' : '' }}">

                <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/></svg></span>
                <span class="nav-label">Dashboard</span>

            </a>

            <a href="{{ route('mahasiswa.prestasi.create') }}"
               title="Unggah Prestasi"
               class="sidebar-link {{ request()->routeIs('mahasiswa.prestasi.create') ? 'active' : '' }}">

                <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg></span>
                <span class="nav-label">Unggah Prestasi</span>

            </a>

            <a href="{{ route('mahasiswa.prestasi.index') }}"
               title="Status Prestasi Saya"
               class="sidebar-link {{ request()->routeIs('mahasiswa.prestasi.index') ? 'active' : '' }}">

                <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/><path d="M8 6H5v2a4 4 0 0 0 4 4M16 6h3v2a4 4 0 0 1-4 4M12 13v4m-4 3h8m-7-3h6"/></svg></span>
                <span class="nav-label">Status Prestasi Saya</span>

            </a>

        </nav>

    @endif
    
    {{-- MENU DOSEN --}}
    @if (strtolower((string) auth()->user()->role) === 'dosen')

    <nav class="sidebar-nav">

        <a href="{{ route('dosen.dashboard') }}"
           title="Dashboard"
           class="sidebar-link {{ request()->routeIs('dosen.dashboard') ? 'active' : '' }}">

            <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/></svg></span>
            <span class="nav-label">Dashboard</span>

        </a>

    </nav>

    @endif

    <nav class="sidebar-nav" aria-label="Akun">
        <a href="{{ route('profile.edit') }}"
           title="Profil Saya"
           class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.5"/><path d="M5 20a7 7 0 0 1 14 0"/></svg></span>
            <span class="nav-label">Profil Saya</span>
        </a>
    </nav>


    {{-- FOOTER SIDEBAR --}}
    <div class="sidebar-footer">
        SIM Prestasi Mahasiswa<br>
        &copy; {{ date('Y') }}
    </div>

</div>
</aside>


    {{-- OVERLAY UNTUK MOBILE --}}
    <div id="sidebarOverlay" class="sidebar-overlay"></div>

    {{-- MAIN CONTENT --}}
    <div class="app-main">

        <header class="app-header">

            <div class="flex items-center gap-3">

                <button
                    type="button"
                    id="sidebarToggle"
                    class="toggle-button"
                    aria-label="Buka atau tutup sidebar"
                    aria-expanded="true">
                    ☰
                </button>

                <div>
                    <p class="text-sm font-bold text-slate-800">
                        SIM Prestasi
                    </p>
                    <p class="text-xs text-slate-500">
                        @yield('header-title', 'Sistem Informasi Prestasi Mahasiswa')
                    </p>
                </div>

            </div>

            <div class="header-account">

                <div class="account-info">
                    <p class="account-name">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="account-role">
                        {{ ucfirst(strtolower(auth()->user()->role)) }}
                    </p>
                </div>

                <div class="profile-menu" id="profileMenu">
                    <button type="button"
                            id="profileTrigger"
                            class="profile-button {{ request()->routeIs('profile.*') ? 'active' : '' }}"
                            aria-label="Buka menu profil"
                            aria-expanded="false"
                            aria-controls="profileDropdown">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 20a7 7 0 0 1 14 0"/></svg>
                    </button>

                    <div id="profileDropdown" class="profile-dropdown" hidden>
                        <a href="{{ route('profile.edit') }}">Detail Profil</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="profile-logout">Keluar</button>
                        </form>
                    </div>
                </div>

            </div>

        </header>

        <main class="page-content">

            @if (session('success'))
                <div class="mb-5 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

        </main>

    </div>

</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const toggle = document.getElementById('sidebarToggle');
    const overlay = document.getElementById('sidebarOverlay');
    const profileMenu = document.getElementById('profileMenu');
    const profileTrigger = document.getElementById('profileTrigger');
    const profileDropdown = document.getElementById('profileDropdown');

    function closeProfileMenu() {
        profileDropdown.hidden = true;
        profileTrigger.setAttribute('aria-expanded', 'false');
    }

    profileTrigger.addEventListener('click', function () {
        const opened = profileDropdown.hidden;
        profileDropdown.hidden = !opened;
        profileTrigger.setAttribute('aria-expanded', opened);
    });

    document.addEventListener('click', function (event) {
        if (!profileMenu.contains(event.target)) {
            closeProfileMenu();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !profileDropdown.hidden) {
            closeProfileMenu();
            profileTrigger.focus();
        }
    });

    function isMobile() {
        return window.innerWidth < 768;
    }

    toggle.addEventListener('click', function () {
        if (isMobile()) {
            sidebar.classList.toggle('sidebar-open');
            overlay.classList.toggle('overlay-visible');

            const opened = sidebar.classList.contains('sidebar-open');

            toggle.setAttribute('aria-expanded', opened);
        } else {
            sidebar.classList.toggle('sidebar-collapsed');

            const expanded = !sidebar.classList.contains('sidebar-collapsed');

            toggle.setAttribute('aria-expanded', expanded);
        }
    });

    overlay.addEventListener('click', function () {
        sidebar.classList.remove('sidebar-open');
        overlay.classList.remove('overlay-visible');
        toggle.setAttribute('aria-expanded', 'false');
    });

    window.addEventListener('resize', function () {
        if (!isMobile()) {
            sidebar.classList.remove('sidebar-open');
            overlay.classList.remove('overlay-visible');
        } else {
            sidebar.classList.remove('sidebar-collapsed');
        }
    });
</script>

</body>
</html>
