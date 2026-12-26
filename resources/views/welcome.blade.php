@extends('frontend_layout')

@section('content')

<section class="home-slider-section">
    <div class="swiper myHomeSlider">
        <div class="swiper-wrapper">
            
            {{-- DÜZELTME 1: Değişken adı $mainSliders oldu --}}
            @foreach($mainSliders as $slider)
            
            {{-- Link Mantığı: Kategori varsa kategori linki, yoksa manuel link, o da yoksa mağaza --}}
            @php
                $targetUrl = $slider->category 
                    ? route('shop', ['category_id' => $slider->category->id]) 
                    : ($slider->link ?? route('shop'));
            @endphp

            <div class="swiper-slide">
                {{-- DÜZELTME 2: asset() kullanımı ve dinamik link --}}
                <div class="slider-bg" 
                     onclick="window.location.href='{{ $targetUrl }}'"
                     style="background-image: url('{{ asset($slider->image) }}'); cursor: pointer;">
                    
                  {{-- container-fluid yaptık ve ps-5 (padding-left) ile sol taraftan biraz boşluk verdik --}}
<div class="container-fluid h-100 ps-5">
                        <div class="row h-100 align-items-center">
                            <div class="col-md-7 col-lg-6">
                                <div class="slider-content">
                                    <p class="slider-subtitle mb-3 fade-in-up">{{ $slider->subtitle }}</p>
                                    <h1 class="slider-title mb-4 fade-in-up delay-1">{{ $slider->title }}</h1>
                                    
                                    <div class="slider-buttons fade-in-up delay-2">
                                        {{-- DÜZELTME 3: Butonları Dinamik Yaptık --}}
                                        {{-- Veritabanından gelen kategoriye veya linke göre tek buton çıkar --}}
                                        <a href="{{ $targetUrl }}" class="btn btn-black me-3 text-decoration-none px-4 py-2">
                                            @if($slider->category)
                                                SHOP {{ strtoupper($slider->category->name) }}
                                            @else
                                               SHOP NOW
                                            @endif
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

        </div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-pagination"></div>
    </div>
</section>
{{-- ======================================================= --}}
{{-- YENİ BÖLÜM: LOGO + SLOGAN + ALT SLIDER --}}
{{-- ======================================================= --}}
<section class="bottom-slider-section py-5 bg-light">
    {{-- container yerine container-fluid yaptık, px-4 ile kenarlardan hafif boşluk bıraktık --}}
    <div class="container-fluid px-4">
        
        {{-- 1. LOGO VE ÖZLÜ SÖZ ALANI --}}
        <div class="row justify-content-center text-center mb-5">
            <div class="col-md-8">
                {{-- LOGO: Kendi logo yolunu buraya yazmalısın --}}
                <img src="{{ asset('img/core-img/logo.png') }}" alt="ECCO GLOBAL STORE" style="max-height: 300px; width: auto;" class="mb-3">
                
                {{-- MAĞAZA İSMİ --}}
               <h3 class="fw-bold text-uppercase mb-2" style="letter-spacing: 3px; font-family: 'Playfair Display', serif; font-style: italic;">Le Ouz</h3>
                
                {{-- ÖZLÜ SÖZ --}}
                <p class="text-muted fst-italic fs-5">
                    "Clothing is about sharing information in a way that informs and discusses who in the world needs to be informed."
                </p>
                <div class="d-flex justify-content-center">
                    <hr class="w-25 border-dark border-2 opacity-50">
                </div>
            </div>
        </div>

        {{-- 2. DİNAMİK ALT SLIDER --}}
        @if(isset($bottomSliders) && $bottomSliders->count() > 0)
        <div id="bottomCarousel" class="carousel slide shadow rounded overflow-hidden" data-bs-ride="carousel">
            
            {{-- Göstergeler (Noktalar) --}}
            <div class="carousel-indicators">
                @foreach($bottomSliders as $key => $slider)
                    <button type="button" data-bs-target="#bottomCarousel" data-bs-slide-to="{{ $key }}" 
                        class="{{ $key == 0 ? 'active' : '' }}" aria-current="true"></button>
                @endforeach
            </div>

            {{-- Slider İçeriği --}}
            <div class="carousel-inner">
                @foreach($bottomSliders as $key => $slider)
                    <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                        {{-- Resim --}}
                        <img src="{{ asset($slider->image) }}" class="d-block w-100" alt="{{ $slider->title }}" 
                             {{-- 450px'i 600px yaptık (Yükseklik arttı) --}}
style="height: 600px; object-fit: cover; filter: brightness(0.7);">
                        
                        {{-- Yazılar ve Buton --}}
                        <div class="carousel-caption d-none d-md-block top-50 start-50 translate-middle">
                            <h2 class="fw-bold text-white text-uppercase mb-3 display-6" style="letter-spacing: 3px;">
                                {{ $slider->title }}
                            </h2>
                            <p class="text-white fs-5 mb-4">{{ $slider->subtitle }}</p>
                            
                            {{-- AKILLI BUTON MANTIĞI --}}
                            @if($slider->category)
                                {{-- 1. Kategori Bağlıysa: Kategoriye Git --}}
                                <a href="{{ route('shop', ['category_id' => $slider->category->id]) }}" 
                                   class="btn btn-light btn-lg px-5 rounded-0 text-uppercase fw-bold shadow">
                                    {{ $slider->category->name }}
                                </a>
                            @elseif($slider->link)
                                {{-- 2. Manuel Link Varsa: Linke Git --}}
                                <a href="{{ $slider->link }}" 
                                   class="btn btn-outline-light btn-lg px-5 rounded-0 text-uppercase fw-bold">
                                    EXPLORE <i class="bi bi-arrow-right ms-2"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Sağ/Sol Okları --}}
            <button class="carousel-control-prev" type="button" data-bs-target="#bottomCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Back</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#bottomCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
        @else
            {{-- Slider Boşsa --}}
            <div class="alert alert-light text-center border">
                <small class="text-muted">No bottom slider images added yet. You can add them from the admin panel.</small>
            </div>
        @endif

    </div>
