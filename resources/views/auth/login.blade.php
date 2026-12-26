@extends('frontend_layout')

@section('content')

<section class="breadcrumb-area" style="position: relative; overflow: hidden;">
    <div class="ratio-container" style="position: relative; width: 100%; padding-top: 15.625%;">
        <img src="https://images.pexels.com/photos/996329/pexels-photo-996329.jpeg?auto=compress&cs=tinysrgb&w=1920" 
             alt="Account Banner" 
             style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; filter: brightness(0.6);">
    </div>

    <div class="container" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 2; width: 100%;">
        <div class="breadcrumb-index text-center">
            <ul class="breadcrumb-list list-unstyled d-flex justify-content-center align-items-center mb-2 p-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}" title="Back to the home page" style="color: #fff; text-decoration: none; text-transform: uppercase;">Home</a>
                </li>
                <li class="mx-2 text-white-50">-</li>
                <li class="breadcrumb-item">
                    <span style="color: #fff; text-transform: uppercase;">Account</span>
                </li>
            </ul>
            <div class="breadcrumb-title">
                <h1 class="m-0 text-white fw-bold text-uppercase" style="font-size: 42px; letter-spacing: 1px;">Account</h1>
            </div>
        </div>
    </div>
</section>

<section class="customer-page py-5 my-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                
                <div class="acc-form bg-light p-5 rounded shadow-sm border">
                    
                    <div class="text-center mb-4">
                        <h2 class="fw-bold text-uppercase">Login Account</h2>
                        <p class="text-muted small">Please enter your email and password.</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Email address</label>
                            <input type="email" name="email" class="form-control rounded-0 py-2" placeholder="Email address" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Password</label>
                            <input type="password" name="password" class="form-control rounded-0 py-2" placeholder="Password" required>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4 small">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label text-muted" for="remember">Remember me</label>
                            </div>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-decoration-none text-muted">Forgot password?</a>
                            @endif
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-dark rounded-0 py-2 text-uppercase fw-bold">Sign In</button>
                            <a href="{{ route('register') }}" class="btn btn-outline-dark rounded-0 py-2 text-uppercase fw-bold">Create Account</a>
                        </div>
                           <div class="mt-3">
    <a href="{{ route('auth.google') }}" class="btn btn-outline-dark w-100 d-flex align-items-center justify-content-center gap-2" style="border-color: #ddd;">
        <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google" style="width: 20px;">
        <span>Sign in with Google</span>
    </a>
</div>
                    </form>

                </div>

            </div>
        </div>
    </div>
</section>

<style>
    @media(max-width: 768px){
        .ratio-container {
            padding-top: 40% !important;
        }
        .breadcrumb-title h1 {
            font-size: 28px !important;
        }
    }
</style>

@endsection