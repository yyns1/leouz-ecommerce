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
                <h1 class="m-0 text-white fw-bold text-uppercase" style="font-size: 42px; letter-spacing: 1px;">My Account</h1>
            </div>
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
                            <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action active bg-dark border-0 fw-bold text-uppercase py-3">
                                <i class="bi bi-speedometer2 me-2"></i> Dashboard
                            </a>

                            <a href="{{ route('profile.edit') }}" class="list-group-item list-group-item-action py-3 text-muted fw-bold">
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
                
                <div class="alert alert-light border shadow-sm mb-4 rounded-0 p-4">
                    <h4 class="fw-bold">Welcome, {{ Auth::user()->name }}!</h4>
                    <p class="mb-0 mt-2 text-muted">
                        You have successfully logged in. From your account dashboard you can view your recent orders, manage your shipping and billing addresses, and edit your password and account details.
                    </p>
                    
                    @if(Auth::user()->role === 'admin')
                        <div class="mt-3 pt-3 border-top">
                            <a href="{{ route('products.index') }}" class="btn btn-danger btn-sm rounded-0">Go to Admin Panel</a>
                        </div>
                    @endif
                </div>

                <h4 class="fw-bold text-uppercase mb-3 mt-5">Recent Orders</h4>
                <div class="table-responsive">
                    <table class="table table-hover border align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Order #</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
    @forelse($orders as $order)
    <tr>
        <td class="ps-4 fw-bold">#{{ $order->id }}</td>
        <td class="text-muted small">{{ $order->created_at->format('d M Y') }}</td>
        <td>
            @php
                $statusColor = 'secondary';
                $statusText = 'Pending'; // Varsayılan İngilizce
                
                if($order->status == 'bekliyor') { $statusColor = 'warning'; $statusText = 'Processing'; }
                elseif($order->status == 'onaylandi') { $statusColor = 'info'; $statusText = 'Approved'; }
                elseif($order->status == 'kargolandi' || $order->status == 'kargoda') { $statusColor = 'primary'; $statusText = 'Shipped'; }
                elseif($order->status == 'tamamlandi') { $statusColor = 'success'; $statusText = 'Delivered'; }
                elseif($order->status == 'iptal') { $statusColor = 'danger'; $statusText = 'Cancelled'; }
            @endphp
            
            <span class="badge bg-{{ $statusColor }} bg-opacity-10 text-{{ $statusColor }} px-3 py-2 rounded-pill fw-bold" style="font-size: 11px;">
                {{ $statusText }}
            </span>
        </td>
        <td class="fw-bold">€{{ number_format($order->total_price, 2) }} </td>
        <td class="text-end pe-4">
            <a href="{{ route('user.orders.show', $order->id) }}" class="btn btn-outline-dark btn-sm rounded-0">View</a>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="5" class="text-center py-5 text-muted">
            <i class="bi bi-bag-x fs-1 d-block mb-3"></i>
            You haven't placed any orders yet. <br>
            <a href="{{ route('shop') }}" class="btn btn-dark btn-sm rounded-0 mt-3">START SHOPPING</a>
        </td>
    </tr>
    @endforelse
</tbody>
                    </table>
                </div>

                <div class="row mt-5">
                    <div class="col-md-6">
                        <h4 class="fw-bold text-uppercase mb-3">Contact Info</h4>
                        <div class="card border rounded-0 h-100">
                            <div class="card-body">
                                <p class="mb-1 fw-bold">{{ Auth::user()->name }}</p>
                                <p class="text-muted">{{ Auth::user()->email }}</p>
                                <a href="{{ route('profile.edit') }}" class="text-decoration-none text-dark small fw-bold border-bottom border-dark pb-1">Edit Password or Details</a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>

<style>
    @media(max-width: 768px){
        .ratio-container { padding-top: 40% !important; }
        .breadcrumb-title h1 { font-size: 28px !important; }
    }
    .list-group-item-action:hover { background-color: #f8f9fa; color: #000 !important; }
    .list-group-item.active { background-color: #1c1c1c !important; color: #fff !important; }
</style>

@endsection