</section>
{{-- ======================================================= --}}
<style>
    /* Slider Ayarları */
    .home-slider-section { position: relative; width: 100%; height: 1000px; overflow: hidden; }
    .slider-bg { width: 100%; height: 1000px; background-size: cover; background-position: center; position: relative; }
    .slider-bg::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.1); }
    
    .slider-subtitle { font-size: 16px; color: #333; font-weight: 500; text-transform: uppercase; letter-spacing: 1px; }
    .slider-title { font-size: 60px; color: #000; font-weight: 700; line-height: 1.1; }
    
    /* Buton Ayarları */
    .btn-black {
        background-color: #1c1c1c; color: white; padding: 12px 30px;
        text-transform: uppercase; font-weight: 600; font-size: 14px;
        border-radius: 0; border: 2px solid #1c1c1c; transition: all 0.3s;
        text-decoration: none; display: inline-block;
    }
    .btn-black:hover { background-color: transparent; color: #1c1c1c; }

    /* Banner Ayarları */
    .banner-box { background-color: #f5f5f5; min-height: 400px; }
    .banner-img { transition: transform 0.5s ease; object-fit: cover; height: 500px; }
    .banner-box:hover .banner-img { transform: scale(1.2); }

    /* Animasyonlar */
    .fade-in-up { opacity: 0; transform: translateY(20px); animation: fadeInUp 0.8s forwards; }
    .delay-1 { animation-delay: 0.3s; }
    .delay-2 { animation-delay: 0.6s; }
    @keyframes fadeInUp { to { opacity: 1; transform: translateY(0); } }

    @media(max-width: 768px) {
        .slider-title { font-size: 36px; }
        .home-slider-section, .slider-bg { height: 400px; }
    }
</style>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var swiper = new Swiper(".myHomeSlider", {
            loop: true,
            effect: 'fade',
            speed: 1000,
            autoplay: { delay: 5000, disableOnInteraction: false },
            navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
            pagination: { el: ".swiper-pagination", clickable: true },
        });
    });
</script>

<section class="featured-collection" style="padding: 50px 0;">
    </section>

<section class="featured-collection section-ptb" style="background-color: #ffffff;">
    <div class="container-fluid px-5"> <div class="section-title d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
            <h2 class="mr-0 fw-bold text-uppercase" style="font-size: 24px; letter-spacing: 1px;">READY-TO-WEAR</h2>
            
            <div class="view-collection">
                <a class="cat-btn text-dark text-decoration-none fw-bold small" href="{{ route('shop') }}">
                    SEE MORE <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="collection-wrap">
            <div class="swiper productSlider border-top border-bottom border-start">
                <div class="swiper-wrapper">
                    
                    @foreach($featuredProducts as $product)
                    <div class="swiper-slide">
                        <div class="single-product-wrap position-relative group bg-white border-end h-100">
                            
                            <div class="product-image position-relative overflow-hidden" style="height: 550px;">
                                <a class="pro-img" href="{{ route('product.detail', $product->slug) }}">
                                    <img src="{{ asset($product->image) }}" class="img-fluid w-100 h-100 object-fit-cover main-img" alt="{{ $product->name }}">
                                    
                                    @if($product->second_image)
                                        <img src="{{ asset($product->second_image) }}" class="img-fluid w-100 h-100 object-fit-cover hover-img position-absolute top-0 start-0" alt="{{ $product->name }}">
                                    @endif
                                </a>

                                <div class="product-action position-absolute bottom-0 start-50 translate-middle-x mb-4 d-flex gap-2" style="z-index: 5;">
                                    
                                   <button class="btn btn-light rounded-circle shadow" 
        data-bs-toggle="modal" 
        data-bs-target="#quickViewModalHome{{ $product->id }}"
        style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
    <i class="bi bi-eye"></i>
</button>

                                    <form action="{{ route('add.to.cart', $product->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-dark rounded-circle shadow" 
                                                title="Add to Cart"
                                                style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                                            <i class="bi bi-cart"></i>
                                        </button>
                                    </form>
                                </div>

                                <div class="product-action wishlist-btn position-absolute top-0 end-0 m-3">
                                   <button class="btn p-0 border-0 wishlist-toggle" data-id="{{ $product->id }}">
    @auth
        @if(Auth::user()->wishlists->contains($product->id))
            <i class="bi bi-heart-fill text-danger" style="font-size: 20px;"></i>
        @else
            <i class="bi bi-heart" style="font-size: 20px;"></i>
        @endif
    @else
        <i class="bi bi-heart" style="font-size: 20px;"></i>
    @endauth
</button>
                                </div>
                            </div>

                            <div class="product-content p-4 text-center border-top">
                                <h6 class="mb-1 text-truncate">
                                    <a href="{{ route('product.detail', $product->slug) }}" class="text-dark text-decoration-none fw-bold text-uppercase">
                                        {{ $product->name }}
                                    </a>
                                </h6>
                                <div class="price-box">
                                    <span class="new-price fw-bold fs-5">€{{ $product->price }} </span>
                                </div>
                            </div>

                        </div>
                    </div>
                    @endforeach

                </div>
            </div>
        </div>

    </div>
</section>

<div class="modal fade" id="quickViewModal" tabindex="-1" aria-hidden="true" style="z-index: 1055;">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-0 border-0 shadow-lg">
            <div class="modal-header border-0 p-3">
    <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
            <div class="modal-body" id="quickViewContent">
                <div class="d-flex justify-content-center py-5">
                    <div class="spinner-border text-dark" role="status"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Hover Efekti (Resim Değişimi) */
    .hover-img { opacity: 0; transition: opacity 0.4s ease-in-out; z-index: 2; }
    .single-product-wrap:hover .hover-img { opacity: 1; }

    /* Buton Animasyonu (Aşağıdan Yukarı) */
    .product-action { 
        opacity: 0; 
        transform: translate(-50%, 20px); 
        transition: all 0.3s ease; 
    }
    .single-product-wrap:hover .product-action { 
        opacity: 1; 
        transform: translate(-50%, 0); 
    }

    /* Resim Sığdırma */
    .object-fit-cover { object-fit: cover; }

    /* Çerçeve Rengi */
    .border-top, .border-bottom, .border-start, .border-end {
        border-color: #e5e5e5 !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        
        // Ürün Slider (5'li, Bitişik, Kaydırmalı)
        var swiper = new Swiper('.productSlider', {
            slidesPerView: 5,
            spaceBetween: 0, // BOŞLUK YOK (Yapışık)
            loop: false,
            breakpoints: {
                0: { slidesPerView: 1 },
                576: { slidesPerView: 2 },
                768: { slidesPerView: 3 },
                1024: { slidesPerView: 4 },
                1200: { slidesPerView: 5 } // Büyük ekranda 5 tane
            }
        });

        // Modal Kodları (Aynen Devam)
        const quickBtns = document.querySelectorAll('.quick-view-btn');
        const modalElement = document.getElementById('quickViewModal');
        let bsModal;
        if(modalElement) bsModal = new bootstrap.Modal(modalElement);
        const modalContent = document.getElementById('quickViewContent');

        quickBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const id = this.getAttribute('data-id');
                if (bsModal) {
                    bsModal.show();
                    modalContent.innerHTML = '<div class="d-flex justify-content-center py-5"><div class="spinner-border text-dark"></div></div>';
                    fetch(`/product/quick-view/${id}`)
                        .then(r => r.json())
                        .then(d => { modalContent.innerHTML = d.html; })
                        .catch(e => console.error(e));
                }
            });
        });
    });
