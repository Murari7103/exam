
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Authentication') | Stenoveer
    </title>

    <meta name="description"
          content="Stenoveer - Competitive Examination Preparation Platform">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <style>
        :root {
            --stenoveer-primary: #172554;
            --stenoveer-blue: #2563eb;
            --stenoveer-accent: #f59e0b;
            --stenoveer-bg: #f8fafc;
            --stenoveer-text: #1e293b;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--stenoveer-bg);
            color: var(--stenoveer-text);
            min-height: 100vh;
            margin: 0;
        }

        .auth-navbar {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 15px 0;
        }

        .auth-logo {
            max-width: 190px;
            max-height: 55px;
            object-fit: contain;
        }

        .auth-main {
            min-height: calc(100vh - 85px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 15px;
        }

        .auth-card {
            width: 100%;
            max-width: 480px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 35px;
            box-shadow: 0 10px 35px rgba(23, 37, 84, 0.06);
        }

        .auth-title {
            color: var(--stenoveer-primary);
            font-weight: 800;
        }

        .auth-subtitle {
            color: #64748b;
            font-size: 14px;
        }

        .btn-stenoveer {
            background: var(--stenoveer-blue);
            color: #ffffff;
            border: none;
            font-weight: 600;
            padding: 12px 20px;
            border-radius: 8px;
        }

        .btn-stenoveer:hover {
            background: var(--stenoveer-primary);
            color: #ffffff;
        }

        .form-control {
            min-height: 46px;
            border-radius: 8px;
            border-color: #cbd5e1;
        }

        .form-control:focus {
            border-color: var(--stenoveer-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .auth-link {
            color: var(--stenoveer-blue);
            font-weight: 600;
            text-decoration: none;
        }

        .auth-link:hover {
            text-decoration: underline;
        }

        .auth-footer {
            color: #64748b;
            font-size: 13px;
            text-align: center;
            margin-top: 25px;
        }

        @media (max-width: 576px) {
            .auth-card {
                padding: 25px 20px;
            }

            .auth-main {
                padding: 25px 12px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- Header -->
    <header class="auth-navbar">
        <div class="container">
            <a href="{{ url('/') }}" class="text-decoration-none">
                <img
                    src="{{ asset('images/stenoveer-logo.png') }}"
                    alt="Stenoveer"
                    class="auth-logo"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';"
                >

                <span class="fw-bold fs-4"
                      style="color: #172554; display:none;">
                    Stenoveer
                </span>
            </a>
        </div>
    </header>

    <!-- Authentication Content -->
    <main class="auth-main">

        @yield('content')

    </main>

    <!-- Footer -->
    <footer class="container pb-3">
        <div class="auth-footer">
            &copy; {{ date('Y') }} Stenoveer.
            All Rights Reserved.
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>

    @stack('scripts')

</body>
</html>
