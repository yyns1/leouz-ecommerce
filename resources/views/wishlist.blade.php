@extends('frontend_layout')

@section('content')

<section class="wishlist-section py-5">
    <div class="container">
        <h2 class="fw-bold text-uppercase mb-4 text-center">{{ __('my_favorites') }}</h2>

        @if($products->count() > 0)
            <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-0 border-top border-start">
                @foreach($products as $product)
                <div class="col border-end border-bottom">
                    <div class="product-card h-100 position-relative group bg-white">
                        
                        <div class="product-image position-relative overflow-hidden" style="height: 400px;">
                            <a href="{{ route('product.detail', $product->slug) }}">
                                <img src="{{ asset($product->image) }}" class="img-fluid w-100 h-100 object-fit-cover">
                            </a>
                            
                            <button class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2 rounded-circle wishlist-toggle" 
                                    data-id="{{ $product->id }}" title="Remove">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>

                        <div class="p-3 text-center">
                            <h6 class="mb-1 text-truncate">{{ $product->name }}</h6>
                           @if($product->is_active)
                                <span class="fw-bold text-dark">€{{ $product->price }} </span>
                            @else
                                <span class="badge bg-secondary text-uppercase" style="font-weight: normal;">{{ __('out_of_stock') }}</span>
                            @endif
                            
                            @if($product->is_active)
                            <form action="{{ route('add.to.cart', $product->id) }}" method="POST" class="mt-2">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button class="btn btn-dark btn-sm w-100 rounded-0">{{ __('add_to_cart_upper') }}</button>
                            </form>
                            @else
                                <button class="btn btn-light btn-sm w-100 rounded-0 border mt-2 text-muted" disabled>{{ __('unavailable') }}</button>
                            @endif
                        </div>

                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-heart-break fs-1 text-muted"></i>
                <p class="mt-3 text-muted">{{ __('favorites_empty') }}</p>
                <a href="{{ route('shop') }}" class="btn btn-dark rounded-0">{{ __('start_shopping') }}</a>
            </div>
        @endif
    </div>
</section>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const removeButtons = document.querySelectorAll('.wishlist-toggle');

        removeButtons.forEach(btn => {
            btn.addEventListener('click', function(e) {
                // Tıklanan butonun içindeki bulunduğu kartı (.col) bul
                const card = this.closest('.col');

                if (card) {
                    // Animasyonla gizle
                    card.style.transition = 'all 0.4s ease';
                    card.style.opacity = '0';
                    card.style.transform = 'scale(0.8)';

                    // Animasyon bitince HTML'den tamamen sil
                    setTimeout(() => {
                        card.remove();
                        
                        // Eğer listede hiç ürün kalmadıysa sayfayı yenile (Boş uyarısı çıksın)
                        const remainingItems = document.querySelectorAll('.wishlist-section .col');
                        if (remainingItems.length === 0) {
                            location.reload();
                        }
                    }, 400);
                }
            });
        });
    });
</script>
@endsection