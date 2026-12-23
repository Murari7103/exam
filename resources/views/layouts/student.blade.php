<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Student Dashboard') | Stenoveer</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    @stack('styles')

    <style>
        :root {
            --student-primary: #2563eb;
            --student-dark: #172554;
            --student-sidebar: #ffffff;
            --student-bg: #f5f7fb;
            --student-text: #334155;
            --student-muted: #64748b;
            --student-border: #e8edf5;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--student-bg);
            color: var(--student-text);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
        }

        .student-app {
            min-height: 100vh;
        }

        /* Sidebar */

        .student-sidebar {
            width: 255px;
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 1050;
            background: var(--student-sidebar);
            border-right: 1px solid var(--student-border);
            display: flex;
            flex-direction: column;
            transition: transform .3s ease;
        }

        .student-sidebar-brand {
            height: 78px;
            padding: 18px 24px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid var(--student-border);
        }

        .student-sidebar-brand img {
            max-width: 165px;
            max-height: 45px;
            object-fit: contain;
        }

        .student-sidebar-brand .brand-fallback {
            font-size: 21px;
            font-weight: 800;
            color: var(--student-dark);
        }

        .sidebar-nav {
            padding: 25px 15px;
            flex: 1;
            overflow-y: auto;
        }

        .sidebar-label {
            display: block;
            padding: 0 12px;
            margin: 0 0 12px;
            color: #94a3b8;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 13px;
            margin-bottom: 5px;
            border-radius: 8px;
            color: var(--student-muted);
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: .2s ease;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: #eff6ff;
            color: var(--student-primary);
        }

        .sidebar-link .nav-icon {
            width: 21px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-bottom {
            padding: 16px;
            border-top: 1px solid var(--student-border);
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px;
        }

        .sidebar-avatar {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;
            font-weight: 800;
        }

        .sidebar-user-info {
            min-width: 0;
        }

        .sidebar-user-info strong,
        .sidebar-user-info small {
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .sidebar-user-info strong {
            color: var(--student-dark);
            font-size: 12px;
        }

        .sidebar-user-info small {
            color: var(--student-muted);
            font-size: 10px;
            margin-top: 3px;
        }

        /* Main area */

        .student-main {
            min-height: 100vh;
            margin-left: 255px;
        }

        .student-header {
            height: 78px;
            padding: 0 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fff;
            border-bottom: 1px solid var(--student-border);
        }

        .header-title {
            color: var(--student-dark);
            font-size: 16px;
            font-weight: 800;
            margin: 0;
        }

        .header-subtitle {
            color: var(--student-muted);
            font-size: 11px;
            margin-top: 4px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .header-welcome {
            color: var(--student-muted);
            font-size: 12px;
        }

        .header-welcome strong {
            color: var(--student-dark);
        }

        .header-avatar {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;
            font-weight: 800;
        }

        .student-content {
            padding: 25px 30px;
        }

        .sidebar-toggle {
            display: none;
            border: 0;
            background: transparent;
            color: var(--student-dark);
            font-size: 24px;
            padding: 0;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 1040;
            background: rgba(15, 23, 42, .45);
        }

        /* Responsive */

        @media (max-width: 991px) {
            .student-sidebar {
                transform: translateX(-100%);
            }

            .student-sidebar.is-open {
                transform: translateX(0);
            }

            .student-main {
                margin-left: 0;
            }

            .sidebar-toggle {
                display: block;
            }

            .sidebar-overlay.is-visible {
                display: block;
            }

            .student-header {
                padding: 0 20px;
            }

            .student-content {
                padding: 22px 20px;
            }
        }

        @media (max-width: 575px) {
            .student-header {
                height: 68px;
                padding: 0 14px;
            }

            .student-content {
                padding: 18px 12px;
            }

            .header-welcome {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="student-app">

    {{-- Sidebar --}}
    <aside class="student-sidebar" id="studentSidebar">

        <div class="student-sidebar-brand">
            <a href="{{ route('student.dashboard') }}">
                <img
                    src="{{ asset('images/stenoveer-logo.png') }}"
                    alt="Stenoveer"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
                >
                <span class="brand-fallback" style="display:none;">STENOVEER</span>
            </a>
        </div>

        <nav class="sidebar-nav">

            <span class="sidebar-label">Main Menu</span>

            <a href="{{ route('student.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                <span class="nav-icon">⌂</span>
                Dashboard
            </a>

            <a href="{{ route('student.dashboard') }}#available-tests"
               class="sidebar-link">
                <span class="nav-icon">▤</span>
                Mock Tests
            </a>

            <a href="{{ route('student.dashboard') }}#recent-activity"
               class="sidebar-link">
                <span class="nav-icon">◷</span>
                My Results
            </a>

            <span class="sidebar-label mt-4">Account</span>

          <a href="{{ route('student.profile') }}"
   class="sidebar-link {{ request()->routeIs('student.profile') ? 'active' : '' }}">
    <span class="nav-icon">◎</span>
    My Profile
</a>
            <a href="#" class="sidebar-link">
                <span class="nav-icon">⚙</span>
                Settings
            </a>

        </nav>

        <div class="sidebar-bottom">

            <div class="sidebar-user">
                <div class="sidebar-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="sidebar-user-info">
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>Student Account</small>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                        class="sidebar-link w-100 border-0 bg-transparent text-start mt-2"
                        style="color:#dc2626;">
                    <span class="nav-icon">↪</span>
                    Logout
                </button>
            </form>

        </div>

    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- Main Content --}}
    <main class="student-main">

        <header class="student-header">

            <div class="d-flex align-items-center gap-3">
                <button class="sidebar-toggle"
                        id="sidebarToggle"
                        type="button"
                        aria-label="Toggle navigation"
                        aria-expanded="false">
                    ☰
                </button>

                <div>
                    <h1 class="header-title">@yield('page-heading', 'Student Dashboard')</h1>
                    <div class="header-subtitle">Welcome to your learning portal</div>
                </div>
            </div>

            <div class="header-right">
                <div class="header-welcome">
                    Hello, <strong>{{ auth()->user()->name }}</strong>
                </div>

                <div class="header-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>

        </header>

        <section class="student-content">
            @yield('content')
        </section>

    </main>

</div>

<script>
    const sidebar = document.getElementById('studentSidebar');
    const toggle = document.getElementById('sidebarToggle');
    const overlay = document.getElementById('sidebarOverlay');

    function closeSidebar() {
        sidebar.classList.remove('is-open');
        overlay.classList.remove('is-visible');
        toggle.setAttribute('aria-expanded', 'false');
    }

    toggle.addEventListener('click', function () {
        const isOpen = sidebar.classList.toggle('is-open');

        overlay.classList.toggle('is-visible', isOpen);
        toggle.setAttribute('aria-expanded', String(isOpen));
    });

    overlay.addEventListener('click', closeSidebar);

    document.querySelectorAll('.student-sidebar .sidebar-link').forEach(link => {
        link.addEventListener('click', function () {
            if (window.innerWidth <= 991) {
                closeSidebar();
            }
        });
    });
</script>

@stack('scripts')

</body>
</html>
