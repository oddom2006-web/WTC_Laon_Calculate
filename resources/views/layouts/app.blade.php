<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Loan Calculator')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fb;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #14213d;
        }

        .navbar-brand {
            color: white !important;
            font-weight: bold;
        }

        .main-container {
            max-width: 1150px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
        }

        .btn-primary {
            background: #2563eb;
            border: none;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .form-control, .form-select {
            padding: 11px;
            border-radius: 8px;
        }

        .section-title {
            font-weight: bold;
            color: #14213d;
        }
    </style>
</head>

<body>

        <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">

        <div class="container">

            <a class="navbar-brand" href="{{ route('loans.index') }}">

                <i class="bi bi-calculator"></i>
                Loan Calculator

            </a>

            <div class="navbar-nav ms-auto">

                <a class="nav-link"
                href="{{ route('loans.dashboard') }}">

                    <i class="bi bi-speedometer2"></i>
                    Dashboard

                </a>

                <a class="nav-link"
                href="{{ route('loans.index') }}">

                    <i class="bi bi-calculator"></i>
                    Calculator

                </a>

                <a class="nav-link"
                href="{{ route('loans.history') }}">

                    <i class="bi bi-clock-history"></i>
                    Loan History

                </a>

            </div>

        </div>

    </nav>

    <!-- Page Content -->
    <main class="main-container">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>