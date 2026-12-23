
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Panel') | Stenoveer</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <style>
        :root {
            --admin-primary: #4f46e5;
            --admin-primary-dark: #4338ca;
            --admin-sidebar: #111827;
            --admin-sidebar-hover: #1f2937;
            --admin-body: #f5f6fa;
            --admin-text: #1f2937;
            --admin-muted: #9ca3af;
            --admin-border: #e5e7eb;
            --admin-sidebar-width: 260px;
            --admin-header-height: 72px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: var(--admin-body);
            color: var(--admin-text);
        }

        a {
            text-decoration: none;
        }

        /* Sidebar */

        .admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--admin-sidebar-width);
            background: var(--admin-sidebar);
            color: #fff;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            transition: transform .3s ease;
        }

        .admin-brand {
            height: var(--admin-header-height);
            padding: 0 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .admin-brand-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--admin-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 800;
        }

        .admin-brand-name {
            font-size: 21px;
            font-weight: 800;
            color: #fff;
            letter-spacing: -.7px;
        }

        .admin-brand-name span {
            color: #818cf8;
        }

        .admin-sidebar-content {
            padding: 24px 14px;
            overflow-y: auto;
            flex: 1;
        }

        .admin-nav-label {
            color: #6b7280;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.3px;
            padding: 0 12px;
            margin: 16px 0 10px;
            text-transform: uppercase;
        }

        .admin-nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            margin-bottom: 5px;
            border-radius: 8px;
            color: #9ca3af;
            font-size: 13px;
            font-weight: 500;
            transition: .2s ease;
        }

        .admin-nav-link i {
            font-size: 17px;
        }

        .admin-nav-link:hover {
            color: #fff;
            background: var(--admin-sidebar-hover);
        }

        .admin-nav-link.active {
            background: var(--admin-primary);
            color: #fff;
        }

        .admin-sidebar-footer {
            padding: 18px;
            border-top: 1px solid rgba(255,255,255,.08);
        }

        .admin-sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-avatar {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #3730a3;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .admin-user-name {
            font-size: 12px;
            font-weight: 600;
            color: #fff;
        }

        .admin-user-role {
            font-size: 10px;
            color: #9ca3af;
            text-transform: capitalize;
        }

        /* Main Area */

        .admin-main {
            margin-left: var(--admin-sidebar-width);
            min-height: 100vh;
        }

        /* Header */

        .admin-header {
            height: var(--admin-header-height);
            background: #fff;
            border-bottom: 1px solid var(--admin-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .admin-header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .admin-header-title {
            font-size: 17px;
            font-weight: 700;
            margin: 0;
        }

        .admin-header-subtitle {
            font-size: 11px;
            color: #9ca3af;
            margin-top: 3px;
        }

        .admin-menu-toggle {
            display: none;
            width: 38px;
            height: 38px;
            border: 1px solid var(--admin-border);
            border-radius: 8px;
            background: #fff;
            font-size: 20px;
        }

        .admin-header-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .admin-header-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-header-profile .admin-avatar {
            width: 36px;
            height: 36px;
            background: #eef2ff;
            color: var(--admin-primary);
        }

        .admin-header-profile-name {
            font-size: 12px;
            font-weight: 700;
        }

        .admin-header-profile-role {
            font-size: 10px;
            color: #9ca3af;
            text-transform: capitalize;
        }

        .admin-content {
            padding: 30px;
        }

        .admin-alert {
            border: 0;
            border-radius: 10px;
            font-size: 13px;
        }

        /* Mobile */

        .admin-sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.5);
            z-index: 1030;
        }

        @media (max-width: 991px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }

            .admin-sidebar.show {
                transform: translateX(0);
            }

            .admin-sidebar-overlay.show {
                display: block;
            }

            .admin-main {
                margin-left: 0;
            }

            .admin-menu-toggle {
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            .admin-content {
                padding: 22px;
            }
        }

        @media (max-width: 575px) {
            .admin-header {
                padding: 0 15px;
            }

            .admin-content {
                padding: 16px;
            }

            .admin-header-profile-details {
                display: none;
            }

            .admin-header-subtitle {
                display: none;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    @php
        $adminUser = auth()->user();
        $adminInitial = strtoupper(substr($adminUser->name ?? 'A', 0, 1));
    @endphp

    <!-- Mobile Overlay -->
    <div class="admin-sidebar-overlay" id="adminSidebarOverlay"></div>

    <!-- Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">

        <!-- Brand -->
        <a href="{{ route('admin.dashboard') }}" class="admin-brand">
            <div class="admin-brand-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </div>

            <div class="admin-brand-name">
                Steno<span>veer</span>
            </div>
        </a>

        <div class="admin-sidebar-content">

            <div class="admin-nav-label">Main Menu</div>

            <a href="{{ route('admin.dashboard') }}"
               class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i>
                <span>Dashboard</span>
            </a>

            <div class="admin-nav-label">Examination Management</div>

            <a href="{{ route('admin.mock-tests.index') }}"
               class="admin-nav-link {{ request()->routeIs('admin.mock-tests.*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i>
                <span>Mock Tests</span>
            </a>

            <a href="{{ route('admin.questions.index') }}"
               class="admin-nav-link {{ request()->routeIs('admin.questions.*') ? 'active' : '' }}">
                <i class="bi bi-patch-question"></i>
                <span>Question Bank</span>
            </a>

            <a href="{{ route('admin.questions.import') }}"
               class="admin-nav-link {{ request()->routeIs('admin.questions.import*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-arrow-up"></i>
                <span>Import Questions</span>
            </a>

            <div class="admin-nav-label">Account</div>

            <a href="{{ route('home') }}"
               class="admin-nav-link">
                <i class="bi bi-house"></i>
                <span>Visit Website</span>
            </a>

        </div>

        <!-- Sidebar User -->
        <div class="admin-sidebar-footer">
            <div class="admin-sidebar-user">

                <div class="admin-avatar">
                    {{ $adminInitial }}
                </div>

                <div>
                    <div class="admin-user-name">
                        {{ $adminUser->name }}
                    </div>

                    <div class="admin-user-role">
                        {{ str_replace('_', ' ', $adminUser->role) }}
                    </div>
                </div>

            </div>
        </div>

    </aside>


    <!-- Main Content -->
    <main class="admin-main">

        <!-- Header -->
        <header class="admin-header">

            <div class="admin-header-left">

                <button type="button"
                        class="admin-menu-toggle"
                        id="adminMenuToggle"
                        aria-label="Toggle sidebar">
                    <i class="bi bi-list"></i>
                </button>

                <div>
                    <h5 class="admin-header-title">
                        @yield('page-heading', 'Dashboard')
                    </h5>

                    <div class="admin-header-subtitle">
                        Stenoveer Administration
                    </div>
                </div>

            </div>

            <div class="admin-header-right">

                <div class="admin-header-profile">

                    <div class="admin-avatar">
                        {{ $adminInitial }}
                    </div>

                    <div class="admin-header-profile-details">
                        <div class="admin-header-profile-name">
                            {{ $adminUser->name }}
                        </div>

                        <div class="admin-header-profile-role">
                            {{ str_replace('_', ' ', $adminUser->role) }}
                        </div>
                    </div>

                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                            class="btn btn-sm btn-outline-danger"
                            title="Logout">
                        <i class="bi bi-box-arrow-right"></i>
                        <span class="d-none d-sm-inline">Logout</span>
                    </button>
                </form>

            </div>

        </header>


        <!-- Page Content -->
        <section class="admin-content">

            @if(session('success'))
                <div class="alert alert-success admin-alert alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger admin-alert alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger admin-alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

        </section>

    </main>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const sidebar = document.getElementById('adminSidebar');
            const toggle = document.getElementById('adminMenuToggle');
            const overlay = document.getElementById('adminSidebarOverlay');

            function openSidebar() {
                sidebar.classList.add('show');
                overlay.classList.add('show');
            }

            function closeSidebar() {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            }

            if (toggle) {
                toggle.addEventListener('click', function () {
                    if (sidebar.classList.contains('show')) {
                        closeSidebar();
                    } else {
                        openSidebar();
                    }
                });
            }

            if (overlay) {
                overlay.addEventListener('click', closeSidebar);
            }

        });
    </script>

    @stack('scripts')

</body>
</html>
