<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin PawPastel')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/dataTables.bootstrap5.min.css') }}">
    <style>
        body {
            background-color: #FFF8F5;
            color: #3D2C2E;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .admin-sidebar {
            background-color: #FFE5EC;
            border-radius: 20px;
            padding: 20px;
            min-height: 75vh;
        }
        .admin-link {
            display: block;
            padding: 10px 14px;
            border-radius: 12px;
            color: #3D2C2E;
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 6px;
        }
        .admin-link:hover, .admin-link.active {
            background-color: #FF9EBB;
            color: #2B1E20;
        }
        .admin-panel {
            background-color: #FFFFFF;
            border: 2px solid #FFD6E0;
            border-radius: 20px;
            padding: 24px;
        }
    </style>
    @yield('styles')
</head>
<body class="is-admin-page">
    @include('partials.admin-navbar')

    <div class="container py-4">
        @if(session('success'))
            <div class="alert border-0 rounded-4 fw-semibold mb-4" style="background-color: #B8F2E6; color: #1F4E5F;">
                {{ session('success') }}
            </div>
        @endif

        <div class="row g-4">
            <div class="col-md-3">
                <div class="admin-sidebar">
                    <h5 class="fw-bold mb-3">Menu Admin</h5>
                    <a href="{{ route('admin.home') }}" class="admin-link {{ request()->routeIs('admin.home') ? 'active' : '' }}">Beranda Admin</a>
                    <a href="{{ route('hewan.index') }}" class="admin-link {{ request()->routeIs('hewan.*') ? 'active' : '' }}">Data Hewan Peliharaan</a>
                    <a href="{{ route('konten.index') }}" class="admin-link {{ request()->routeIs('konten.*') ? 'active' : '' }}">Kelola Profile &amp; About</a>
                    
                </div>
            </div>
            <div class="col-md-9">
                <div class="admin-panel">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    @include('partials.footer')

    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/js/dataTables.bootstrap5.min.js') }}"></script>
    @yield('scripts')
</body>
</html>