<style>
    .admin-top-navbar {
        background: linear-gradient(90deg, #FFD6E0 0%, #FFF1C9 50%, #BDE0FE 100%);
        border-bottom: 3px solid #FFFFFF;
    }
    .admin-brand-only {
        font-weight: 800;
        color: #3D2C2E !important;
        letter-spacing: 0.4px;
        font-size: 1.35rem;
        text-decoration: none;
    }
    .btn-admin-logout {
        background-color: #FFD6A5;
        color: #4A3525;
        border: none;
        border-radius: 999px;
        font-weight: 700;
        padding: 6px 16px;
    }
    .btn-admin-logout:hover {
        background-color: #FFC47D;
        color: #362518;
    }
</style>

<nav class="navbar admin-top-navbar py-3">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="navbar-brand admin-brand-only m-0" href="{{ route('admin.home') }}">PawPastel</a>

        @auth
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger">Logout</button>
            </form>
        @endauth
    </div>
</nav>