@extends('frontend_layout')

@section('content')

<style>
    :root {
        --theme-black: #1c1c1c;
        --theme-gray: #f5f5f5;
        --border-color: #e5e5e5;
    }

    /* Genel Düzen */
    .cart-page { padding: 60px 0; font-family: 'Jost', sans-serif; }
    
    /* 1. Kargo Barı */
    .shipping-bar { background: #f9f9f9; padding: 15px; margin-bottom: 40px; border: 1px dashed #ddd; text-align: center; }
    .shipping-text { font-size: 14px; margin-bottom: 8px; font-weight: 500; color: var(--theme-black); }
    .progress { height: 8px; background-color: #e9ecef; border-radius: 4px; overflow: hidden; }
    .progress-bar { background-color: var(--theme-black); transition: width 0.6s ease; }

    /* 2. Tablo Tasarımı */
    .cart-table thead th { border-bottom: 1px solid var(--theme-black); text-transform: uppercase; font-size: 12px; letter-spacing: 1px; padding-bottom: 15px; font-weight: 700; color: var(--theme-black); }
    .cart-table tbody tr { border-bottom: 1px solid var(--border-color); }
    .cart-table td { padding: 25px 0; vertical-align: middle; }
    
    /* Ürün Bilgisi */
    .item-media { display: flex; align-items: center; }
    .cart-image img { width: 100px; height: 120px; object-fit: cover; border: 1px solid var(--border-color); margin-right: 20px; }
    .item-title { font-size: 16px; font-weight: 600; color: var(--theme-black); text-decoration: none; display: block; margin-bottom: 5px; }
    .item-variant { font-size: 13px; color: #666; margin-bottom: 2px; display: block; }
    .item-price { font-weight: 600; color: var(--theme-black); }

    /* Miktar Kutusu */
    .qty-box { display: inline-flex; border: 1px solid var(--border-color); width: 100px; height: 40px; align-items: center; justify-content: space-between; }
    .qty-btn { width: 30px; height: 100%; border: none; background: transparent; color: #333; display: flex; align-items: center; justify-content: center; text-decoration: none; font-size: 14px; transition: 0.3s; }
    .qty-btn:hover { background: #f0f0f0; color: black; }
    .qty-input { width: 40px; border: none; text-align: center; font-weight: 600; font-size: 14px; color: var(--theme-black); background: transparent; }
    .qty-input:focus { outline: none; }

    /* Silme Butonu */
    .remove-btn { color: #999; font-size: 18px; transition: 0.3s; margin-left: 15px; border: none; background: transparent; }
    .remove-btn:hover { color: #ff0000; }

    /* Sağ Taraf & Özet */
    .cart-summary { background: #fff; padding: 30px; border: 1px solid var(--border-color); }
    .summary-title { font-size: 18px; font-weight: 700; text-transform: uppercase; margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px; }
    .summary-row { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 15px; color: #555; }
    .summary-total { display: flex; justify-content: space-between; margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--theme-black); font-size: 20px; font-weight: 700; color: var(--theme-black); }
    
    /* Butonlar */
    .btn-black { background: var(--theme-black); color: #fff; width: 100%; padding: 15px; text-transform: uppercase; font-weight: 600; letter-spacing: 1px; border: none; transition: 0.3s; display: block; text-align: center; text-decoration: none; }
    .btn-black:hover { background: #333; color: #fff; }
    .btn-outline { background: transparent; border: 1px solid var(--theme-black); color: var(--theme-black); padding: 10px 20px; text-transform: uppercase; font-size: 12px; font-weight: 600; transition: 0.3s; }
    .btn-outline:hover { background: var(--theme-black); color: #fff; }

    /* Not Alanı */
    .cart-note textarea { width: 100%; border: 1px solid var(--border-color); padding: 10px; font-size: 14px; resize: none; margin-top: 10px; }
    .cart-note label { font-weight: 600; font-size: 14px; text-transform: uppercase; }

    /* Mobil Uyumluluk */
    @media (max-width: 768px) {
        .cart-image img { width: 70px; height: 90px; }
        .item-title { font-size: 14px; }
        .qty-box { width: 80px; height: 35px; }
    }
</style>

<div class="cart-page">
    <div class="container">
        
        @if(session('cart') && count(session('cart')) > 0)
            
            @php 
                $total = 0; 
                foreach(session('cart') as $details) {
                    $total += $details['price'] * $details['quantity'];
                }
                
                // --- ÜCRETSİZ KARGO HESAPLAMA ---
                // --- KARGO ÜCRETİ HESAPLAMA ---
$freeShippingThreshold = 100; 
$shippingCost = 6; // 100€ altında kargo ücreti
$remaining = $freeShippingThreshold - $total;
$percent = ($total / $freeShippingThreshold) * 100;
if($percent > 100) $percent = 100;

// Kargo ücreti hesaplama
$shippingFee = ($total < $freeShippingThreshold) ? $shippingCost : 0;
$finalTotal = $total + $shippingFee;
            @endphp

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="shipping-bar">
                        @if($remaining > 0)
                            <p class="shipping-text">{{ __('spend_more') }} <strong>€{{ number_format($remaining, 2) }} </strong> {{ __('more_for_free_shipping') }} {{ __('free_shipping') }}</p>
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" style="width: {{ $percent }}%;" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        @else
                            <p class="shipping-text text-success"><i class="bi bi-check-circle-fill"></i> {{ __('congratulations_free_shipping') }}</p>
                            <div class="progress">
                                <div class="progress-bar bg-success" role="progressbar" style="width: 100%;" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8 mb-5">
                    <div class="table-responsive">
                        <table class="table cart-table">
                            <thead>
                                <tr>
                                    <th width="50%">{{ __('product') }}</th>
                                    <th width="20%" class="text-center">{{ __('quantity') }}</th>
                                    <th width="20%" class="text-end">{{ __('total') }}</th>
                                    <th width="10%"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(session('cart') as $id => $details)
                                <tr>
                                    <td>
                                        <div class="item-media">
                                            <div class="cart-image">
                                                <a href="#">
                                                    <img src="{{ $details['image'] ? asset($details['image']) : 'https://dummyimage.com/100x100/dee2e6/6c757d.jpg' }}" alt="{{ $details['name'] }}">
                                                </a>
                                            </div>
                                            <div class="item-info">
                                                <a href="#" class="item-title">{{ $details['name'] }}</a>
                                                <div class="item-price mb-1">€{{ $details['price'] }} </div>
                                                
                                                @if(isset($details['size'])) 
                                                    <span class="item-variant">Size: {{ $details['size'] }}</span> 
                                                @endif
                                                @if(isset($details['color'])) 
                                                    <span class="item-variant">Color: {{ $details['color'] }}</span> 
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="qty-box mx-auto">
                                            <a href="{{ route('cart.decrease', $id) }}" class="qty-btn"><i class="bi bi-dash"></i></a>
                                            <input type="text" class="qty-input" value="{{ $details['quantity'] }}" readonly>
                                            <a href="{{ route('cart.increase', $id) }}" class="qty-btn"><i class="bi bi-plus"></i></a>
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <span class="fs-5 fw-bold">€{{ $details['price'] * $details['quantity'] }} </span>
                                    </td>
                                    <td class="text-end">
                                        <form action="{{ route('remove.from.cart') }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="id" value="{{ $id }}">
                                            <button type="submit" class="remove-btn" title="Remove">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-6 cart-note">
                            <label for="cartNote">{{ __('order_note') }}</label>
                            <textarea id="cartNote" rows="3" placeholder="{{ __('order_note_placeholder') }}"></textarea>
                        </div>
                        <div class="col-md-6 d-flex align-items-end justify-content-end">
                            <a href="{{ route('home') }}" class="btn-outline">
                                <i class="bi bi-arrow-left me-2"></i> {{ __('return_to_store') }}
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="cart-summary sticky-top" style="top: 20px;">
                        <h5 class="summary-title">{{ __('order_summary') }}</h5>

                        <div class="mb-4 pb-4 border-bottom">
                            @if(!session('coupon'))
                                <form action="{{ route('cart.coupon.apply') }}" method="POST">
                                    @csrf
                                    <div class="input-group">
                                        <input type="text" name="code" class="form-control rounded-0" placeholder="{{ __('discount_code') }}" required style="border-color: #e5e5e5;">
                                        <button class="btn btn-dark rounded-0" type="submit">{{ __('apply') }}</button>
                                    </div>
                                </form>
                            @else
                                <div class="alert alert-success d-flex justify-content-between align-items-center p-2 m-0" style="font-size: 14px;">
                                    <span><i class="bi bi-tag-fill me-1"></i> <strong>{{ session('coupon')['code'] }}</strong> applied!</span>
                                    <a href="{{ route('cart.coupon.remove') }}" class="text-success"><i class="bi bi-x-circle-fill"></i></a>
                                </div>
                            @endif
                        </div>
<div class="summary-row">
    <span>{{ __('subtotal') }}</span>
    <span>€{{ number_format($total, 2) }} </span>
</div>

@if(session('coupon'))
<div class="summary-row text-success">
    <span>{{ __('discount') }}</span>
    <span>-€{{ number_format(session('coupon')['discount'], 2) }} </span>
</div>
@endif

<div class="summary-row">
    <span>{{ __('shipping') }}</span>
    <span>
        @if($total < $freeShippingThreshold)
            €{{ number_format($shippingCost, 2) }}
        @else
            <span class="text-success">{{ __('shipping_free') }}</span>
        @endif
    </span>
</div>
                        
                      <div class="summary-total">
    <span>{{ __('total') }}</span>
    <span>
        @php
            $discountAmount = session('coupon') ? session('coupon')['discount'] : 0;
            $subtotalAfterDiscount = $total - $discountAmount;
            $finalTotal = $subtotalAfterDiscount + $shippingFee;
        @endphp
        € {{ number_format($finalTotal, 2) }} 
    </span>
</div>
                        <small class="text-muted d-block mb-4 mt-2" style="font-size: 12px;">{{ __('tax_included') }}</small>

                        <a href="{{ route('checkout.show') }}" class="btn-black">
                            {{ __('checkout') }}
                        </a>
                        
                        <div class="mt-4 text-center">
                            <p class="mb-2 small text-muted text-uppercase fw-bold">{{ __('secure_payment') }}</p>
                            <div class="d-flex justify-content-center gap-2 text-secondary fs-4">
                                <i class="bi bi-credit-card-2-front"></i>
                                <i class="bi bi-paypal"></i>
                                <i class="bi bi-shield-lock"></i>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        @else
            <div class="text-center py-5">
                <div class="mb-4">
                    <i class="bi bi-bag-x" style="font-size: 60px; color: #ddd;"></i>
                </div>
                <h3 class="fw-bold mb-3">{{ __('cart_empty') }}</h3>
                <p class="text-muted mb-4">{{ __('cart_empty_message') }}</p>
                <a href="{{ url('/') }}" class="btn-black d-inline-block" style="width: auto; padding: 15px 40px;">
                    {{ __('start_shopping') }}
                </a>
            </div>
        @endif

    </div>
</div>

@endsection