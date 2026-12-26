@extends('frontend_layout') {{-- veya layouts.app / layouts.guest hangisini kullanıyorsan --}}

@section('content')
<div class="container py-5" style="min-height: 80vh; display: flex; align-items: center;">
    <div class="row w-100 justify-content-center">
        <div class="col-md-6 col-lg-5">
            
            <div class="card border-0 shadow-lg rounded-0">
                <div class="card-body p-5">
                    
                    {{-- 1. LOGO ALANI --}}
                    <div class="text-center mb-4">
                        <a href="{{ route('home') }}" class="text-decoration-none">
                            @if(isset($settings) && $settings->header_logo)
                                <img src="{{ asset($settings->header_logo) }}" alt="LE OUZ" style="height: 50px; object-fit: contain;">
                            @else
                                {{-- Logo yoksa varsayılan veya yazı --}}
                                <img src="{{ asset('img/core-img/Logo.png') }}" alt="LE OUZ" style="height: 50px; object-fit: contain;">
                            @endif
                        </a>
                        <h4 class="fw-bold mt-3 text-uppercase">Reset Password</h4>
                        <p class="text-muted small">Create a new password for your account.</p>
                    </div>

                    {{-- 2. HATA MESAJLARI --}}
                    @if ($errors->any())
                        <div class="alert alert-danger rounded-0 mb-4">
                            <ul class="mb-0 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- 3. ŞİFRE SIFIRLAMA FORMU --}}
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf

                        {{-- Token (Zorunlu Gizli Alan) --}}
                        <input type="hidden" name="token" value="{{ $request->route('token') }}">

                        {{-- Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label small fw-bold text-uppercase">Email Address</label>
                            <input id="email" type="email" class="form-control rounded-0" name="email" value="{{ old('email', $request->email) }}" required autofocus readonly style="background-color: #f8f9fa;">
                        </div>

                        {{-- Yeni Şifre --}}
                        <div class="mb-3">
                            <label for="password" class="form-label small fw-bold text-uppercase">New Password</label>
                            <input id="password" type="password" class="form-control rounded-0" name="password" required autocomplete="new-password" placeholder="Enter new password">
                        </div>

                        {{-- Şifre Tekrar --}}
                        <div class="mb-4">
                            <label for="password-confirm" class="form-label small fw-bold text-uppercase">Confirm Password</label>
                            <input id="password-confirm" type="password" class="form-control rounded-0" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm new password">
                        </div>

                        {{-- Buton --}}
                        <div class="d-grid">
                            <button type="submit" class="btn btn-dark rounded-0 py-2 text-uppercase fw-bold">
                                Reset Password
                            </button>
                        </div>
                    </form>

                </div>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('login') }}" class="text-muted text-decoration-none small hover-link">
                    <i class="bi bi-arrow-left me-1"></i> Back to Login
                </a>
            </div>

        </div>
    </div>
</div>
@endsection