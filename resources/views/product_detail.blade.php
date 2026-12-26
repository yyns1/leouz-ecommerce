@extends('frontend_layout')

@section('content')
@php
    $colorMap = [
    'Siyah'     => ['name' => 'Black',   'hex' => '#000000'],
    'Beyaz'     => ['name' => 'White',   'hex' => '#ffffff', 'border' => true],
    'Kırmızı'   => ['name' => 'Red',     'hex' => '#ff0000'],
    'Mavi'      => ['name' => 'Blue',    'hex' => '#0000ff'],
    'Yeşil'     => ['name' => 'Green',   'hex' => '#008000'],
    'Sarı'      => ['name' => 'Yellow',  'hex' => '#ffff00'],
    'Turuncu'   => ['name' => 'Orange',  'hex' => '#ffa500'],
    'Lacivert'  => ['name' => 'Navy',    'hex' => '#000080'],
    'Bej'       => ['name' => 'Beige',   'hex' => '#f5f5dc'],
    'Gri'       => ['name' => 'Grey',    'hex' => '#808080'],
    'Kahve'     => ['name' => 'Brown',   'hex' => '#a52a2a'],      // Eski kayıtlar için
    'Kahverengi'=> ['name' => 'Brown',   'hex' => '#a52a2a'],      // YENİ EKLENEN
    'Pembe'     => ['name' => 'Pink',    'hex' => '#ffc0cb'],
    'Mor'       => ['name' => 'Purple',  'hex' => '#800080'],
    'Haki'      => ['name' => 'Khaki',   'hex' => '#c3b091'],      // YENİ EKLENEN
    'Bordo'     => ['name' => 'Burgundy','hex' => '#800020'],     // YENİ EKLENEN
];
@endphp

{{-- BREADCRUMB --}}
<section class="breadcrumb-area" style="position: relative; overflow: hidden;">
    <div class="ratio-container" style="position: relative; width: 100%; padding-top: 10%;">
        <img src="https://images.pexels.com/photos/996329/pexels-photo-996329.jpeg?auto=compress&cs=tinysrgb&w=1920" 
             style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; filter: brightness(0.6);">
    </div>
    <div class="container" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 2;">
        <div class="breadcrumb-index text-center text-white">
            <ul class="d-flex justify-content-center list-unstyled m-0 p-0 text-uppercase small fw-bold">
                <li><a href="{{ route('home') }}" class="text-white text-decoration-none">{{ __('home') }}</a></li>
                <li class="mx-2">/</li>
                <li><a href="{{ route('shop') }}" class="text-white text-decoration-none">{{ __('shop') }}</a></li>
                <li class="mx-2">/</li>
                <li class="text-white-50">{{ $product->name }}</li>
            </ul>
            <h2 class="mt-2 fw-bold">{{ $product->name }}</h2>
        </div>
    </div>
</section>

{{-- ÜRÜN DETAY ALANI --}}
<section class="product-details-page py-5">
    <div class="container">
        <div class="row">
            
            {{-- SOL: RESİM GALERİSİ --}}
            <div class="col-lg-6 mb-5">
                
                {{-- ANA SLIDER --}}
                <div class="swiper slider-main border mb-3 bg-light" id="main-slider">
                    <div class="swiper-wrapper" id="main-slider-wrapper">
                        @php
                            $defaultImages = $product->images->where('color', null);
                            $defaultMain = $defaultImages->where('is_main', 1)->first();
                            $defaultHover = $defaultImages->where('is_hover', 1)->first();
                            $defaultGallery = $defaultImages->where('is_main', 0)->where('is_hover', 0);
                        @endphp
                        
                        {{-- Ana resim --}}
                        <div class="swiper-slide overflow-hidden" data-color="default">
                            <img src="{{ $defaultMain ? asset($defaultMain->image_path) : asset($product->image) }}" class="w-100 object-fit-cover zoom-image hover-pointer" style="height: 700px;" onclick="openLightbox(this.src)">
                        </div>
                        
                        {{-- Hover resmi --}}
                        @if($defaultHover)
                            <div class="swiper-slide overflow-hidden" data-color="default">
                                <img src="{{ asset($defaultHover->image_path) }}" class="w-100 object-fit-cover zoom-image hover-pointer" style="height: 700px;" onclick="openLightbox(this.src)">
                            </div>
                        @elseif($product->second_image)
                            <div class="swiper-slide overflow-hidden" data-color="default">
                                <img src="{{ asset($product->second_image) }}" class="w-100 object-fit-cover zoom-image hover-pointer" style="height: 700px;" onclick="openLightbox(this.src)">
                            </div>
                        @endif
                        
                        {{-- Galeri resimleri --}}
                     @foreach($defaultGallery as $img)
    {{-- Sadece resim yolu doluysa göster --}}
    @if(!empty($img->image_path)) 
        <div class="swiper-slide overflow-hidden" data-color="default">
            <img src="{{ asset($img->image_path) }}" class="w-100 object-fit-cover zoom-image hover-pointer" style="height: 700px;" onclick="openLightbox(this.src)">
        </div>
    @endif
