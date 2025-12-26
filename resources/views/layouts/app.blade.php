<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Trip Request System</title>

    {{-- Bootstrap core --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    {{-- Icons --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        body {
            background: linear-gradient(135deg, #f5f7fb, #e9f0ff);
            min-height: 100vh;
        }

        .app-wrapper {
            max-width: 1200px;
            margin: 30px auto 40px;
            padding: 0 16px;
        }

        .app-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            padding: 24px 24px 30px;
        }

        /* Animated alert */
        .alert-auto-hide {
            animation: fadeOutAlert 0.5s ease-in-out forwards;
            animation-delay: 3s;
        }

        @keyframes fadeOutAlert {
            to {
                opacity: 0;
                transform: translateY(-5px);
                height: 0;
                margin: 0;
                padding-top: 0;
                padding-bottom: 0;
            }
        }

        /* RESPONSIVE BREAKPOINTS */

        /* Small devices (mobile) */
        @media (max-width: 575.98px) {
            .app-wrapper {
                margin: 12px auto 20px;
                padding: 0 8px;
            }

            .app-card {
                padding: 16px 14px 20px;
                border-radius: 12px;
            }

            .navbar-brand {
                font-size: 1rem;
            }
        }

        /* Medium devices (tablets / iPad) */
        @media (min-width: 576px) and (max-width: 991.98px) {
            .app-wrapper {
                margin: 20px auto 30px;
                max-width: 900px;
            }

            .app-card {
                padding: 20px 18px 26px;
            }
        }

        /* Large devices (MacBook / desktop) */
        @media (min-width: 992px) {
            .app-wrapper {
                margin-top: 30px;
            }
        }
    </style>
</head>
<body>

<div class="app-wrapper">
    <div class="app-card">

        <nav class="navbar navbar-expand-lg navbar-light mb-3" style="border-bottom: 1px solid #edf0f7;">
            <div class="container-fluid px-0">
                <a class="navbar-brand fw-semibold" href="{{ route('trip-requests.index') }}">
                    Vehicle Request Form
                </a>
            </div>
        </nav>

        @if(session('success'))
            <div class="alert alert-success alert-auto-hide">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
