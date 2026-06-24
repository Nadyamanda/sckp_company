<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin SCKP - @yield('title')</title>
    <link rel="stylesheet" href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
    <style>
        body { background-color: #eef1f5; font-family: 'Segoe UI', sans-serif; }
        .sidebar {
            background: linear-gradient(180deg, #0f2027, #2c5364);
            min-height: 100vh;
            width: 250px;
            position: fixed;
            top: 0; left: 0;
        }
        .sidebar a {
            color: #ccc;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            transition: 0.2s;
        }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.1); color: #fff; }
        .sidebar .brand {
            color: #fff;
            font-weight: bold;
            font-size: 16px;
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .main-content { margin-left: 250px; padding: 30px; }
        .card { border: none; border-radius: 15px; }
        .btn-primary {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            border: none;
            border-radius: 30px;
            padding: 8px 20px;
        }
        .btn-primary:hover { background: linear-gradient(135deg, #2a5298, #1e3c72); }
        .logout-btn {
            position: absolute; bottom: 0; width: 100%;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        .logout-btn button {
            background: none; border: none; color: #ccc;
            width: 100%; text-align: left;
            padding: 12px 20px; cursor: pointer;
        }
        .logout-btn button:hover { color: #fff; background: rgba(255,255,255,0.1); }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand">⚙️ Admin SCKP</div>
        <a href="{{ url('/admin/dashboard') }}" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">🏠 Dashboard</a>
        <a href="{{ url('/admin/articles') }}" class="{{ request()->is('admin/articles*') ? 'active' : '' }}">📰 Artikel</a>
        <a href="{{ url('/admin/profile') }}" class="{{ request()->is('admin/profile*') ? 'active' : '' }}">🏢 Profil Perusahaan</a>
        <a href="{{ url('/admin/services') }}" class="{{ request()->is('admin/services*') ? 'active' : '' }}">🔧 Layanan</a>
        <div class="logout-btn">
            <form method="POST" action="{{ url('/admin/logout') }}">
                @csrf
                <button type="submit">🚪 Logout</button>
            </form>
        </div>
    </div>

    <div class="main-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>