@endforeach
                        
                        {{-- Video --}}
                        @if($product->video)
                            <div class="swiper-slide overflow-hidden bg-black d-flex align-items-center justify-content-center" style="height: 700px;" data-color="all">
                                <video controls class="w-100 h-100" style="object-fit: contain;">
                                    <source src="{{ asset($product->video) }}" type="video/mp4">
                                </video>
                            </div>
                        @endif
                    </div>
                    <div class="swiper-button-next text-dark"></div>
                    <div class="swiper-button-prev text-dark"></div>
                </div>

                {{-- KÜÇÜK RESİMLER (THUMBS) --}}
                <div class="swiper slider-thumbs w-100 overflow-hidden" id="thumb-slider">
                    <div class="swiper-wrapper" id="thumb-slider-wrapper">
                        {{-- Default Thumbnails --}}
                        <div class="swiper-slide border cursor-pointer" data-color="default">
                            <img src="{{ $defaultMain ? asset($defaultMain->image_path) : asset($product->image) }}" class="w-100 h-100 object-fit-cover">
                        </div>
                        
                        @if($defaultHover)
                            <div class="swiper-slide border cursor-pointer" data-color="default">
                                <img src="{{ asset($defaultHover->image_path) }}" class="w-100 h-100 object-fit-cover">
                            </div>
                        @elseif($product->second_image)
                            <div class="swiper-slide border cursor-pointer" data-color="default">
                                <img src="{{ asset($product->second_image) }}" class="w-100 h-100 object-fit-cover">
                            </div>
                        @endif
                        
                        @foreach($defaultGallery as $img)
                            <div class="swiper-slide border cursor-pointer" data-color="default">
                                <img src="{{ asset($img->image_path) }}" class="w-100 h-100 object-fit-cover">
                            </div>
                        @endforeach
                        
                        @if($product->video)
                            <div class="swiper-slide border cursor-pointer d-flex align-items-center justify-content-center bg-light" data-color="all">
                                <i class="bi bi-play-circle-fill fs-1 text-danger"></i>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- SAĞ: ÜRÜN BİLGİLERİ --}}
            <div class="col-lg-6 ps-lg-5">
                <h2 class="fw-bold mb-1">{{ $product->name }}</h2>
                
                @if($product->brand)
                    <div class="mb-2">
                       <a href="{{ route('shop', ['brands' => [$product->brand->id]]) }}" class="text-decoration-none">
                            <span class="badge bg-dark text-white text-uppercase px-3 py-2 btn-hover-effect" style="font-size: 0.8rem; letter-spacing: 1px; cursor: pointer;">
                                {{ $product->brand->name }}
                            </span>
                        </a>
                    </div>
                @endif

                <div class="d-flex align-items-center mb-3">
                    @php
                        $avgRating = $product->reviews->avg('rating') ?? 0;
                        $reviewCount = $product->reviews->count();
                        $fullStars = floor($avgRating); 
                        $halfStar = ($avgRating - $fullStars) >= 0.5; 
                        $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0); 
                    @endphp

                    <div class="text-warning me-2" style="font-size: 14px;">
                        @for ($i = 0; $i < $fullStars; $i++) <i class="bi bi-star-fill"></i> @endfor
                        @if ($halfStar) <i class="bi bi-star-half"></i> @endif
                        @for ($i = 0; $i < $emptyStars; $i++) <i class="bi bi-star"></i> @endfor
                    </div>
                    <span class="text-muted small">
                        {{ $reviewCount > 0 ? $reviewCount . ' ' . __('reviews') : __('no_reviews') }}
                    </span>
                </div>
                
                @if($product->is_active == 1)
                    <div class="fs-3 mb-4">
                        <span class="fw-bold text-dark">€{{ $product->price }} </span>
                        @if($product->old_price)
                            <span class="text-decoration-line-through text-muted ms-2 fs-5">€{{ $product->old_price }} </span>
                        @endif
                    </div>
                @endif

                <p class="text-muted mb-4">{{ Str::limit(strip_tags($product->description), 150) }}</p>

                @if($product->is_active == 1)
                    <form action="{{ route('add.to.cart', $product->id) }}" method="POST">
                        @csrf
                        
                        {{-- RENK SEÇİMİ --}}
                        @if($product->colors)
                        <div class="mb-4">
                            <h6 class="fw-bold small text-uppercase mb-2">
                                Color: <span id="selected-color-name" class="text-muted fw-normal">Select Color</span>
                            </h6>
                            <div class="d-flex gap-3 flex-wrap">
                                @foreach(explode(',', $product->colors) as $colorKey)
                                    @php
                                        $colorKey = trim($colorKey);
                                        $colorData = $colorMap[$colorKey] ?? ['name' => $colorKey, 'hex' => '#cccccc'];
                                    @endphp
                                    <div class="color-wrapper">
                                        <input type="radio" class="btn-check" name="color" id="color-{{ $loop->index }}" value="{{ $colorData['name'] }}" autocomplete="off" required>
                                        <label class="color-option" 
                                               for="color-{{ $loop->index }}" 
                                               data-name="{{ $colorData['name'] }}"
                                               data-original-color="{{ $colorKey }}"
                                               style="background-color: {{ $colorData['hex'] }}; {{ isset($colorData['border']) ? 'border: 1px solid #ddd;' : '' }}"
                                               title="{{ $colorData['name'] }}">
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        {{-- BEDEN SEÇİMİ --}}
                        @if($product->sizes)
                        <div class="mb-4">
                            <h6 class="fw-bold small text-uppercase mb-2">{{ __('size') }}</h6>
                            <div class="d-flex gap-2">
                                @foreach(explode(',', $product->sizes) as $size)
                                <input type="radio" class="btn-check" name="size" id="size-{{ $loop->index }}" value="{{ $size }}" autocomplete="off" required>
                                <label class="btn btn-outline-dark rounded-0 px-3 py-1" for="size-{{ $loop->index }}">{{ $size }}</label>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <div class="d-flex gap-3 mb-4">
                            <div class="input-group" style="width: 120px;">
                                <button class="btn btn-outline-secondary rounded-0" type="button" onclick="this.parentNode.querySelector('input[type=number]').stepDown()">-</button>
                                <input type="number" name="quantity" class="form-control text-center border-secondary" value="1" min="1">
                                <button class="btn btn-outline-secondary rounded-0" type="button" onclick="this.parentNode.querySelector('input[type=number]').stepUp()">+</button>
                            </div>
                            <button type="submit" class="btn btn-dark rounded-0 px-5 fw-bold flex-grow-1">{{ __('add_to_cart_upper') }}</button>
                        </div>
                    </form>
                @else
                    <div class="alert alert-danger rounded-0 mb-4 d-flex align-items-center">
                        <i class="bi bi-exclamation-circle-fill fs-4 me-3"></i>
                        <div>
                            <h6 class="fw-bold mb-0 text-uppercase">{{ __('currently_unavailable') }}</h6>
                            <small>This product is not available for sale at the moment.</small>
                        </div>
                    </div>
                    <button class="btn btn-secondary rounded-0 px-5 fw-bold w-100 mb-4 disabled" disabled>
                        {{ __('sold_out') }}
                    </button>
                @endif

                <div class="d-flex gap-4 mb-4 small text-muted">
                    <button class="btn btn-link text-decoration-none text-muted p-0 wishlist-toggle" data-id="{{ $product->id }}">
                        <i class="bi bi-heart me-1"></i> {{ __('add_to_favorites') }}
                    </button>
                    <a href="#" class="text-decoration-none text-muted"><i class="bi bi-rulers me-1"></i> {{ __('size_guide') }}</a>
                    <a href="#" class="text-decoration-none text-muted"><i class="bi bi-share me-1"></i> {{ __('share') }}</a>
                </div>

                <div class="border rounded-0 p-3 mb-3">
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-truck fs-5 me-3 text-muted"></i>
                        <div>
                            <h6 class="fw-bold mb-0 small">{{ __('free_shipping_returns') }}</h6>
                            <small class="text-muted">Free standard shipping on all orders</small>
                        </div>
                    </div>
                </div>
                <div class="border rounded-0 p-3">
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-shield-check fs-5 me-3 text-muted"></i>
                        <div>
                            <h6 class="fw-bold mb-0 small">{{ __('secure_payment') }}</h6>
                            <small class="text-muted">{{ __('secure_payment_desc') }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- AÇIKLAMA VE YORUMLAR --}}
