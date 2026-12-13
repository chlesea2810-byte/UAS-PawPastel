<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PawPastel - Hewan Peliharaan')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datatables.min.css') }}">
    <style>
        body {
            background-color: #FFF8F5;
            color: #3D2C2E;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
        }
        .pastel-wrapper {
            min-height: 80vh;
            padding: 24px 0;
        }
        .pastel-box {
            background: #FFFFFF;
            border: 2px solid #FFD6E0;
            border-radius: 20px;
            box-shadow: 0 8px 24px rgba(255, 175, 196, 0.18);
        }
        .btn-pastel-pink {
            background-color: #FF9EBB;
            color: #3D2C2E;
            border: none;
            border-radius: 999px;
            font-weight: 600;
        }
        .btn-pastel-pink:hover {
            background-color: #FF82A9;
            color: #2B1E20;
        }
        .btn-pastel-mint {
            background-color: #B8F2E6;
            color: #264653;
            border: none;
            border-radius: 999px;
            font-weight: 600;
        }
        .btn-pastel-mint:hover {
            background-color: #9EE6D8;
        }
        .btn-pastel-sky {
            background-color: #BDE0FE;
            color: #1D3557;
            border: none;
            border-radius: 999px;
            font-weight: 600;
        }
        .btn-pastel-peach {
            background-color: #FFD6A5;
            color: #4A3525;
            border: none;
            border-radius: 999px;
            font-weight: 600;
        }
    </style>
    @yield('styles')
</head>
<body>
    @include('partials.header')

    <main class="pastel-wrapper">
        <div class="container">
            @if(session('success'))
                <div class="alert border-0 rounded-4 fw-semibold mb-4" style="background-color: #B8F2E6; color: #1F4E5F;">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    @include('partials.footer')

    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.3.6.1.js') }}"></script>
    <script src="{{ asset('assets/js/datatables.min.js') }}"></script>
    @yield('scripts')
</body>
</html>