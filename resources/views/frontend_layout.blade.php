<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ʟᴇ ᴏᴜᴢ</title>
    
    @if(isset($settings) && $settings->favicon)
        <link rel="icon" type="image/png" href="{{ asset($settings->favicon) }}">
    @endif

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@6.6.6/css/flag-icons.min.css"/>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Great+Vibes&family=Montserrat:wght@800&display=swap" rel="stylesheet">
    <style>
        /* GENEL AYARLAR */
        body { font-family: 'Arial', sans-serif; }
        
        /* HEADER (SİYAH) */
        .custom-header {
            background-color: #000000;
            padding: 15px 0;
            color: white;
            position: relative;
            z-index: 1000;
        }

        /* MENÜ LİNKLERİ */
        .nav-link-custom {
            color: rgb(255, 255, 255);
            font-weight: 700;
            font-size: 20px;
            text-transform: uppercase;
            text-decoration: none;
            margin: 0 15px;
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 10px 0;
        }
        .nav-link-custom:hover { color: #cccccc; }

        /* ARAMA KUTUSU */
        .search-box-custom {
            background-color: transparent;
            border: 1px solid #444;
            color: white;
            border-radius: 4px;
            padding: 8px 15px;
            width: 300px;
            display: flex;
            align-items: center;
        }
        .search-box-custom input {
            background: transparent;
            border: none;
            color: white;
            width: 100%;
            outline: none;
            margin-left: 10px;
        }
        .search-box-custom input::placeholder { color: #aaa; }

        /* SAĞ İKONLAR */
        .icon-link {
            color: white;
            text-decoration: none;
            font-size: 14px;
            margin-left: 20px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .icon-link:hover { color: #ddd; }

        /* MEGA MENU */
      .custom-header {
    overflow: visible !important;
}

.mega-menu-item {
    position: static !important;
}

.mega-menu-item .dropdown-menu {
    position: absolute;
    top: calc(100% +0.1px);
    left: 0;
    width: 100%;
    display: none;
    margin: 0;
    padding-top: 8px; /* hover köprüsü */
    border: none;
    background-color: #fff;
    z-index: 99999;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

/* HOVER SADECE DROPDOWN’U AÇAR */
.mega-menu-item:hover > .dropdown-menu {
    display: block;
}
      
        .hover-link:hover { color: #000 !important; padding-left: 5px; transition: all 0.2s ease; }
        .hover-zoom { transition: transform 0.6s ease; }
        .col-lg-3:hover .hover-zoom { transform: scale(1.05); }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .nav-link-custom.dropdown-toggle::after { display: none; }
        
        /* Mini Cart Özelleştirmeleri */
        .offcanvas { border-left: 0; }
        .quantity-control input:focus { box-shadow: none; background: transparent; }
        .btn-dark { background-color: #000; border-color: #000; transition: all 0.3s ease; }
        .btn-dark:hover { background-color: #333; transform: translateY(-1px); }
        .btn-outline-dark { border-color: #000; color: #000; }
        .btn-outline-dark:hover { background-color: #000; color: #fff; }
        .cart-items-wrapper::-webkit-scrollbar { width: 4px; }
        .cart-items-wrapper::-webkit-scrollbar-track { background: #fff; }
        .cart-items-wrapper::-webkit-scrollbar-thumb { background: #000; }


       /* Dropdown ok işaretini beyaz yapmak için */
    .dropdown-toggle::after { color: white; margin-left: 0.5em; vertical-align: middle; }
    /* Hover durumunda menü elemanları */
    .dropdown-item:hover { background-color: #f8f9fa; color: #000; }
    /* Aktif seçimde mavi arka plan yerine gri tonlama (Markana uygun) */
    .dropdown-item.active { background-color: #e9ecef; color: #000; }
    </style>
</head>
<body>



<header class="custom-header">
    {{-- px-4 yerine px-5 yaptık ki soldan biraz daha ayrılsın --}}
    <div class="container-fluid px-5"> 
        <div class="d-flex justify-content-between align-items-center">
            
            <div class="logo-area">
                <a href="{{ route('home') }}" class="text-white text-decoration-none d-flex align-items-center gap-2">
                    
                    {{-- YAZI LOGOSU --}}
                    {{-- line-height: 1 ve pb-1 ekledik ki tam ortalı dursun, aşağı sarkmasın --}}
                    <h2 class="m-0" 
                     style="font-family: 'Great Vibes', cursive; 
                        font-size: 3rem; 
                        color: #fff; 
                        line-height: 0.8; 
                        padding-bottom: 5px;
                        text-shadow: 0 0 10px rgba(255,255,255,0.3);">
                         Le Ouz
                        </h2>
                </a>
            </div>

            <nav class="d-none d-lg-block">
                <ul class="d-flex list-unstyled m-0 align-items-center"> 
                    <li class="nav-item"><a href="{{ route('home') }}" class="nav-link-custom">{{ __('home') }}</a></li>
                    
                    {{-- ANA KATEGORİLER --}}
                    @if(isset($menuCategories))
                        @foreach($menuCategories as $category)
                            <li class="nav-item">
                                <a href="{{ route('shop', ['category_id' => $category->id]) }}" class="nav-link-custom">
                                    {{ strtoupper($category->name) }}
                                </a>
                            </li>
                        @endforeach
                    @endif
                </ul>
            </nav>

            <div class="d-flex align-items-center">
                <div class="search-box-custom d-none d-md-flex"> 
                    <i class="bi bi-search"></i>
                    <form action="{{ route('shop') }}" method="GET" style="width: 100%;">
                        <input type="text" name="q" placeholder="{{ __('search_placeholder') }}" autocomplete="off">
                    </form>
                </div>

                <div class="d-flex align-items-center ms-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="icon-link"><i class="bi bi-person-check-fill"></i> {{ __('account') }}</a>
                    @else
                        <a href="{{ route('login') }}" class="icon-link"><i class="bi bi-person"></i> {{ __('login') }}</a>
                    @endauth

                    <a href="{{ route('wishlist.index') }}" class="icon-link position-relative">
                        <i class="bi bi-heart"></i>
                        @auth
                            <span id="favorite-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 10px;">
                                {{ Auth::user()->wishlists()->count() }}
                            </span>
                        @endauth
                        {{ __('wishlist') }}
                    </a>

                    {{-- DİL SEÇİCİ --}}
                    <div class="dropdown ms-3">
                        <button class="btn btn-link text-white text-decoration-none dropdown-toggle d-flex align-items-center p-0 border-0" 
                                type="button" 
                                id="languageDropdown" 
                                data-bs-toggle="dropdown" 
                                aria-expanded="false"
                                style="font-size: 14px; font-weight: 600;">
            
                            @if(app()->getLocale() == 'fr')
                                <span class="fi fi-fr fis rounded-circle me-2" style="font-size: 1.2em;"></span> FR
                            @else
                                <span class="fi fi-gb fis rounded-circle me-2" style="font-size: 1.2em;"></span> EN
                            @endif
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" aria-labelledby="languageDropdown" style="min-width: 140px;">
                            <li>
                                <a class="dropdown-item d-flex align-items-center py-2 {{ app()->getLocale() == 'en' ? 'active bg-light text-dark fw-bold' : '' }}" 
                                   href="{{ route('language.switch', 'en') }}">
                                    <span class="fi fi-gb fis rounded-circle me-2"></span> English
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center py-2 {{ app()->getLocale() == 'fr' ? 'active bg-light text-dark fw-bold' : '' }}" 
                                   href="{{ route('language.switch', 'fr') }}">
                                    <span class="fi fi-fr fis rounded-circle me-2"></span> Français
                                </a>
                            </li>
                        </ul>
                    </div>

                    {{-- SEPET BUTONU --}}
                    <a href="javascript:void(0);" 
                       class="position-relative d-flex align-items-center text-decoration-none ms-4" 
                       style="color: #ffffff !important;" 
                       data-bs-toggle="offcanvas" 
                       data-bs-target="#miniCartCanvas">
                        <i class="bi bi-bag fs-4 me-2"></i>
                        <span class="fw-bold text-uppercase small text-white" style="letter-spacing: 1px;">{{ __('cart') }}</span>
                        @if(session('cart') && count(session('cart')) > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-circle bg-danger border border-white" 
                                  style="font-size: 10px; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center;">
                                {{ count(session('cart')) }}
                            </span>
                        @endif
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

    @if(session('success') || session('error') || $errors->any())
        <div class="container mt-3" style="position: relative; z-index: 999;">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>
    @endif

    @yield('content')

    {{-- FOOTER --}}
  <footer class="footer-section pt-5 pb-3" style="background-color: #f8f9fa; border-top: 1px solid #e5e5e5; font-size: 14px;">
    <div class="container-fluid px-5">
        <div class="row mb-5">
            
            {{-- 1. SÜTUN: KURUMSAL (Mail buradan kaldırıldı) --}}
            <div class="col-lg-3 col-md-6 mb-4">
                <h6 class="fw-bold text-uppercase mb-3">{{ __('corporate') }}</h6>
                <ul class="list-unstyled text-muted small" style="line-height: 2.2;">
                    <li><a href="{{ route('about') }}" class="text-decoration-none text-muted hover-link">{{ __('about_us') }}</a></li>
                    <li><a href="{{ route('contact') }}" class="text-decoration-none text-muted hover-link">{{ __('contact_us') }}</a></li>
                </ul>
            </div>

            {{-- 2. SÜTUN: YARDIM --}}
            <div class="col-lg-3 col-md-6 mb-4">
                <h6 class="fw-bold text-uppercase mb-3">{{ __('help') }}</h6>
                <ul class="list-unstyled text-muted small" style="line-height: 2.2;">
                    <li><a href="{{ route('login') }}" class="text-decoration-none text-muted hover-link">{{ __('login_register') }}</a></li>
                    <li><a href="#" class="text-decoration-none text-muted hover-link">{{ __('shipping_returns') }}</a></li>
                    <li><a href="#" class="text-decoration-none text-muted hover-link">{{ __('faq') }}</a></li>
                </ul>
            </div>

            {{-- 3. SÜTUN: KATEGORİLER --}}
            <div class="col-lg-3 col-md-6 mb-4">
                <h6 class="fw-bold text-uppercase mb-3">{{ __('categories') }}</h6>
                <ul class="list-unstyled text-muted small" style="line-height: 2.2;">
                    @if(isset($menuCategories))
                        @foreach($menuCategories as $cat)
                           <li><a href="{{ route('shop', ['category_id' => $cat->id]) }}" class="text-decoration-none text-muted hover-link">{{ $cat->name }}</a></li>
                        @endforeach
                    @endif
                </ul>
            </div>

            {{-- 4. SÜTUN: SOSYAL MEDYA & İLETİŞİM (Mail buraya taşındı) --}}
            <div class="col-lg-3 col-md-6 mb-4">
                <h6 class="fw-bold text-uppercase mb-3">{{ __('follow_us') }}</h6>
                
                {{-- Sosyal Medya İkonları --}}
                <div class="d-flex gap-3 mb-4">
                    @if(isset($socials))
                        @foreach($socials as $social)
                            <a href="{{ $social->url }}" target="_blank" class="text-dark border rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px; transition: 0.3s; background: white;">
                                <i class="{{ $social->icon_class }}"></i>
                            </a>
                        @endforeach
                    @endif
                </div>

                {{-- YENİ YER: GET IN TOUCH (Büyütüldü) --}}
                <div class="mt-4 pt-2">
                    <span class="d-block text-muted text-uppercase fw-bold mb-2" style="font-size: 12px; letter-spacing: 1px;">{{ __('get_in_touch') }}</span>
                    <a href="mailto:contact@example.com" class="text-decoration-none text-dark hover-link d-flex align-items-center">
                        <i class="bi bi-envelope fs-5 me-2"></i> {{-- İkon Büyütüldü --}}
                        <span class="fw-bold" style="font-size: 16px;">contact@example.com</span> {{-- Yazı Büyütüldü --}}
                    </a>
                </div>
            </div>

        </div>

        {{-- ALT ÇİZGİ VE LOGO ALANI --}}
        <div class="row border-top pt-4 align-items-center">
            
            {{-- LOGO ALANI --}}
        <div class="col-md-4 text-center text-md-start mb-3 mb-md-0">
    {{-- Flex ekledik ki resim ve yazı yan yana gelsin --}}
    <a href="{{ route('home') }}" class="text-decoration-none d-inline-flex align-items-center gap-2">
        
        {{-- 1. LOGO KISMI (Varsa gösterir) --}}
        @if(isset($settings) && $settings->footer_logo)
            <img src="{{ asset($settings->footer_logo) }}" alt="ʟᴇ ᴏᴜᴢ" style="height: 60px; object-fit: contain;">
        @elseif(isset($settings) && $settings->header_logo)
           <img src="{{ asset($settings->header_logo) }}" alt="ʟᴇ ᴏᴜᴢ" style="height: 60px; object-fit: contain;">
        @endif

        {{-- 2. İSİM KISMI (Her zaman gösterir) --}}
       <span class="fw-bold text-uppercase text-dark ls-1" style="font-size: 48px; font-family: 'Playfair Display', serif; font-style: italic; letter-spacing: 4px;">ʟᴇ ᴏᴜᴢ

            
        </span>
    </a>
</div>

            {{-- TELİF HAKKI --}}
            <div class="col-md-4 text-center mb-3 mb-md-0">
              <small class="text-muted text-uppercase" style="font-size: 16px;">&copy; {{ date('Y') }} <span style="font-family: 'Playfair Display', serif; font-style: italic; letter-spacing: 1px;">ʟᴇ ᴏᴜᴢ</span>. {{ __('all_rights_reserved') }}</small>
            </div>

            {{-- BOŞ ALAN (SAĞ) --}}
            <div class="col-md-4 text-center text-md-end">
            </div>
        </div>
    </div>
</footer>
<style>
    .hover-link { transition: color 0.2s ease; }
    .hover-link:hover { color: #000 !important; text-decoration: underline !important; }
</style>

    {{-- MINI CART DRAWER (GÜNCELLENDİ & FONKSİYONEL) --}}
    <div class="offcanvas offcanvas-end" tabindex="-1" id="miniCartCanvas" aria-labelledby="miniCartLabel" style="width: 450px;">
        
        <div class="offcanvas-header border-bottom bg-white">
            <h5 class="offcanvas-title fw-bold text-uppercase" id="miniCartLabel" style="letter-spacing: 2px;">{{ __('shopping_cart') }}</h5>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>

        <div class="offcanvas-body d-flex flex-column p-0 bg-white">
            
            {{-- KARGO BARI (HESAPLAMA DÜZELTİLDİ) --}}
            @php
                $currentTotal = 0;
                $cart = session('cart'); 
                
                if($cart && is_array($cart)) {
                    foreach($cart as $item) {
                        $currentTotal += $item['price'] * $item['quantity'];
                    }
                }
                
                $freeShippingThreshold = 100;
                $shippingCost = 6; // Kargo ücreti (100€ altında)
                $remaining = $freeShippingThreshold - $currentTotal;
                
                // Yüzde hesaplama (Sıfıra bölünme hatasını önle)
                if ($freeShippingThreshold > 0) {
                    $percentage = ($currentTotal / $freeShippingThreshold) * 100;
                } else {
                    $percentage = 100;
                }
                
                // Yüzde 100'ü geçmesin
                if($percentage > 100) $percentage = 100;
            @endphp

            <div class="shipping-bar-container p-4 border-bottom">
                @if($remaining > 0)
    <p class="text-center mb-2 small text-muted">
        {{ __('spend_more') }} <strong class="text-black">€{{ number_format($remaining, 2) }} </strong> {{ __('more_for_free_shipping') }} <strong class="text-uppercase">{{ __('free_shipping') }}</strong>
    </p>
@else
    <p class="text-center mb-2 small text-success fw-bold">
        <i class="bi bi-gift-fill me-1"></i> {{ __('congratulations_free_shipping') }}
    </p>
@endif
                
                <div class="progress rounded-0" style="height: 8px; background-color: #e9ecef;">
                    <div class="progress-bar bg-dark" role="progressbar" style="width: {{ $percentage }}%; transition: width 0.5s ease;" aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <div class="d-flex justify-content-start mt-1">
                     <i class="bi bi-truck text-muted" style="font-size: 1.2rem; margin-left: calc({{ $percentage }}% - 10px); transition: margin-left 0.5s ease;"></i>
                </div>
            </div>

            {{-- ÜRÜN LİSTESİ --}}
            <div class="cart-items-wrapper flex-grow-1 overflow-auto p-4">
                @if($cart && count($cart) > 0)
                    @foreach($cart as $id => $details)
                        <div class="d-flex mb-4 position-relative border-bottom pb-3">
                            {{-- Resim --}}
                            <div class="flex-shrink-0">
                                <a href="#">
                                    <img src="{{ asset($details['image']) }}" alt="{{ $details['name'] }}" class="img-fluid border-0" style="width: 90px; height: 110px; object-fit: cover;">
                                </a>
                            </div>
                            
                            {{-- Detaylar --}}
                            <div class="flex-grow-1 ms-3 d-flex flex-column justify-content-between">
                                <div>
                                    <h6 class="mb-1 fw-bold text-uppercase" style="font-size: 0.9rem;">
                                        <a href="#" class="text-dark text-decoration-none">{{ $details['name'] }}</a>
                                    </h6>
                                    @if(isset($details['size']) || isset($details['color']))
                                        <p class="small text-muted mb-1 text-uppercase" style="font-size: 0.75rem;">
                                            {{ $details['size'] ?? '-' }} / {{ $details['color'] ?? '-' }}
                                        </p>
                                    @endif
                                    <div class="price fw-bold mt-1">€{{ $details['price'] }} </div>
                                </div>

                                {{-- İŞLEMLER (Update ve Remove Formları) --}}
                                <div class="d-flex justify-content-between align-items-end mt-2">
                                    
                                    {{-- GÜNCELLEME FORMU --}}
                                    <form action="{{ route('update.cart') }}" method="POST" class="d-flex align-items-center quantity-control border" style="height: 35px;">
                                        @csrf 
                                        @method('PATCH')
                                        <input type="hidden" name="id" value="{{ $id }}">
                                        
                                        {{-- Eksi Butonu --}}
                                        <button type="submit" name="quantity" value="{{ $details['quantity'] - 1 }}" class="btn btn-link text-dark text-decoration-none p-0 px-2" {{ $details['quantity'] <= 1 ? 'disabled' : '' }}>-</button>
                                        
                                        {{-- Miktar Göstergesi --}}
                                        <input type="text" class="form-control border-0 text-center p-0" value="{{ $details['quantity'] }}" readonly style="width: 30px; font-size: 0.9rem; background: transparent;">
                                        
                                        {{-- Artı Butonu --}}
                                        <button type="submit" name="quantity" value="{{ $details['quantity'] + 1 }}" class="btn btn-link text-dark text-decoration-none p-0 px-2">+</button>
                                    </form>
                                    
                                    {{-- SİLME FORMU --}}
                                    <form action="{{ route('remove.from.cart') }}" method="POST">
                                        @csrf 
                                        @method('DELETE')
                                        <input type="hidden" name="id" value="{{ $id }}">
                                        <button type="submit" class="btn btn-link text-muted small text-decoration-underline text-uppercase border-0 p-0" style="font-size: 0.7rem;">{{ __('remove') }}</button>
                                    </form>

                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-5 mt-5">
                        <i class="bi bi-bag-x display-4 text-muted mb-3 d-block"></i>
                        <h5 class="fw-bold text-uppercase">{{ __('cart_empty') }}</h5>
                        <p class="text-muted small">{{ __('cart_empty_message') }}</p>
                        <a href="{{ route('shop') }}" class="btn btn-dark rounded-0 px-4 py-2 mt-2 text-uppercase fw-bold">{{ __('start_shopping') }}</a>
                    </div>
                @endif
            </div>

            {{-- ALT BİLGİ --}}
            @if($cart && count($cart) > 0)
            <div class="p-4 border-top bg-white">
                <div class="d-flex justify-content-between mb-2 align-items-center">
                    <span class="fw-bold text-uppercase small">{{ __('subtotal') }}</span>
                    <span class="fw-bold fs-5">€{{ number_format($currentTotal, 2) }} </span>
                </div>
                <p class="text-muted text-center mb-3 fst-italic" style="font-size: 11px;">
                    {{ __('tax_included') }}
                </p>
                <div class="d-grid gap-2">
                    <a href="{{ route('checkout.show') }}" class="btn btn-dark rounded-0 py-3 text-uppercase fw-bold" style="letter-spacing: 1px;">{{ __('check_out') }}</a>
                    <a href="{{ route('cart') }}" class="btn btn-outline-dark rounded-0 py-2 text-uppercase fw-bold" style="font-size: 0.8rem;">{{ __('view_cart') }}</a>
                </div>
            </div>
            @endif
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Wishlist Toggle
            const wishlistBtns = document.querySelectorAll('.wishlist-toggle');
            wishlistBtns.forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault(); 
                    const productId = this.getAttribute('data-id');
                    const icon = this.querySelector('i'); 
                    fetch("{{ route('wishlist.toggle') }}", {
                        method: "POST",
                        headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": "{{ csrf_token() }}" },
                        body: JSON.stringify({ product_id: productId })
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.status === 'added') { updateCount(data.count); if(icon) { icon.classList.remove('bi-heart'); icon.classList.add('bi-heart-fill', 'text-danger'); } }
                        else if (data.status === 'removed') { updateCount(data.count); if(icon) { icon.classList.remove('bi-heart-fill', 'text-danger'); icon.classList.add('bi-heart'); } }
                    });
                });
            });
           function updateCount(c) { const b = document.getElementById('favorite-count'); if(b) b.innerText = c; }
        });
        
    </script>
</body>
</html>