</script>
<section class="testimonial-section section-ptb" style="background-color: #f9f9f9; margin-top: 80px; margin-top:  80px; ">
    <div class="container-fluid px-5">
        
        <div class="section-capture mb-5">
            <div class="section-title d-flex justify-content-between align-items-center border-bottom pb-3">
                <h2 class="mr-0 fw-bold text-uppercase" style="font-size: 24px;">Feel customer say</h2>
                
                <div class="slider-arrow d-flex gap-2">
                    <button class="arrow-prev testimonial-prev-btn btn btn-outline-dark rounded-circle btn-sm" style="width: 30px; height: 30px;">
                        <i class="bi bi-arrow-left"></i>
                    </button>
                    <button class="arrow-next testimonial-next-btn btn btn-outline-dark rounded-circle btn-sm" style="width: 30px; height: 30px;">
                        <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    
        <div class="testimonial-area">
            <div class="testimonial-slider swiper testimonialSlider">
                <div class="swiper-wrapper">
                    
                    @foreach($reviews as $review)
                    <div class="swiper-slide">
                        <div class="testi-item d-flex align-items-center bg-white p-4 border h-100">
                            
                            <div class="testi-image me-4" style="flex-shrink: 0; width: 150px;">
                                <a href="{{ route('product.detail', $review->product->slug) }}">
                                    <img src="{{ asset($review->product->image) }}" 
                                         class="img-fluid rounded border" 
                                         style="width: 150px; height: 150px; object-fit: cover;"
                                         alt="{{ $review->product->name }}">
                                </a>
                            </div>

                            <div class="testi-content w-100">
                                <div class="description-block">
                                    <span class="icon text-primary d-block mb-2">
                                        <i class="bi bi-quote fs-3"></i>
                                    </span>
                                    
                                    <span class="testi-review text-warning mb-2 d-block">
                                        @for($i = 0; $i < $review->rating; $i++)
                                            <i class="bi bi-star-fill"></i>
                                        @endfor
                                        @for($i = 0; $i < (5 - $review->rating); $i++)
                                            <i class="bi bi-star"></i>
                                        @endfor
                                    </span>
                                    
                                    <p class="desc m-0 text-muted fst-italic">
                                        "{{ Str::limit($review->comment, 150) }}"
                                    </p>
                                </div>

                                <div class="testi-author mt-3 pt-3 border-top">
                                    <h6 class="author-name m-0 fw-bold text-uppercase">
                                        {{ $review->user->name ?? 'Misafir' }}
                                    </h6>
                                    <span class="author-bio text-muted small">Verified Customer</span>
                                </div>
                            </div>

                        </div>
                    </div>
                    @endforeach

                </div>
            </div>
        </div>

    </div>
