<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SCKP Company Profile</title>

    <link rel="stylesheet" href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">

    <!-- CSS LANGSUNG DI SINI -->
    <style>
    body {
        background-color: #eef1f5;
        font-family: 'Segoe UI', sans-serif;
    }

    /* NAVBAR */
    .navbar {
        background: linear-gradient(90deg, #0f2027, #203a43, #2c5364);
    }

    .navbar .nav-link {
        color: #ddd !important;
    }

    .navbar .nav-link:hover {
        color: #ffffff !important;
    }

    /* HERO */
    .hero {
        background: linear-gradient(135deg, #1e3c72, #2a5298);
        color: white;
        padding: 100px 20px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }

    /* CARD */
    .card {
        border: none;
        border-radius: 15px;
        transition: 0.3s;
        background: #ffffff;
    }

    .card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    }

    /* BUTTON */
    .btn-primary {
        background: linear-gradient(135deg, #1e3c72, #2a5298);
        border: none;
        border-radius: 30px;
        padding: 10px 25px;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #2a5298, #1e3c72);
    }

    /* FOOTER */
    footer {
        background: #0f2027;
        color: #ccc;
        font-size: 14px;
    }

    .service-card {
    transition: 0.3s;
}

.service-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.2);
}
</style>
</head>

<body class="d-flex flex-column min-vh-100">

    @include('layouts.navbar')

    <div class="container mt-4 flex-grow-1">
        @yield('content')
    </div>

    @include('layouts.footer')

    <script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>