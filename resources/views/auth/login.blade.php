@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="position-relative overflow-hidden radial-gradient min-vh-100 w-100">
    <div class="position-relative z-index-5">
        <div class="row">
            <div class="col-xl-7 col-xxl-8">
                <a href="{{ url('/') }}" class="text-nowrap logo-img d-block px-4 py-9 w-100">
                    <h2>WMS Admin</h2>
                </a>
                <div class="d-none d-xl-flex align-items-center justify-content-center h-n80">
                    <!-- Placeholder image -->
                    <div style="width: 500px; height: 400px; background-color: #f0f0f0; display: flex; align-items: center; justify-content: center; border-radius: 1rem;">
                        <span class="text-muted fs-4">WMS Illustration</span>
                    </div>
                </div>
            </div>
            <div class="col-xl-5 col-xxl-4">
                <div class="authentication-login min-vh-100 bg-body row justify-content-center align-items-center p-4">
                    <div class="auth-max-width col-sm-8 col-md-6 col-xl-7 px-4">
                        <h2 class="mb-1 fs-7 fw-bolder">Welcome to WMS</h2>
                        <p class="mb-7">Warehouse Management System</p>
                        
                        <form action="{{ route('login') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div class="form-check">
                                    <input class="form-check-input primary" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label text-dark fs-3" for="remember">
                                        Remember this Device
                                    </label>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-8 mb-4 rounded-2">Sign In</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
