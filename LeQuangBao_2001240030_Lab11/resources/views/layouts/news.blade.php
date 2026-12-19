<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">

    <title>@yield('title', 'Lab News')</title>

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">

        <div class="container">

            <a class="navbar-brand fw-bold"
               href="{{ route('tin.index') }}">
                Lab News
            </a>

            <div class="d-flex align-items-center gap-3">

                <a class="text-white text-decoration-none"
                   href="{{ route('tin.index') }}">
                    Tin tức
                </a>

                @auth

                    <a class="text-white text-decoration-none"
                       href="{{ route('admin.home') }}">
                        Admin
                    </a>

                @else

                    <a class="btn btn-outline-light btn-sm"
                       href="{{ route('login') }}">
                        Đăng nhập
                    </a>

                @endauth

            </div>

        </div>

    </nav>

    <main class="container py-4">

        @yield('content')

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>