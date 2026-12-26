@extends('frontend_layout')

@section('content')

<section class="breadcrumb-area" style="position: relative; overflow: hidden;">
    <div class="ratio-container" style="position: relative; width: 100%; padding-top: 15.625%;">
        <img src="https://images.pexels.com/photos/996329/pexels-photo-996329.jpeg?auto=compress&cs=tinysrgb&w=1920" 
             alt="Profile Banner" 
             style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; filter: brightness(0.6);">
    </div>
    <div class="container" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 2; width: 100%;">
        <div class="breadcrumb-index text-center">
            <ul class="breadcrumb-list list-unstyled d-flex justify-content-center align-items-center mb-2 p-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color: #fff; text-decoration: none; text-transform: uppercase;">Home</a></li>
                <li class="mx-2 text-white-50">-</li>
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" style="color: #fff; text-decoration: none; text-transform: uppercase;">Account</a></li>
                <li class="mx-2 text-white-50">-</li>
                <li class="breadcrumb-item"><span style="color: #fff; text-transform: uppercase;">Profile</span></li>
            </ul>
            <div class="breadcrumb-title"><h1 class="m-0 text-white fw-bold text-uppercase">Profile Settings</h1></div>
        </div>
    </div>
</section>

<section class="account-page py-5 my-4">
    <div class="container">
        <div class="row">
            
            <div class="col-lg-3 mb-4">
                <div class="card border-0 shadow-sm rounded-0">
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action py-3 text-muted fw-bold">
                                <i class="bi bi-speedometer2 me-2"></i> Dashboard
                            </a>
                            
                            <a href="{{ route('profile.edit') }}" class="list-group-item list-group-item-action active bg-dark border-0 fw-bold text-uppercase py-3">
                                <i class="bi bi-person-gear me-2"></i> Edit Profile
                            </a>
                            
                            <a href="{{ route('user.orders.index') }}" class="list-group-item list-group-item-action py-3 text-muted fw-bold">
                                <i class="bi bi-box-seam me-2"></i> My Orders
                            </a>

                            @if(Auth::user()->role === 'admin')
                            <a href="{{ route('products.index') }}" class="list-group-item list-group-item-action py-3 text-danger fw-bold bg-light">
                                <i class="bi bi-shield-lock me-2"></i> Admin Panel
                            </a>
                            @endif
                            
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="list-group-item list-group-item-action py-3 text-danger fw-bold w-100 text-start border-0 bg-transparent">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-9">
                
                @if (session('status') === 'profile-updated' || session('status') === 'password-updated')
                    <div class="alert alert-success alert-dismissible fade show rounded-0 mb-4" role="alert">
                        <strong>Success!</strong> Your changes have been saved.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="card border-0 shadow-sm rounded-0 mb-5">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="mb-0 fw-bold text-uppercase">Profile Information</h5>
                        <small class="text-muted">Update your account's profile information and email address.</small>
                    </div>
                    <div class="card-body p-4">
                        <form method="post" action="{{ route('profile.update') }}">
                            @csrf
                            @method('patch')

                            <div class="mb-3">
                                <label class="form-label fw-bold small">Full Name</label>
                                <input type="text" name="name" class="form-control rounded-0" value="{{ old('name', $user->name) }}" required autofocus>
                                @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small">Email Address</label>
                                <input type="email" name="email" class="form-control rounded-0" value="{{ old('email', $user->email) }}" required>
                                @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <button type="submit" class="btn btn-dark rounded-0 px-4">SAVE CHANGES</button>
                        </form>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-0 mb-5">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="mb-0 fw-bold text-uppercase">Update Password</h5>
                        <small class="text-muted">Ensure your account is using a long, random password to stay secure.</small>
                    </div>
                    <div class="card-body p-4">
                        <form method="post" action="{{ route('password.update') }}">
                            @csrf
                            @method('put')

                            <div class="mb-3">
                                <label class="form-label fw-bold small">Current Password</label>
                                <input type="password" name="current_password" class="form-control rounded-0">
                                @error('current_password') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small">New Password</label>
                                <input type="password" name="password" class="form-control rounded-0">
                                @error('password') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small">Confirm Password</label>
                                <input type="password" name="password_confirmation" class="form-control rounded-0">
                                @error('password_confirmation') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <button type="submit" class="btn btn-dark rounded-0 px-4">UPDATE PASSWORD</button>
                        </form>
                    </div>
                </div>

                <div class="card border border-danger bg-white rounded-0">
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-danger text-uppercase">Delete Account</h5>
                        <p class="text-muted small">Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.</p>
                        
                        <button type="button" class="btn btn-danger rounded-0" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                            DELETE ACCOUNT
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-0 border-0">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title fw-bold">Are you sure?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="{{ route('profile.destroy') }}">
                @csrf
                @method('delete')
                
                <div class="modal-body">
                    <p class="text-muted">Are you sure you want to delete your account? This action cannot be undone.</p>
                    <div class="mb-3">
                        <input type="password" name="password" class="form-control rounded-0" placeholder="Enter your password to confirm" required>
                        @error('password', 'userDeletion') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-secondary rounded-0" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger rounded-0">Delete Account</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
@media(max-width: 768px){
    .ratio-container { padding-top: 40% !important; }
    .breadcrumb-title h1 { font-size: 28px !important; }
}
.list-group-item-action:hover { background-color: #f8f9fa; color: #000 !important; }
.list-group-item.active { background-color: #1c1c1c !important; color: #fff !important; }
</style>

@endsection