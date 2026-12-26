<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LE OUZ Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    
   <style>
    body { background-color: #f8f9fa; }
    .navbar-brand { 
        font-weight: bold; 
        letter-spacing: 2px; 
        font-family: 'Playfair Display', serif;
        font-style: italic;
        font-size: 20px;
    }
    .nav-link { font-size: 14px; padding: 8px 12px !important; }
    .nav-link.active { font-weight: bold; color: #fff !important; text-decoration: underline; text-underline-offset: 5px; }
    .navbar { padding: 12px 0; }
    .navbar-nav { gap: 5px; }
</style>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('admin.orders.index') }}">LE OUZ</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
               <ul class="navbar-nav ms-auto align-items-center">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
            <i class="bi bi-grid me-1"></i> Categories
        </a>
    </li>
    
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('brands.*') ? 'active' : '' }}" href="{{ route('brands.index') }}">
            <i class="bi bi-tag-fill me-1"></i> Brands
        </a>
    </li>
    
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
            <i class="bi bi-box me-1"></i> Products
        </a>
    </li>
    
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
            <i class="bi bi-cart-check me-1"></i> Orders
        </a>
    </li>
    
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('coupons.*') ? 'active' : '' }}" href="{{ route('coupons.index') }}">
            <i class="bi bi-ticket-perforated me-1"></i> Coupons
        </a>
    </li>
    
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
            <i class="bi bi-people me-1"></i> Users
        </a>
    </li>
    
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.logs.index') ? 'active' : '' }}" href="{{ route('admin.logs.index') }}">
            <i class="bi bi-activity me-1"></i> Activity Logs
        </a>
    </li>
    
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.banned.*') ? 'active' : '' }}" href="{{ route('admin.banned.index') }}">
            <i class="bi bi-shield-lock me-1"></i> Banned IPs
        </a>
    </li>
    
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}" href="{{ route('admin.settings') }}">
            <i class="bi bi-gear me-1"></i> Settings
        </a>
    </li>
    
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('sliders.*') ? 'active' : '' }}" href="{{ route('sliders.index') }}">
            <i class="bi bi-images me-1"></i> Sliders
        </a>
    </li>
    
    <li class="nav-item">
        <a class="nav-link {{ request()->is('admin/socials*') ? 'active' : '' }}" href="{{ route('admin.socials.index') }}">
            <i class="bi bi-share me-1"></i> Social Media
        </a>
    </li>
    
    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle {{ request()->routeIs('countries.*') || request()->routeIs('cities.*') ? 'active' : '' }}" 
           href="#" 
           id="locationDropdown" 
           role="button" 
           data-bs-toggle="dropdown" 
           aria-expanded="false">
            <i class="bi bi-globe me-1"></i> Location Settings
        </a>
        <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="locationDropdown">
            <li>
                <a class="dropdown-item {{ request()->routeIs('countries.*') ? 'active bg-primary' : '' }}" 
                   href="{{ route('countries.index') }}">
                    <i class="bi bi-globe me-2"></i> Countries
                </a>
            </li>
            <li>
                <a class="dropdown-item {{ request()->routeIs('cities.*') ? 'active bg-primary' : '' }}" 
                   href="{{ route('cities.index') }}">
                    <i class="bi bi-building me-2"></i> Cities
                </a>
            </li>
        </ul>
    </li>
    
    <li class="nav-item">
        <a href="{{ route('contacts.index') }}" class="nav-link position-relative {{ request()->routeIs('contacts.*') ? 'active' : '' }}">
            <i class="bi bi-chat-text-fill me-1"></i> Messages
            @php $count = \App\Models\Contact::count(); @endphp
            @if($count > 0)
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 10px;">
                    {{ $count }}
                </span>
            @endif
        </a>
    </li>
    
    <li class="nav-item border-start ms-3 ps-3">
        <a class="nav-link text-warning fw-bold small" href="{{ route('home') }}" target="_blank">
            <i class="bi bi-shop me-1"></i> STORE <i class="bi bi-box-arrow-up-right"></i>
        </a>
    </li>
</ul>
            </div>
        </div>
    </nav>
    
    <div class="container py-4">
        @if(session('success'))
            <div class="alert alert-success shadow-sm border-0 mb-4">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            </div>
        @endif
        
        @yield('content') 
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>