<section class="py-5 bg-light border-top">
    <div class="container">
        <ul class="nav nav-tabs justify-content-center border-0 mb-4" id="productTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active bg-transparent border-0 fw-bold text-uppercase text-dark" id="desc-tab" data-bs-toggle="tab" data-bs-target="#desc" type="button" role="tab">{{ __('description') }}</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link bg-transparent border-0 fw-bold text-uppercase text-muted" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button" role="tab">{{ __('reviews') }} ({{ $product->reviews->count() }})</button>
            </li>
        </ul>
        
        <div class="tab-content text-center" id="productTabContent">
            <div class="tab-pane fade show active" id="desc" role="tabpanel">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-muted text-start">
                        {!! $product->description !!}
                    </div>
                </div>
            </div>
            
            <div class="tab-pane fade" id="reviews" role="tabpanel">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-start">
                        <div class="review-list mb-5">
                            @forelse($product->reviews as $review)
                                <div class="review-item border-bottom pb-3 mb-3" id="review-item-{{ $review->id }}">
                                    <div class="d-flex justify-content-between">
                                        <div class="w-100">
                                            <h6 class="fw-bold mb-0">{{ $review->user->name ?? 'User' }}</h6>
                                            <div class="text-warning small mb-2">
                                                @for($i=1; $i<=5; $i++) <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}"></i> @endfor
                                                <span class="text-muted ms-2" style="font-size: 12px;">{{ $review->created_at->diffForHumans() }}</span>
                                            </div>
                                            <p class="text-muted mb-2" id="review-comment-{{ $review->id }}">{{ $review->comment }}</p>
                                            @if($review->image)
                                                <div class="mt-2">
                                                    <a href="javascript:void(0);" onclick="openReviewImage('{{ asset($review->image) }}')">
                                                        <img src="{{ asset($review->image) }}" style="width: 80px; height: 80px; object-fit: cover;" class="border rounded hover-zoom">
                                                    </a>
                                                </div>
                                            @endif
                                            @if(Auth::id() === $review->user_id)
                                                <div class="edit-form d-none mt-3 p-3 bg-light rounded" id="edit-form-{{ $review->id }}">
                                                    <form action="{{ route('review.update', $review->id) }}" method="POST">
                                                        @csrf @method('PUT')
                                                        <div class="mb-2">
                                                            <label class="small fw-bold">{{ __('update_rating') }}</label>
                                                            <select name="rating" class="form-select form-select-sm w-auto">
                                                                @for($i=1; $i<=5; $i++) <option value="{{ $i }}" {{ $review->rating == $i ? 'selected' : '' }}>{{ $i }} {{ __('stars') }}</option> @endfor
                                                            </select>
                                                        </div>
                                                        <div class="mb-2"><textarea name="comment" class="form-control form-control-sm" rows="3">{{ $review->comment }}</textarea></div>
                                                        <button type="submit" class="btn btn-dark btn-sm rounded-0">{{ __('update') }}</button>
                                                        <button type="button" class="btn btn-secondary btn-sm rounded-0" onclick="toggleEdit('{{ $review->id }}')">{{ __('cancel') }}</button>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>
                                        @if(Auth::check() && (Auth::user()->role === 'admin' || Auth::id() === $review->user_id))
                                            <div class="ms-3 d-flex flex-column gap-2">
                                                <form action="{{ route('review.destroy', $review->id) }}" method="POST" onsubmit="return confirm('{{ __('delete_confirm') }}');">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-link text-danger p-0"><i class="bi bi-trash"></i></button>
                                                </form>
                                                @if(Auth::id() === $review->user_id)
                                                    <button type="button" class="btn btn-link text-primary p-0" onclick="toggleEdit('{{ $review->id }}')"><i class="bi bi-pencil-square"></i></button>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4 text-muted"><p>{{ __('no_reviews') }}</p></div>
                            @endforelse
                        </div>

                        @auth
                            <div class="review-form bg-light p-4 rounded-0">
                                <h5 class="fw-bold text-uppercase mb-3">{{ __('write_review') }}</h5>
                                <form action="{{ route('review.store', $product->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label fw-bold small">{{ __('your_rating') }}</label>
                                        <div class="rate">
                                            <input type="radio" id="star5" name="rating" value="5" required /><label for="star5">5</label>
                                            <input type="radio" id="star4" name="rating" value="4" /><label for="star4">4</label>
                                            <input type="radio" id="star3" name="rating" value="3" /><label for="star3">3</label>
                                            <input type="radio" id="star2" name="rating" value="2" /><label for="star2">2</label>
                                            <input type="radio" id="star1" name="rating" value="1" /><label for="star1">1</label>
                                        </div>
                                    </div>
                                    <div class="mb-3"><label class="form-label fw-bold small">{{ __('your_review') }}</label><textarea name="comment" class="form-control rounded-0" rows="3" required></textarea></div>
                                    <div class="mb-3"><label class="form-label fw-bold small">{{ __('add_photo_optional') }}</label><input type="file" name="image" class="form-control rounded-0" accept="image/*"></div>
                                    <button type="submit" class="btn btn-dark rounded-0 px-4">{{ __('submit_review') }}</button>
                                </form>
                            </div>
                        @else
                            <div class="alert alert-warning rounded-0 text-center">{{ __('login_to_review') }} <a href="{{ route('login') }}" class="fw-bold text-dark">{{ __('login') }}</a></div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ÖNERİLEN ÜRÜNLER --}}
