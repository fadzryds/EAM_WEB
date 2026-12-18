<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" href="{{ asset('assets/images/Logo.webp') }}" type="image/x-icon">

    <title>@yield('title', 'Dashboard EAM JDN')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    {{-- font dimuat tanpa menahan tampilnya halaman --}}
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap"></noscript>

    <link rel="stylesheet" href="{{ asset('assets/css/admin/dashboard.css') }}?v=3">
    <link rel="stylesheet" href="{{ asset('assets/css/admin/maintenance.css') }}?v=2">
    <link rel="stylesheet" href="{{ asset('assets/css/admin/inventory.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('assets/css/admin/inventory-detail.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('assets/css/admin/inventory-edit.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('assets/css/admin/inventory-unit-edit.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('assets/css/admin/inventory-unit-show.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('assets/css/profile/profile.css') }}?v=1">

    <link rel="stylesheet" href="{{ asset('assets/css/navbar/navbar.css') }}?v=1">

    <link rel="stylesheet" href="{{ asset('assets/css/admin/management.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('assets/css/admin/employee-crud.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('assets/css/admin/user-crud.css') }}?v=1">

    <link rel="stylesheet" href="{{ asset('assets/css/admin/department.css') }}?v=1">

    <link rel="stylesheet" href="{{ asset('assets/css/admin/instalasi.css') }}">
</head>
<body>

    <div class="loading-bar" aria-hidden="true"></div>

    <nav class="navbar">

        {{-- LOGO --}}
        <a href="{{ route('admin.dashboard') }}" class="brand">
            <img src="{{ asset('assets/images/Logo.webp') }}" alt="Logo Java Digital Nusantara" width="172" height="62" decoding="async">
        </a>

        {{-- NAVIGATION MENU --}}
        <div class="nav-menu">
            {{-- menu halaman yang sedang dibuka otomatis hijau --}}
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('admin.maintenance.index') }}" class="{{ request()->routeIs('admin.maintenance*') ? 'active' : '' }}">Maintenance</a>
            <a href="{{ route('admin.inventory.index') }}" class="{{ request()->routeIs('admin.inventory*') ? 'active' : '' }}">Inventory</a>
            <a href="{{ route('admin.employee.index') }}" class="{{ request()->routeIs('admin.employee*') ? 'active' : '' }}">Employee</a>
            <a href="{{ route('admin.departments.index') }}" class="{{ request()->routeIs('admin.department*') ? 'active' : '' }}">Department</a>
            <a href="{{ route('admin.instalasi.index') }}" class="{{ request()->routeIs('admin.instalasi*') ? 'active' : '' }}">Installasi</a>
            <a href="#" class="{{ request()->routeIs('admin.purchasing*') ? 'active' : '' }}">Purchasing</a>
            <a href="#" class="{{ request()->routeIs('admin.reports*') ? 'active' : '' }}">Reports</a>
        </div>

        {{-- RIGHT NAVIGATION --}}
        <div class="nav-right">

            <button type="button" class="notification-button" title="Notifikasi">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/>
                    <path d="M13.7 21a2 2 0 0 1-3.4 0"/>
                </svg>
                <span class="notification-dot"></span>
            </button>

            <details class="profile-dropdown">
                <summary class="profile">
                    <span class="profile-avatar">
                        {{ strtoupper(substr(auth()->user()->username ?? 'U', 0, 1)) }}
                    </span>

                    <span class="profile-name">
                        {{ auth()->user()->username ?? 'User' }}
                    </span>

                    <svg class="dropdown-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </summary>

                <div class="dropdown-menu">
                    <div class="dropdown-user">
                        <strong>{{ auth()->user()->username ?? 'User' }}</strong>
                        <small>{{ auth()->user()->email ?? '' }}</small>
                    </div>

                    <div class="dropdown-divider"></div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-logout">
                            <span>↪</span>
                            Logout
                        </button>
                    </form>
                </div>
            </details>

            <button
                type="button"
                class="settings-button"
                title="Pengaturan"
                aria-label="Pengaturan"
                onclick="window.location.href='{{ route('profile.index') }}'"
            >
                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.7"
                     stroke-linecap="round"
                     stroke-linejoin="round">
            
                    <path d="M12.2 2h-.4a2 2 0 0 0-2 2v.2a2 2 0 0 1-1 1.7l-.4.3a2 2 0 0 1-2 0l-.2-.1a2 2 0 0 0-2.7.7l-.2.4a2 2 0 0 0 .7 2.7l.2.1a2 2 0 0 1 1 1.7v.5a2 2 0 0 1-1 1.7l-.2.1a2 2 0 0 0-.7 2.7l.2.4a2 2 0 0 0 2.7.7l.2-.1a2 2 0 0 1 2 0l.4.3a2 2 0 0 1 1 1.7v.2a2 2 0 0 0 2 2h.4a2 2 0 0 0 2-2v-.2a2 2 0 0 1 1-1.7l.4-.3a2 2 0 0 1 2 0l.2.1a2 2 0 0 0 2.7-.7l.2-.4a2 2 0 0 0-.7-2.7l-.2-.1a2 2 0 0 1-1-1.7v-.5a2 2 0 0 1 1-1.7l.2-.1a2 2 0 0 0 .7-2.7l-.2-.4a2 2 0 0 0-2.7-.7l-.2.1a2 2 0 0 1-2 0l-.4-.3a2 2 0 0 1-1-1.7V4a2 2 0 0 0-2-2Z"/>
            
                    <circle cx="12" cy="12" r="3"/>
                </svg>
            </button>

        </div>

    </nav>

    <main class="content">
        @yield('content')
    </main>

    <script>
        const menu = document.querySelectorAll('.nav-menu a');
        const loadingBar = document.querySelector('.loading-bar');

        // Menu yang diklik langsung jadi hijau
        menu.forEach(link => link.addEventListener('click', event => {
            if (link.getAttribute('href') === '#') event.preventDefault();
            menu.forEach(item => item.classList.remove('active'));
            link.classList.add('active');
        }));

        // Animasi saat card diklik
        document.querySelectorAll('.stat-card, .panel').forEach(card => {
            card.addEventListener('click', () => {
                card.classList.remove('is-clicked');
                void card.offsetWidth; // supaya animasi bisa diulang
                card.classList.add('is-clicked');
            });
            card.addEventListener('animationend', () => card.classList.remove('is-clicked'));
        });

        // Garis loading saat pindah halaman atau kirim form
        document.addEventListener('click', event => {
            const link = event.target.closest('a[href]');
            if (!link || event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || link.target === '_blank') return;
            if (!link.getAttribute('href').startsWith('#')) loadingBar.classList.add('is-loading');
        });
        document.addEventListener('submit', () => loadingBar.classList.add('is-loading'));
        window.addEventListener('pageshow', () => loadingBar.classList.remove('is-loading'));
    </script>

</body>
</html>