</section>
<section class="collection-list py-5" style="background-color: transparent;">
    <div class="container-fluid px-5">
        
        <div class="section-title d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
            <h2 class="mr-0 fw-bold text-uppercase" style="font-size: 24px; letter-spacing: 1px;">SHOPPABLE</h2>
        </div>
        
        <div class="collection-wrap">
            <div class="swiper collectionSlider">
                <div class="swiper-wrapper">
                    
                    @foreach($categories->whereNull('parent_id') as $category)
<div class="swiper-slide">
    <div class="collection-item position-relative text-center">
        
        <div class="cat-block mb-3 position-relative d-inline-block">
            <a href="{{ route('shop', ['category_id' => $category->id]) }}" class="image-wrap d-block overflow-hidden rounded-circle border" style="width: 200px; height: 200px;">
                
                <div class="cat-img w-100 h-100">
                    <img src="{{ asset($category->image) }}" 
                         class="w-100 h-100 object-fit-cover" 
                         alt="{{ $category->name }}">
                </div>
                
                <div class="shop-wrap position-absolute top-50 start-50 translate-middle" 
                     style="opacity: 0; transition: opacity 0.3s;">
                    <div class="bg-white rounded-circle d-flex align-items-center justify-content-center shadow" 
                         style="width: 50px; height: 50px;">
                        <i class="bi bi-arrow-right text-dark fs-4"></i>
                    </div>
                </div>
            </a>
        </div>

        <div class="text-block">
            <h6 class="cat-title fw-bold text-uppercase m-0">
                {{ $category->name }}
            </h6>
        </div>

    </div>