<section class="py-5">
    <div class="container">
        <h3 class="fw-bold text-center text-uppercase mb-5">Recommended Products</h3>
        <div class="row">
            @foreach($relatedProducts as $related)
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="product-card h-100 position-relative group">
                    <div class="product-image overflow-hidden" style="height: 500px;">
                        <a href="{{ route('product.detail', $related->slug) }}">
                            <img src="{{ asset($related->image) }}" class="w-100 h-100 object-fit-cover">
                        </a>
                    </div>
                    <div class="p-3 text-center">
                        <h6 class="mb-1 text-truncate"><a href="{{ route('product.detail', $related->slug) }}" class="text-dark text-decoration-none">{{ $related->name }}</a></h6>
                        <span class="fw-bold">€{{ $related->price }} </span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

{{-- MODALS --}}
<div class="modal fade" id="productLightboxModal" tabindex="-1" aria-hidden="true" style="background: rgba(0,0,0,0.6);">
    <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 40%;">
        <div class="modal-content bg-transparent border-0 shadow-none">
            <div class="modal-body text-center position-relative p-0 d-flex justify-content-center align-items-center" style="height: 80vh;">
            <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-4 p-2 bg-white rounded-circle" data-bs-dismiss="modal" aria-label="Close" style="z-index: 1051; opacity: 0.8;"></button>
                <img id="lightboxImage" src="" class="img-fluid rounded shadow-lg" style="max-height: 90vh; max-width: 90vw; object-fit: contain;">
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="reviewImageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-transparent border-0 shadow-none">
            <div class="modal-body text-center position-relative p-0">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 p-2 bg-white rounded-circle" data-bs-dismiss="modal" aria-label="Close" style="z-index: 1051; opacity: 0.8;"></button>
                <img id="reviewModalImage" src="" class="img-fluid rounded shadow-lg" style="max-height: 85vh; object-fit: contain;">
            </div>
        </div>
    </div>
