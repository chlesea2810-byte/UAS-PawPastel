@extends('layouts.app')

@section('title', 'Login Admin - PawPastel')

@section('styles')
<style>
    .login-card {
        background: #FFFFFF;
        border: 2px solid #FFD6E0;
        border-radius: 22px;
        padding: 32px;
        box-shadow: 0 8px 24px rgba(255, 158, 187, 0.2);
    }
    .login-title {
        color: #3D2C2E;
        font-weight: 800;
    }
</style>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="login-card">
            <h3 class="login-title text-center mb-1">Login Admin</h3>
            <p class="text-center text-muted small mb-4">Masuk menggunakan username dan password</p>

            @if($errors->any())
                <div class="alert alert-danger rounded-3 small">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Username</label>
                    <input type="text" name="username" class="form-control rounded-3" value="{{ old('username') }}" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control rounded-3" required>
                </div>
                <button type="submit" class="btn btn-pastel-pink w-100 py-2">Login</button>
            </form>
        </div>
    </div>
</div>
@endsection