@extends('frontend_layout')

@section('content')

{{-- 1. HERO BÖLÜMÜ (Banner) --}}
<section class="breadcrumb-area" style="position: relative; overflow: hidden;">
    <div class="ratio-container" style="position: relative; width: 100%; padding-top: 20%;">
        {{-- Arka plan için minimalist, moda odaklı bir görsel --}}
       <img src="{{ asset('uploads/about/about-banner.jpg') }}"
             alt="About Le Ouz" 
             style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; filter: brightness(0.5);">
    </div>
    <div class="container" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 2;">
        <div class="text-center text-white">
            <h1 class="fw-bold text-uppercase display-4" style="letter-spacing: 2px;">About Us</h1>
            <p class="small text-uppercase opacity-75 letter-spacing-1">Redefining Modern Luxury</p>
        </div>
    </div>
</section>

{{-- 2. HİKAYE VE İÇERİK BÖLÜMÜ --}}
<section class="about-content py-5 my-5">
    <div class="container">
        <div class="row align-items-center">
            
            {{-- SOL TARAFA GÖRSEL --}}
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="position-relative">
                    <img src="{{ asset('uploads/about/about-hero.jpg') }}"
                         alt="Le Ouz Fashion" 
                         class="img-fluid w-100 shadow-sm" 
                         style="filter: grayscale(100%);"> {{-- Siyah Beyaz Efekt --}}
                    
                    {{-- Dekoratif Çerçeve --}}
                    <div style="position: absolute; top: -15px; left: -15px; width: 100%; height: 100%; border: 2px solid #000; z-index: -1;"></div>
                </div>
            </div>

            {{-- SAĞ TARAFA METİN --}}
            <div class="col-lg-6 ps-lg-5">
                <h6 class="text-uppercase text-muted small fw-bold mb-2 letter-spacing-2">Who We Are</h6>
               <h2 class="fw-bold text-uppercase mb-4" style="font-family: 'Playfair Display', serif; font-style: italic; letter-spacing: 2px;">Le Ouz</h2>
                
                <p class="text-muted" style="line-height: 1.8;">
                    Le Ouz is a modern fashion brand created for those who appreciate <strong>luxury, quality, and timeless style</strong>. Inspired by high-end fashion standards, we believe exceptional design and premium quality should be accessible without unnecessary markups.
                </p>
                
                <p class="text-muted" style="line-height: 1.8;">
                    Our collections for men and women focus on refined silhouettes, carefully selected fabrics, and attention to detail. Every piece is designed to deliver a luxury feel while remaining attainable—because true style is about substance, not excess.
                </p>

                <p class="text-muted" style="line-height: 1.8;">
                    Le Ouz combines contemporary elegance with a corporate, minimalist approach to fashion. We aim to offer better quality at a fairer price, redefining modern luxury for today’s world.
                </p>

                <div class="mt-5 pt-3 border-top border-dark" style="max-width: 200px;">
                    <h4 class="fw-bold fst-italic text-dark mb-0" style="font-family: serif;">"Less... Better..."</h4>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- 3. ÖZELLİKLER (ICONS) --}}
<section class="values-area py-5 bg-light">
    <div class="container">
        <div class="row text-center g-4">
            
            <div class="col-md-4">
                <div class="p-4 bg-white border h-100 shadow-sm">
                    <i class="bi bi-gem fs-1 text-dark mb-3"></i>
                    <h5 class="fw-bold text-uppercase">Premium Quality</h5>
                    <p class="text-muted small mb-0">Carefully selected fabrics and attention to detail in every stitch.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-4 bg-white border h-100 shadow-sm">
                    <i class="bi bi-globe-europe-africa fs-1 text-dark mb-3"></i>
                    <h5 class="fw-bold text-uppercase">Online store</h5>
                    <p class="text-muted small mb-0">Combining contemporary elegance with European fashion standards.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-4 bg-white border h-100 shadow-sm">
                    <i class="bi bi-tag fs-1 text-dark mb-3"></i>
                    <h5 class="fw-bold text-uppercase">Fair Pricing</h5>
                    <p class="text-muted small mb-0">Accessible luxury without unnecessary markups.</p>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- CSS --}}
<style>
    .letter-spacing-1 { letter-spacing: 1px; }
    .letter-spacing-2 { letter-spacing: 2px; }
    @media(max-width: 768px){
        .ratio-container { padding-top: 50% !important; }
        .about-content { text-align: center; }
        .col-lg-6.ps-lg-5 { padding-left: 0 !important; margin-top: 30px; }
    }
</style>

@endsection