</div>

<style>
    .hover-pointer { cursor: zoom-in; }
    .rate { float: left; height: 46px; padding: 0 10px; position: relative; }
    .rate:not(:checked) > input { position: absolute; opacity: 0; width: 0; height: 0; pointer-events: none; }
    .rate:not(:checked) > label { float: right; width: 1em; overflow: hidden; white-space: nowrap; cursor: pointer; font-size: 30px; color: #ccc; }
    .rate:not(:checked) > label:before { content: '★ '; }
    .rate > input:checked ~ label { color: #ffc700; }
    .rate:not(:checked) > label:hover, .rate:not(:checked) > label:hover ~ label { color: #deb217; }
    .rate > input:checked + label:hover, .rate > input:checked + label:hover ~ label, .rate > input:checked ~ label:hover, .rate > input:checked ~ label:hover ~ label, .rate > label:hover ~ input:checked ~ label { color: #c59b08; }
    .nav-tabs { border-bottom: 1px solid #dee2e6; }
    .nav-tabs .nav-link { color: #adb5bd !important; border: none !important; border-bottom: 2px solid transparent !important; background: transparent !important; transition: all 0.3s ease; font-weight: bold; text-transform: uppercase; }
    .nav-tabs .nav-link.active, .nav-tabs .nav-link:hover { color: #000 !important; border-bottom: 2px solid #000 !important; }
    .slider-main .swiper-slide { cursor: zoom-in; overflow: hidden; }
    .slider-main .swiper-slide img.zoom-image { transition: transform 0.2s ease-out; transform-origin: center center; will-change: transform; }
    .color-option { width: 35px; height: 35px; border-radius: 50%; cursor: pointer; border: 1px solid #e5e5e5; display: inline-block; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
    .color-option.active { box-shadow: 0 0 0 2px #fff, 0 0 0 4px #000; transform: scale(1.1); }
    .slider-thumbs .swiper-slide { height: 100px; opacity: 0.5; border: 1px solid transparent; border-radius: 4px; overflow: hidden; transition: all 0.3s; }
    .slider-thumbs .swiper-slide-thumb-active { opacity: 1; border: 2px solid #000 !important; }
    .slider-thumbs img { width: 100%; height: 100%; object-fit: cover; }
    .mb-3:after { content: ""; display: table; clear: both; }
    .hover-zoom { cursor: zoom-in; transition: transform 0.2s; }
    .hover-zoom:hover { transform: scale(1.05); }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        
        // 1. VERİ TANIMLAMALARI
        const productImages = @json($imagesByColor);
        let mainSwiper, thumbSwiper;
        
        // 2. SWIPER BAŞLATMA
        function initSwiper() {
            if (thumbSwiper) thumbSwiper.destroy(true, true);
            if (mainSwiper) mainSwiper.destroy(true, true);

            thumbSwiper = new Swiper(".slider-thumbs", {
                spaceBetween: 15,
                slidesPerView: 4,
                direction: 'horizontal',
                freeMode: true,
                watchSlidesProgress: true,
            });
            
            mainSwiper = new Swiper(".slider-main", {
                spaceBetween: 10,
                navigation: {
                    nextEl: ".swiper-button-next",
                    prevEl: ".swiper-button-prev",
                },
                thumbs: {
                    swiper: thumbSwiper,
                },
            });
        }
        
        // İlk başlatma
        initSwiper();
        
        // 3. ZOOM İŞLEVİ (Fonksiyon olarak ayrıldı, böylece tekrar çağrılabilir)
        function attachZoomEvents() {
            const zoomSlides = document.querySelectorAll('.slider-main .swiper-slide');
            zoomSlides.forEach(slide => {
                const img = slide.querySelector('img.zoom-image');
                if (!img) return; // Video varsa atla

                slide.addEventListener('mousemove', function(e) {
                    const rect = slide.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    
                    const xPercent = Math.round(100 * x / rect.width);
                    const yPercent = Math.round(100 * y / rect.height);
                    
                    img.style.transformOrigin = `${xPercent}% ${yPercent}%`;
                    img.style.transform = 'scale(1.5)';
                });

                slide.addEventListener('mouseleave', function() {
                    img.style.transformOrigin = 'center center';
                    img.style.transform = 'scale(1)';
                });
            });
        }

        // Sayfa ilk yüklendiğinde Zoom'u ekle
        attachZoomEvents();

        // 4. RENK SEÇİMİ VE GÖRSEL GÜNCELLEME
        const colorOptions = document.querySelectorAll('.color-option');
        const colorLabel = document.getElementById('selected-color-name');
        const mainWrapper = document.getElementById('main-slider-wrapper');
        const thumbWrapper = document.getElementById('thumb-slider-wrapper');
        
        colorOptions.forEach(option => {
            option.addEventListener('click', function() {
                // Aktif renk işaretle
                colorOptions.forEach(opt => opt.classList.remove('active'));
                this.classList.add('active');
                
                // Label güncelle
                if(colorLabel) {
                    colorLabel.innerText = this.getAttribute('data-name');
                    colorLabel.classList.remove('text-muted');
                    colorLabel.classList.add('text-dark', 'fw-bold');
                }
                
                // Seçilen renk
               // Seçilen renk (Türkçe orijinal renk adı)
const selectedColor = this.getAttribute('data-original-color');

console.log('Seçilen renk:', selectedColor);
console.log('Mevcut renkler:', Object.keys(productImages));
console.log('Tüm productImages:', productImages);

// Default renk mi kontrol et
const isDefaultColor = !selectedColor || selectedColor === 'null' || selectedColor === '' || selectedColor === null;

// Renk görsellerini bul
let colorImages = null;

if (isDefaultColor) {
    // Default renk ise 'default' veya null key'ini kullan
    colorImages = productImages['default'] || productImages[null] || productImages[''] || [];
    console.log('Default renk seçildi');
} else {
    // Renk seçildiyse o renge ait görselleri bul
    // Önce tam eşleşme
    if (productImages[selectedColor]) {
        colorImages = productImages[selectedColor];
        console.log('Tam eşleşme bulundu:', selectedColor);
    } else {
        // Büyük/küçük harf duyarsız eşleşme
        for (let color in productImages) {
            if (color && color.toLowerCase().trim() === selectedColor.toLowerCase().trim()) {
                colorImages = productImages[color];
                console.log('Eşleşme bulundu (case-insensitive):', color);
                break;
            }
        }
    }
}

// Görsel yoksa defaulta dön
if (!colorImages || colorImages.length === 0) {
    colorImages = productImages['default'] || productImages[null] || productImages[''] || [];
    console.log('Default görsellere dönüldü, görsel sayısı:', colorImages.length);
}

console.log('Bulunan görseller:', colorImages);

// HTML Temizle
mainWrapper.innerHTML = '';
thumbWrapper.innerHTML = '';

// Yeni Görselleri Ekle
if (colorImages && colorImages.length > 0) {
    
    // Ana, Hover ve Galeri ayrımı
    const mainImg = colorImages.find(img => img.is_main == 1 && img.image_path);
    const hoverImg = colorImages.find(img => img.is_hover == 1 && img.image_path);
    const galleryImgs = colorImages.filter(img => img.is_main == 0 && img.is_hover == 0 && img.image_path);
    const assetUrl = "{{ asset('') }}";

    // Helper Fonksiyon: Slayt HTML oluştur
    const createSlide = (path) => {
        if (!path) return ''; // Boş path kontrolü
        const fullPath = path.startsWith('http') ? path : assetUrl + path;
        return `
            <div class="swiper-slide overflow-hidden">
                <img src="${fullPath}" class="w-100 object-fit-cover zoom-image hover-pointer" style="height: 700px;" onclick="openLightbox('${fullPath}')">
            </div>`;
    };
    
    const createThumb = (path) => {
        if (!path) return ''; // Boş path kontrolü
        const fullPath = path.startsWith('http') ? path : assetUrl + path;
        return `
            <div class="swiper-slide border cursor-pointer">
                <img src="${fullPath}" class="w-100 h-100 object-fit-cover">
            </div>`;
    };

    // 1. Ana Resim (MUTLAKA OLMALI)
    if (mainImg && mainImg.image_path) {
        mainWrapper.innerHTML += createSlide(mainImg.image_path);
        thumbWrapper.innerHTML += createThumb(mainImg.image_path);
        console.log('Ana resim eklendi:', mainImg.image_path);
    } else {
        console.error('Ana resim bulunamadı!');
    }

    // 2. Hover Resim (SADECE DEFAULT RENKTE)
    if (isDefaultColor) {
        if (hoverImg && hoverImg.image_path) {
            mainWrapper.innerHTML += createSlide(hoverImg.image_path);
            thumbWrapper.innerHTML += createThumb(hoverImg.image_path);
            console.log('Hover resim eklendi (default):', hoverImg.image_path);
        } else {
            // Default hover resmi varsa onu kullan
            @if($defaultHover)
            const defaultHoverPath = '{{ asset($defaultHover->image_path) }}';
            mainWrapper.innerHTML += `
                <div class="swiper-slide overflow-hidden">
                    <img src="${defaultHoverPath}" class="w-100 object-fit-cover zoom-image hover-pointer" style="height: 700px;" onclick="openLightbox('${defaultHoverPath}')">
                </div>`;
            thumbWrapper.innerHTML += `
                <div class="swiper-slide border cursor-pointer">
                    <img src="${defaultHoverPath}" class="w-100 h-100 object-fit-cover">
                </div>`;
            @endif
        }
    }
    // Renk seçildiyse hover resmi EKLEME

    // 3. Galeri Resimleri (Sadece image_path olanları)
    if (galleryImgs && galleryImgs.length > 0) {
        galleryImgs.forEach(img => {
    // BURASI ÖNEMLİ: Eğer resim yolu null veya boş değilse ekle
    if (img.image_path && img.image_path.trim() !== "") {
        mainWrapper.innerHTML += createSlide(img.image_path);
        thumbWrapper.innerHTML += createThumb(img.image_path);
    }
});
        console.log('Galeri resimleri eklendi:', galleryImgs.length);
    }
}
                
                // Video varsa ekle (her zaman)
                @if($product->video)
                    mainWrapper.innerHTML += `
                        <div class="swiper-slide overflow-hidden bg-black d-flex align-items-center justify-content-center" style="height: 700px;">
                            <video controls class="w-100 h-100" style="object-fit: contain;">
                                <source src="{{ asset($product->video) }}" type="video/mp4">
                            </video>
                        </div>`;
                    thumbWrapper.innerHTML += `
                        <div class="swiper-slide border cursor-pointer d-flex align-items-center justify-content-center bg-light">
                            <i class="bi bi-play-circle-fill fs-1 text-danger"></i>
                        </div>`;
                @endif
                
                // Swiper'ı ve Zoom'u yeniden başlat
                // Swiper'ı ve Zoom'u yeniden başlat (biraz gecikme ile)
// Swiper'ı ve Zoom'u yeniden başlat
// Önce HTML'in DOM'a eklenmesini bekle
setTimeout(() => {
    // Önce eski Swiper'ları yok et
    if (mainSwiper) {
        try {
            mainSwiper.destroy(true, true);
        } catch(e) {
            console.error('Main Swiper destroy hatası:', e);
        }
        mainSwiper = null;
    }
    if (thumbSwiper) {
        try {
            thumbSwiper.destroy(true, true);
        } catch(e) {
            console.error('Thumb Swiper destroy hatası:', e);
        }
        thumbSwiper = null;
    }
    
    // DOM'un güncellendiğinden emin ol
    console.log('Main wrapper içeriği:', mainWrapper.innerHTML.length, 'karakter');
    console.log('Thumb wrapper içeriği:', thumbWrapper.innerHTML.length, 'karakter');
    
    // Yeni Swiper'ları başlat
    initSwiper();
    
    // Zoom event'lerini tekrar ekle
    setTimeout(() => {
        attachZoomEvents();
    }, 50);
}, 150);
            });
        });
    });

    // LIGHTBOX VE MODAL FONKSİYONLARI (Global Scope)
   function openLightbox(src) {
    document.getElementById('lightboxImage').src = src;
    var myModal = new bootstrap.Modal(document.getElementById('productLightboxModal'), {
        backdrop: true,  // Boşluğa tıklayınca kapanır
        keyboard: true   // ESC tuşu ile kapanır
    });
    myModal.show();
}

    function toggleEdit(reviewId) {
        const comment = document.getElementById('review-comment-' + reviewId);
        const form = document.getElementById('edit-form-' + reviewId);
        if (form.classList.contains('d-none')) {
            form.classList.remove('d-none');
            comment.classList.add('d-none');
        } else {
            form.classList.add('d-none');
            comment.classList.remove('d-none');
        }
    }
    
    function openReviewImage(src) {
        document.getElementById('reviewModalImage').src = src;
        var myModal = new bootstrap.Modal(document.getElementById('reviewImageModal'));
        myModal.show();
    }
</script>
@endsection