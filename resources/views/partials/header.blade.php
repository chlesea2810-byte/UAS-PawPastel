<style>
    .pastel-navbar {
        background: linear-gradient(90deg, #FFD6E0 0%, #FFF1C9 50%, #BDE0FE 100%);
        border-bottom: 3px solid #FFFFFF;
    }
    .pastel-brand {
        font-weight: 800;
        color: #3D2C2E !important;
        letter-spacing: 0.4px;
    }
    .pastel-nav-link {
        color: #3D2C2E !important;
        font-weight: 600;
        border-radius: 999px;
        padding: 6px 14px !important;
    }
    .pastel-nav-link:hover {
        background-color: rgba(255, 255, 255, 0.7);
    }
    .nav-user-badge {
        background-color: rgba(255, 255, 255, 0.85);
        color: #3D2C2E;
        border-radius: 999px;
        padding: 5px 12px;
        font-size: 0.85rem;
        font-weight: 700;
    }
    body.is-admin-page .nav-user-area {
        display: none !important;
    }
</style>

<nav class="navbar navbar-expand-lg pastel-navbar py-3">
    <div class="container">
        <a class="navbar-brand pastel-brand" href="{{ route('home') }}">PawPastel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPastel">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarPastel">
            <ul class="navbar-nav me-auto gap-1">
                <li class="nav-item"><a class="nav-link pastel-nav-link" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link pastel-nav-link" href="{{ route('hewan.katalog') }}">Data Hewan</a></li>
                <li class="nav-item"><a class="nav-link pastel-nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link pastel-nav-link" href="{{ route('profile') }}">Profile</a></li>
                <li class="nav-item"><a class="nav-link pastel-nav-link" href="{{ route('about') }}">About</a></li>
                @auth
                    <li class="nav-item"><a class="nav-link pastel-nav-link" href="{{ route('hewan.index') }}">Kelola Data Hewan</a></li>
                @endauth
            </ul>

            @unless(request()->is('admin*'))
                <div class="d-flex gap-2 align-items-center nav-user-area">
                    @auth
                        <span class="nav-user-badge">{{ Auth::user()->name ?? Auth::user()->username }}</span>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-pastel-peach px-3">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-sm btn-pastel-pink px-4">Login</a>
                    @endauth
                </div>
            @endunless
        </div>
    </div>
</nav>