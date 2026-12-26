@extends('frontend_layout')

@section('content')


{{-- BANNER BÖLÜMÜ --}}
<section class="breadcrumb-area" style="position: relative; overflow: hidden;">
    <div class="ratio-container" style="position: relative; width: 100%; padding-top: 15%;">
        <img src="{{ $bannerImage ?? asset('uploads/categories/shop-banner.jpg') }}" 
             style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; filter: brightness(0.6);">
    </div>
    <div class="container" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 2;">
        <div class="text-center text-white">
            <h1 class="fw-bold text-uppercase display-5">{{ $bannerTitle ?? 'Shop' }}</h1>
            <p class="small text-white-50 mb-0">{{ $bannerSubtitle ?? 'Discover our latest collections' }}</p>
        </div>
    </div>
</section>

<section class="shop-page py-5">
    <div class="container">
        <div class="row">
            
            {{-- ================================================= --}}
            {{-- SOL SIDEBAR (DESKTOP İÇİN FİLTRELER)              --}}
            {{-- ================================================= --}}
            <div class="col-lg-3 mb-5 pe-lg-5 d-none d-lg-block">
                
                {{-- FORM BAŞLANGICI: Kategoriler ve Fiyat tek formda --}}
                <form action="{{ route('shop') }}" method="GET" id="desktopFilterForm">

                    {{-- Mevcut Arama ve Sıralamayı Koru --}}
                    @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
                    @if(request('sort')) <input type="hidden" name="sort" value="{{ request('sort') }}"> @endif

                    {{-- 1. KATEGORİLER (Checkbox Mantığı) --}}
                    <div class="filter-widget mb-5">
                        <h6 class="fw-bold text-uppercase mb-3 border-bottom pb-2">{{ __('categories') }}</h6>
                        
                        <ul class="list-unstyled">
                            {{-- TÜM ÜRÜNLER LİNKİ --}}
                            <li class="mb-2">
                                <a href="{{ route('shop') }}" class="text-decoration-none d-flex justify-content-between align-items-center {{ !request('category_id') && !request('sub_categories') ? 'fw-bold text-dark' : 'text-muted' }}">
                                    <span>{{ __('all_products') }}</span>
                                    <span class="badge bg-light text-dark rounded-pill border">{{ \App\Models\Product::where('is_active', 1)->count() }}</span>
                                </a>
                            </li>

                            {{-- KATEGORİ DÖNGÜSÜ --}}
                            @foreach($globalCategories as $cat)
                                <li class="mb-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        {{-- ANA KATEGORİ LİNKİ (Tıklayınca o ana kategoriye gider) --}}
                                        <a href="{{ route('shop', ['category_id' => $cat->id]) }}" 
                                           class="text-decoration-none flex-grow-1 {{ request('category_id') == $cat->id ? 'fw-bold text-dark' : 'text-muted' }}">
                                            {{ $cat->name }}
                                        </a>

                                        {{-- OK İŞARETİ (Alt kategorileri açıp kapamak için) --}}
                                        @if($cat->children->count() > 0)
                                            <button class="btn btn-sm p-0 border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#desktop-cat-{{ $cat->id }}" aria-expanded="{{ request('category_id') == $cat->id ? 'true' : 'false' }}">
                                                <i class="bi bi-chevron-down small"></i>
                                            </button>
                                        @endif
                                    </div>

                                    {{-- ALT KATEGORİLER (CHECKBOX) --}}
                                    @if($cat->children->count() > 0)
                                        @php
                                            // Ana kategori seçiliyse veya alt kategorilerden biri seçiliyse menü açık gelsin
                                            $isOpen = request('category_id') == $cat->id || 
                                                      (request('sub_categories') && array_intersect($cat->children->pluck('id')->toArray(), request('sub_categories')));
                                        @endphp
                                        
                                        <div class="collapse {{ $isOpen ? 'show' : '' }} mt-2 ps-3" id="desktop-cat-{{ $cat->id }}">
                                            <ul class="list-unstyled border-start ps-3 mb-0">
                                                {{-- Kendi ID'sini de ekleyelim (Opsiyonel) --}}
                                                
                                                @foreach($cat->children as $child)
                                                <li class="mb-1">
                                                    <div class="form-check">
                                                        <input class="form-check-input rounded-0" 
                                                               type="checkbox" 
                                                               name="sub_categories[]" 
                                                               value="{{ $child->id }}" 
                                                               id="desktop-sub-{{ $child->id }}"
                                                               {{ in_array($child->id, request('sub_categories', [])) ? 'checked' : '' }}
                                                               onchange="this.form.submit()"> {{-- Tıklayınca formu gönder --}}
                                                        
                                                        <label class="form-check-label small text-muted cursor-pointer" for="desktop-sub-{{ $child->id }}">
                                                            {{ $child->name }} 
                                                            <span class="text-black-50" style="font-size: 10px;">({{ $child->products_count }})</span>
                                                        </label>
                                                    </div>
                                                </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
   
                    {{-- ========================================== --}}
{{-- 2. MARKA FİLTRESİ (YENİ EKLEME)            --}}
{{-- ========================================== --}}
<div class="filter-widget mb-5">
    <h6 class="fw-bold text-uppercase mb-3 border-bottom pb-2">Brands</h6>
    
    {{-- Çok fazla marka olursa uzamasın diye scroll koyduk --}}
    <div style="max-height: 200px; overflow-y: auto; overflow-x: hidden;" class="pe-2">
        <ul class="list-unstyled mb-0">
            @if(isset($brands) && count($brands) > 0)
                @foreach($brands as $brand)
                <li class="mb-1">
                    <div class="form-check">
                        {{-- name="brands[]" diyerek çoklu seçim yapıyoruz --}}
                        <input class="form-check-input rounded-0" 
                               type="checkbox" 
                               name="brands[]" 
                               value="{{ $brand->id }}" 
                               id="brand-{{ $brand->id }}"
                               {{ in_array($brand->id, request('brands', [])) ? 'checked' : '' }}
                               onchange="this.form.submit()"> {{-- Seçince formu gönder --}}
                        
                        <label class="form-check-label small text-muted cursor-pointer" for="brand-{{ $brand->id }}">
                            {{ $brand->name }} 
                            <span class="text-black-50" style="font-size: 10px;">({{ $brand->products_count }})</span>
                        </label>
                    </div>
                </li>
                @endforeach
            @else
                <li class="text-muted small">No brands available.</li>
            @endif
        </ul>
    </div>
</div>
{{-- ========================================== --}}
                    {{-- 2. FİYAT FİLTRESİ --}}
                    <div class="filter-widget mb-5">
                        <h6 class="fw-bold text-uppercase mb-3 border-bottom pb-2">{{ __('price') }}</h6>
                        
                        {{-- Eğer sadece ana kategori seçiliyse (checkbox yoksa) ID'yi sakla --}}
                        @if(request('category_id') && !request('sub_categories'))
                            <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                        @endif

                        <div class="price-slider-wrapper mb-4">
                            <div class="slider-track"></div>
                            <input type="range" min="0" max="5000" value="{{ request('min_price', 0) }}" id="slider-1" oninput="slideOne()">
                            <input type="range" min="0" max="5000" value="{{ request('max_price', 5000) }}" id="slider-2" oninput="slideTwo()">
                        </div>

                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="input-group input-group-sm">
                                €<span class="input-group-text bg-white border-end-0"></span>
                                <input type="number" name="min_price" id="range1" min="0" max="5000" value="{{ request('min_price', 0) }}" class="form-control text-center border-start-0 ps-0">
                            </div>
                            <span class="text-muted">-</span>
                            <div class="input-group input-group-sm">
                               €<span class="input-group-text bg-white border-end-0"></span>
                                <input type="number" name="max_price" id="range2" min="0" max="5000" value="{{ request('max_price', 5000) }}" class="form-control text-center border-start-0 ps-0">
                            </div>
                        </div>
                        
                        <div class="mt-3 text-end">
                            <button type="submit" class="btn btn-dark btn-sm rounded-0 w-100">{{ __('filter') }}</button>
                            <a href="{{ route('shop') }}" class="text-muted small text-decoration-none d-block mt-2">{{ __('reset_filters') }}</a>
                        </div>
                    </div>

                </form> {{-- Form Bitişi --}}


                {{-- ÖZEL ÜRÜN VEYA REKLAM ALANI --}}
                <div class="filter-widget mb-5">
                    <h6 class="fw-bold text-uppercase mb-3 border-bottom pb-2">{{ __('special_product') }}</h6>
                    @php $specialProduct = $products->first(); @endphp
                    @if($specialProduct)
                    <div class="card border-0 shadow-sm text-center">
                        <a href="{{ route('product.detail', $specialProduct->slug) }}">
                            <img src="{{ asset($specialProduct->image) }}" class="card-img-top rounded-0" alt="{{ $specialProduct->name }}">
                        </a>
                        <div class="card-body p-2">
                            <h6 class="small fw-bold mb-1">{{ $specialProduct->name }}</h6>
                            <span class="fw-bold text-dark">€{{ $specialProduct->price }} </span>
                        </div>
                    </div>
                    @endif
                </div>

                <div class="sidebar-banner mt-4">
                    <a href="#">
                        <img src="https://images.pexels.com/photos/1926769/pexels-photo-1926769.jpeg?auto=compress&cs=tinysrgb&w=600" class="w-100 h-100 object-fit-cover shadow-sm">
                    </a>
                </div>
            </div> 

            {{-- ================================================= --}}
            {{-- SAĞ TARAF (ÜRÜN LİSTELEME)                        --}}
            {{-- ================================================= --}}
            <div class="col-lg-9">
                
                <div class="shop-top-bar d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                    <div class="d-flex align-items-center gap-3">
                        <button class="btn btn-outline-dark btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#filterCanvas">
                            <i class="bi bi-funnel"></i> {{ __('filter') }}
                        </button>
                        <div class="d-none d-md-flex gap-2 text-muted">
                            <i class="bi bi-grid-3x3-gap-fill text-dark cursor-pointer"></i>
                            <i class="bi bi-list cursor-pointer"></i>
                        </div>
                    </div>

                    <span class="text-muted small d-none d-md-block">{{ __('showing_results') }} {{ $products->count() }} {{ __('results') }}</span>

                    <div class="d-flex align-items-center gap-2">
                        <label class="small text-muted mb-0 d-none d-md-block text-nowrap">{{ __('sort_by') }}</label>
                        <select class="form-select form-select-sm rounded-0 border-0 fw-bold text-end" style="width: auto; cursor: pointer;" onchange="location = this.value;">
                            @php 
                                $sort = request('sort'); 
                                function sortUrl($key) {
                                    return route('shop', array_merge(request()->all(), ['sort' => $key]));
                                }
                            @endphp
                            <option value="{{ sortUrl('featured') }}" {{ $sort == 'featured' ? 'selected' : '' }}>{{ __('featured_sort') }}</option>
                            <option value="{{ sortUrl('best_selling') }}" {{ $sort == 'best_selling' ? 'selected' : '' }}>{{ __('best_selling') }}</option>
                            <option value="{{ sortUrl('title_asc') }}" {{ $sort == 'title_asc' ? 'selected' : '' }}>{{ __('alphabetically_az') }}</option>
                            <option value="{{ sortUrl('title_desc') }}" {{ $sort == 'title_desc' ? 'selected' : '' }}>{{ __('alphabetically_za') }}</option>
                            <option value="{{ sortUrl('price_asc') }}" {{ $sort == 'price_asc' ? 'selected' : '' }}>{{ __('price_low_high') }}</option>
                            <option value="{{ sortUrl('price_desc') }}" {{ $sort == 'price_desc' ? 'selected' : '' }}>{{ __('price_high_low') }}</option>
                            <option value="{{ sortUrl('date_desc') }}" {{ $sort == 'date_desc' ? 'selected' : '' }}>{{ __('date_new_old') }}</option>
                            <option value="{{ sortUrl('date_asc') }}" {{ $sort == 'date_asc' ? 'selected' : '' }}>{{ __('date_old_new') }}</option>
                        </select>
                    </div>
                </div>

                <div class="row g-4">
                    @forelse($products as $product)
                    <div class="col-6 col-md-4">
                        
                        @php
                            $hoverImage = null;
                            if (!empty($product->second_image)) {
                                $hoverImage = $product->second_image;
                            } elseif ($product->images && $product->images->count() > 0) {
                                $firstImg = $product->images->first();
                                if(is_object($firstImg) && !empty($firstImg->image_path)) {
                                    $hoverImage = $firstImg->image_path;
                                } elseif(is_array($firstImg) && !empty($firstImg['image_path'])) {
                                    $hoverImage = $firstImg['image_path'];
                                }
                            }
                        @endphp

                        <div class="card h-100 border-0 product-card group {{ $hoverImage ? 'has-hover-img' : '' }}">
                            <div class="position-relative overflow-hidden bg-light" style="padding-top: 125%;">
                                <a href="{{ route('product.detail', $product->slug) }}">
                                    <img src="{{ asset($product->image) }}" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover product-img transition-img">
                                    
                                    @if($hoverImage)
                                    <img src="{{ asset($hoverImage) }}" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover product-img-hover opacity-0 transition-img">
                                    @endif
                                </a>
                                
                                <div class="product-actions position-absolute bottom-0 start-0 w-100 p-3 d-flex gap-2 justify-content-center opacity-0 translate-y-100 transition-all">
                                    <form action="{{ route('add.to.cart', $product->id) }}" method="POST">
                                        @csrf <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-light rounded-circle shadow-sm icon-btn" title="Add to Cart"><i class="bi bi-bag-plus"></i></button>
                                    </form>
                                    <button class="btn btn-light rounded-circle shadow-sm icon-btn wishlist-toggle" data-id="{{ $product->id }}"><i class="bi bi-heart"></i></button>
                                    
                                    <button type="button" class="btn btn-light rounded-circle shadow-sm icon-btn" data-bs-toggle="modal" data-bs-target="#quickViewModal{{ $product->id }}">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>

                                @if($product->old_price)
                                    <span class="position-absolute top-0 left-0 bg-danger text-white px-2 py-1 m-2 small fw-bold" style="font-size: 10px;">SALE</span>
                                @endif
                            </div>

                            <div class="card-body px-0 text-center">
                                <div class="text-muted small text-uppercase mb-1" style="font-size: 11px;">{{ optional($product->category)->name }}</div>
                                <h6 class="card-title mb-1">
                                    <a href="{{ route('product.detail', $product->slug) }}" class="text-dark text-decoration-none fw-bold link-hover">{{ $product->name }}</a>
                                </h6>
                                <div class="price">
                                    <span class="fw-bold text-dark">€{{ $product->price }} </span>
                                    @if($product->old_price)
                                        <span class="text-muted text-decoration-line-through ms-2 small">€{{ $product->old_price }} </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- QUICK VIEW MODAL --}}
                        <div class="modal fade" id="quickViewModal{{ $product->id }}" tabindex="-1" aria-hidden="true">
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
                                            <div class="col-md-6 ps-md-4">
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
                                                    {{-- BEDEN SEÇİMİ (Basitleştirilmiş) --}}
                                                    @if(isset($product->sizes))
                                                    <div class="mb-3">
                                                        <label class="small fw-bold mb-1 d-block">SIZE:</label>
                                                        <select name="size" class="form-select form-select-sm rounded-0 border-dark" style="max-width: 150px;">
                                                            @foreach(explode(',', $product->sizes) as $size)
                                                                <option value="{{ trim($size) }}">{{ trim($size) }}</option>
                                                            @endforeach
                                                        </select>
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

                    </div>
                    @empty
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-emoji-frown fs-1 text-muted mb-3 d-block"></i>
                        <h4 class="fw-bold">No products found</h4>
                        <p class="text-muted">Try changing your filters.</p>
                        <a href="{{ route('shop') }}" class="btn btn-dark rounded-0 px-4">{{ __('reset_filters') }}</a>
                    </div>
                    @endforelse
                </div>

                <div class="mt-5 d-flex justify-content-center">
                    @if($products instanceof \Illuminate\Pagination\LengthAwarePaginator)
                        {{ $products->withQueryString()->links() }}
                    @endif
                </div>

            </div> 
        </div>
    </div>
</section>

{{-- MOBİL FİLTRE (OFFCANVAS) --}}
<div class="offcanvas offcanvas-start" tabindex="-1" id="filterCanvas" aria-labelledby="filterCanvasLabel">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title fw-bold text-uppercase" id="filterCanvasLabel">{{ __('filter') }}</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        
        <form action="{{ route('shop') }}" method="GET" id="mobileFilterForm">
            @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
            @if(request('sort')) <input type="hidden" name="sort" value="{{ request('sort') }}"> @endif

            <div class="filter-widget mb-5">
                <h6 class="fw-bold text-uppercase mb-3 border-bottom pb-2">Categories</h6>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <a href="{{ route('shop') }}" class="text-decoration-none d-flex justify-content-between align-items-center {{ !request('category_id') && !request('sub_categories') ? 'fw-bold text-dark' : 'text-muted' }}">
                            <span>All Products</span>
                            <span class="badge bg-light text-dark rounded-pill border">{{ \App\Models\Product::where('is_active', 1)->count() }}</span>
                        </a>
                    </li>
                    @foreach($globalCategories as $cat)
                        <li class="mb-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('shop', ['category_id' => $cat->id]) }}" class="text-decoration-none flex-grow-1 {{ request('category_id') == $cat->id ? 'fw-bold text-dark' : 'text-muted' }}">{{ $cat->name }}</a>
                                @if($cat->children->count() > 0)
                                    <button class="btn btn-sm p-0 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mob-cat-{{ $cat->id }}"><i class="bi bi-chevron-down small"></i></button>
                                @endif
                            </div>
                            @if($cat->children->count() > 0)
                                @php $isOpen = request('category_id') == $cat->id || (request('sub_categories') && array_intersect($cat->children->pluck('id')->toArray(), request('sub_categories'))); @endphp
                                <div class="collapse {{ $isOpen ? 'show' : '' }} mt-2 ps-3" id="mob-cat-{{ $cat->id }}">
                                    <ul class="list-unstyled border-start ps-3">
                                        @foreach($cat->children as $child)
                                        <li class="mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input rounded-0" type="checkbox" name="sub_categories[]" value="{{ $child->id }}" id="mob-sub-{{ $child->id }}" {{ in_array($child->id, request('sub_categories', [])) ? 'checked' : '' }} onchange="this.form.submit()">
                                                <label class="form-check-label small text-muted" for="mob-sub-{{ $child->id }}">{{ $child->name }}</label>
                                            </div>
                                        </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
            {{-- ========================================== --}}
{{-- 2. MARKA FİLTRESİ (YENİ EKLEME)            --}}
{{-- ========================================== --}}
<div class="filter-widget mb-5">
    <h6 class="fw-bold text-uppercase mb-3 border-bottom pb-2">{{ __('brands') }}</h6>
    
    {{-- Çok fazla marka olursa uzamasın diye scroll koyduk --}}
    <div style="max-height: 200px; overflow-y: auto; overflow-x: hidden;" class="pe-2">
        <ul class="list-unstyled mb-0">
            @if(isset($brands) && count($brands) > 0)
                @foreach($brands as $brand)
                <li class="mb-1">
                    <div class="form-check">
                        {{-- name="brands[]" diyerek çoklu seçim yapıyoruz --}}
                        <input class="form-check-input rounded-0" 
                               type="checkbox" 
                               name="brands[]" 
                               value="{{ $brand->id }}" 
                               id="brand-{{ $brand->id }}"
                               {{ in_array($brand->id, request('brands', [])) ? 'checked' : '' }}
                               onchange="this.form.submit()"> {{-- Seçince formu gönder --}}
                        
                        <label class="form-check-label small text-muted cursor-pointer" for="brand-{{ $brand->id }}">
                            {{ $brand->name }} 
                            <span class="text-black-50" style="font-size: 10px;">({{ $brand->products_count }})</span>
                        </label>
                    </div>
                </li>
                @endforeach
            @else
                <li class="text-muted small">{{ __('no_brands') }}</li>
            @endif
        </ul>
    </div>
</div>
{{-- ========================================== --}}
            <div class="filter-widget mb-5">
                <h6 class="fw-bold text-uppercase mb-3 border-bottom pb-2">{{ __('price') }}</h6>
                @if(request('category_id') && !request('sub_categories')) <input type="hidden" name="category_id" value="{{ request('category_id') }}"> @endif
                <div class="d-flex align-items-center gap-2 mb-3">
                    <input type="number" name="min_price" class="form-control form-control-sm text-center" placeholder="Min" value="{{ request('min_price') }}">
                    <span>-</span>
                    <input type="number" name="max_price" class="form-control form-control-sm text-center" placeholder="Max" value="{{ request('max_price') }}">
                </div>
                <button type="submit" class="btn btn-dark btn-sm w-100 rounded-0">{{ __('apply') }}</button>
            </div>
        </form>
    </div>
</div>

<style>
    /* Ürün Kartları */
    .product-card { overflow: hidden; position: relative; }
    .product-img { z-index: 1; opacity: 1; transition: opacity 0.4s ease, transform 0.4s ease; }
    .product-img-hover { z-index: 2; opacity: 0; transition: opacity 0.4s ease, transform 0.4s ease; }
    .product-card:hover .product-img { transform: scale(1.05); }
    .product-card.has-hover-img:hover .product-img-hover { opacity: 1 !important; transform: scale(1.05); }
    .product-actions { opacity: 0; transform: translateY(20px); transition: all 0.3s ease-in-out; z-index: 10; }
    .product-card:hover .product-actions { opacity: 1 !important; transform: translateY(0) !important; }
    .icon-btn { width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; }
    .icon-btn:hover { background-color: #000; color: #fff; }
    .link-hover:hover { color: #6c757d !important; }
    @media (max-width: 991px) { .col-lg-3 { display: none; } }

    /* Fiyat Slider */
    .price-slider-wrapper { position: relative; width: 100%; height: 5px; margin-top: 10px; }
    .slider-track { width: 100%; height: 5px; background-color: #ddd; position: absolute; top: 0; border-radius: 5px; }
    .price-slider-wrapper input[type="range"] { -webkit-appearance: none; appearance: none; width: 100%; outline: none; position: absolute; margin: 0; top: 0; bottom: 0; background-color: transparent; pointer-events: none; }
    .price-slider-wrapper input[type="range"]::-webkit-slider-thumb { -webkit-appearance: none; height: 18px; width: 18px; cursor: pointer; background-color: #fff; border: 2px solid #000; border-radius: 50%; pointer-events: all; position: relative; z-index: 10; }
    .price-slider-wrapper input[type="range"]::-moz-range-thumb { height: 18px; width: 18px; cursor: pointer; background-color: #fff; border: 2px solid #000; border-radius: 50%; pointer-events: all; position: relative; z-index: 10; }
    
    /* Pagination */
    .pagination { display: flex; justify-content: center; gap: 5px; padding-left: 0; list-style: none; }
    .page-item .page-link { color: #000; background-color: #fff; border: 1px solid #dee2e6; border-radius: 5px; padding: 8px 16px; font-size: 14px; display: flex; align-items: center; justify-content: center; text-decoration: none; transition: all 0.3s ease-in-out; }
    .page-item .page-link:hover { z-index: 2; color: #fff; background-color: #000; border-color: #000; }
    .page-item.active .page-link { z-index: 1; color: #fff; background-color: #000; border-color: #000; }
    .page-item .page-link svg { width: 16px !important; height: 16px !important; }
    
    /* Renk Seçimi */
    input[type="radio"]:checked + label {
        border-color: #000 !important;
        box-shadow: 0 0 0 2px #fff, 0 0 0 4px #000;
    }
</style>

<script>
    let sliderOne = document.getElementById("slider-1");
    let sliderTwo = document.getElementById("slider-2");
    let displayValOne = document.getElementById("range1");
    let displayValTwo = document.getElementById("range2");
    let minGap = 100;
    let sliderTrack = document.querySelector(".slider-track");
    if(sliderOne && sliderTwo && sliderTrack) {
        let sliderMaxValue = document.getElementById("slider-1").max;
        function slideOne() {
            if (parseInt(sliderTwo.value) - parseInt(sliderOne.value) <= minGap) { sliderOne.value = parseInt(sliderTwo.value) - minGap; }
            displayValOne.value = sliderOne.value; fillColor();
        }
        function slideTwo() {
            if (parseInt(sliderTwo.value) - parseInt(sliderOne.value) <= minGap) { sliderTwo.value = parseInt(sliderOne.value) + minGap; }
            displayValTwo.value = sliderTwo.value; fillColor();
        }
        function fillColor() {
            let percent1 = (sliderOne.value / sliderMaxValue) * 100;
            let percent2 = (sliderTwo.value / sliderMaxValue) * 100;
            sliderTrack.style.background = `linear-gradient(to right, #dadae5 ${percent1}% , #000 ${percent1}% , #000 ${percent2}%, #dadae5 ${percent2}%)`;
        }
        window.onload = function() { fillColor(); };
    }
</script>
@endsection