</div>
@endforeach

                </div>
                
                <div class="swiper-pagination mt-4"></div>
            </div>
        </div>

    </div>
</section>
@foreach($featuredProducts as $product)
<div class="modal fade" id="quickViewModalHome{{ $product->id }}" tabindex="-1" aria-hidden="true" style="z-index: 1055;">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-0 border-0 shadow-lg">
            
            <div class="modal-header border-0 p-3 pb-0">
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4 pt-2">
                <div class="row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <div class="position-relative overflow-hidden bg-light" style="padding-top: 100%;">
                            <img src="{{ asset($product->image) }}" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover">
                        </div>
                    </div>

                    <div class="col-md-6 ps-md-4 text-start">
                        <h4 class="fw-bold text-uppercase mb-2">{{ $product->name }}</h4>
                        <div class="price mb-3">
                            <span class="h4 fw-bold text-dark">€{{ $product->price }} </span>
                            @if($product->old_price)
                                <span class="text-muted text-decoration-line-through ms-2 small">€{{ $product->old_price }} </span>
                            @endif
                        </div>
                        <p class="text-muted small mb-4">{{ Str::limit($product->description, 140) }}</p>
                        
                        <form action="{{ route('add.to.cart', $product->id) }}" method="POST">
                            @csrf 
                            
                            @php
                                $productSizes = [];
                                if (isset($product->sizes)) {
                                    if (is_string($product->sizes)) {
                                        $productSizes = array_map('trim', explode(',', $product->sizes));
                                    } elseif (is_iterable($product->sizes)) {
                                        $productSizes = $product->sizes;
                                    }
                                }
                            @endphp
                            @if(count($productSizes) > 0)
                            <div class="mb-3">
                                <label class="small fw-bold mb-1 d-block">SIZE:</label>
                                <select name="size" class="form-select form-select-sm rounded-0 border-dark" style="max-width: 150px;">
                                    @foreach($productSizes as $size)
                                        @php $sName = is_object($size) ? $size->name : $size; @endphp
                                        <option value="{{ $sName }}">{{ $sName }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @endif

                            @php
                                $productColors = [];
                                $firstColorName = '';
                                if (isset($product->colors)) {
                                    if (is_string($product->colors)) {
                                        $productColors = array_map('trim', explode(',', $product->colors));
                                    } elseif (is_iterable($product->colors)) {
                                        $productColors = $product->colors;
                                    }
                                }
                                if (count($productColors) > 0) {
                                    $firstItem = is_object($productColors) ? $productColors->first() : $productColors[0];
                                    $firstColorName = is_object($firstItem) ? $firstItem->name : $firstItem;
                                }

                                // Sözlükler
                                $trToEn = [
                                    'Siyah'=>'Black', 'Beyaz'=>'White', 'Kırmızı'=>'Red', 'Mavi'=>'Blue', 'Yeşil'=>'Green',
                                    'Sarı'=>'Yellow', 'Turuncu'=>'Orange', 'Mor'=>'Purple', 'Pembe'=>'Pink', 'Gri'=>'Grey',
                                    'Lacivert'=>'Navy', 'Bej'=>'Beige', 'Kahverengi'=>'Brown', 'Bordo'=>'Burgundy',
                                    'Turkuaz'=>'Turquoise', 'Krem'=>'Cream', 'Altın'=>'Gold', 'Gümüş'=>'Silver'
                                ];
                                $colorMap = [
                                    'Siyah'=>'#000', 'Black'=>'#000', 'Beyaz'=>'#fff', 'White'=>'#fff', 'Kırmızı'=>'#f00', 'Red'=>'#f00',
                                    'Mavi'=>'#00f', 'Blue'=>'#00f', 'Yeşil'=>'#008000', 'Green'=>'#008000', 'Sarı'=>'#ff0', 'Yellow'=>'#ff0',
                                    'Turuncu'=>'#ffa500', 'Orange'=>'#ffa500', 'Mor'=>'#800080', 'Purple'=>'#800080', 'Pembe'=>'#ffc0cb',
                                    'Pink'=>'#ffc0cb', 'Gri'=>'#808080', 'Grey'=>'#808080', 'Lacivert'=>'#000080', 'Navy'=>'#000080',
                                    'Bej'=>'#f5f5dc', 'Beige'=>'#f5f5dc', 'Kahverengi'=>'#a52a2a', 'Brown'=>'#a52a2a', 'Bordo'=>'#800000',
                                    'Maroon'=>'#800000', 'Turkuaz'=>'#40e0d0', 'Turquoise'=>'#40e0d0', 'Krem'=>'#fffdd0', 'Cream'=>'#fffdd0',
                                    'Altın'=>'#ffd700', 'Gold'=>'#ffd700', 'Gümüş'=>'#c0c0c0', 'Silver'=>'#c0c0c0'
                                ];
                                $displayFirstName = $trToEn[$firstColorName] ?? ($trToEn[ucfirst($firstColorName)] ?? $firstColorName);
                            @endphp

                            @if(count($productColors) > 0)
                            <div class="mb-4">
                                <label class="small fw-bold mb-2 d-block">
                                    COLOR: <span id="selected-color-home-{{$product->id}}" class="text-muted fw-normal">{{ $displayFirstName }}</span>
                                </label>
                                <div class="d-flex gap-2">
                                    @foreach($productColors as $index => $color)
                                        @php 
                                            $cName = is_object($color) ? $color->name : $color; 
                                            if (is_object($color) && !empty($color->code)) {
                                                $bgCode = $color->code;
                                            } else {
                                                $lookupName = ucfirst(strtolower($cName));
                                                $bgCode = $colorMap[$lookupName] ?? $cName;
                                            }
                                            $engName = $trToEn[$cName] ?? ($trToEn[ucfirst($cName)] ?? $cName);
                                        @endphp
                                        <input type="radio" name="color" id="color-home-{{$product->id}}-{{$index}}" value="{{ $cName }}" class="d-none" 
                                               {{ $loop->first ? 'checked' : '' }}
                                               onclick="document.getElementById('selected-color-home-{{$product->id}}').innerText = '{{ $engName }}'">
                                        <label for="color-home-{{$product->id}}-{{$index}}" 
                                               class="rounded-circle border shadow-sm position-relative"
                                               style="width: 25px; height: 25px; background-color: {{ $bgCode }}; cursor: pointer; border: 1px solid #ddd !important;"
                                               title="{{ $engName }}">
                                               @if($bgCode == '#ffffff' || $bgCode == 'White' || $bgCode == 'Beyaz')
                                                <span style="position:absolute; top:0; left:0; width:100%; height:100%; border: 1px solid #ccc; border-radius:50%;"></span>
                                               @endif
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                            @endif

                            <div class="d-flex gap-2 align-items-center mt-4">
                                <div style="width: 80px;">
                                    <input type="number" name="quantity" value="1" min="1" class="form-control text-center rounded-0 border-dark">
                                </div>
                                <button type="submit" class="btn btn-dark w-100 rounded-0 py-2 fw-bold text-uppercase">ADD TO CART</button>
                            </div>
                        </form>

                        <div class="mt-4 pt-3 border-top">
                            <a href="{{ route('product.detail', $product->slug) }}" class="text-decoration-none small text-muted fw-bold link-hover">
                                VIEW FULL DETAILS <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach
<style>
    /* Hover Efekti: Mouse gelince ok işareti çıksın */
    .image-wrap:hover .shop-wrap {
        opacity: 1 !important;
    }
    .image-wrap:hover img {
        transform: scale(1.1);
        transition: transform 0.5s ease;
    }
    
    /* Resim Yuvarlama ve Sığdırma */
    .object-fit-cover { object-fit: cover; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var collectionSwiper = new Swiper(".collectionSlider", {
            slidesPerView: 2,
            spaceBetween: 30,
            loop: true,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            breakpoints: {
                576: { slidesPerView: 3, spaceBetween: 30 },
                768: { slidesPerView: 4, spaceBetween: 30 },
                1200: { slidesPerView: 6, spaceBetween: 40 } // Büyük ekranda 6 tane sığsın
            }
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var testimonialSwiper = new Swiper(".testimonialSlider", {
            slidesPerView: 1,
            spaceBetween: 30,
            loop: {{ count($reviews) > 1 ? 'true' : 'false' }}, // Yorum azsa loop yapmasın
            autoplay: {
                delay: 6000,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: ".testimonial-next-btn",
                prevEl: ".testimonial-prev-btn",
            },
            breakpoints: {
                768: { slidesPerView: 2, spaceBetween: 30 },
                1200: { slidesPerView: 2, spaceBetween: 40 } 
            }
        });
    });
</script>



@endsection