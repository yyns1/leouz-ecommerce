@extends('frontend_layout')

@section('content')

<section class="breadcrumb-area" style="position: relative; overflow: hidden;">
    <div class="ratio-container" style="position: relative; width: 100%; padding-top: 10%;">
        <img src="https://images.pexels.com/photos/996329/pexels-photo-996329.jpeg?auto=compress&cs=tinysrgb&w=1920" 
             style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; filter: brightness(0.6);">
    </div>
    <div class="container" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 2;">
        <div class="text-center text-white">
            <h2 class="fw-bold text-uppercase">Order #{{ $order->order_no ?? $order->id }}</h2>
            <p class="small mb-0 opacity-75">Placed on {{ $order->created_at->format('d M Y, H:i') }}</p>
        </div>
    </div>
</section>

<section class="order-detail py-5">
    <div class="container">
        
        <div class="mb-4">
            <a href="{{ route('user.orders.index') }}" class="text-decoration-none text-muted small fw-bold hover-link">
                <i class="bi bi-arrow-left me-1"></i> BACK TO ORDERS
            </a>
        </div>

        <div class="row">
            {{-- SOL TARAFA (ÜRÜN LİSTESİ) --}}
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-0 mb-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <h6 class="mb-0 fw-bold text-uppercase">Order Items ({{ $order->items->count() }})</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light small text-uppercase text-muted">
                                    <tr>
                                        <th class="ps-4 py-3">Product</th>
                                        <th class="text-center">Status</th>
                                        <th>Price</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-end pe-4">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                    <tr>
                                        <td class="ps-4 py-3">
                                            <div class="d-flex align-items-center">
                                                <div style="width: 60px; height: 60px; background: #f8f9fa; overflow: hidden;" class="me-3 border rounded-1">
                                                    @if($item->product && $item->product->image)
                                                        <img src="{{ asset($item->product->image) }}" class="w-100 h-100 object-fit-cover">
                                                    @else
                                                        <span class="d-flex align-items-center justify-content-center h-100 text-muted small">No Img</span>
                                                    @endif
                                                </div>
                                                <div>
                                                    <h6 class="mb-0 small fw-bold text-uppercase text-dark">
                                                        {{ $item->product ? $item->product->name : 'Deleted Product' }}
                                                    </h6>
                                                    @if($item->size || $item->color)
                                                        <small class="text-muted d-block" style="font-size: 11px;">
                                                            {{ $item->size ? $item->size : '' }} 
                                                            {{ ($item->size && $item->color) ? '/' : '' }}
                                                            {{ $item->color ? $item->color : '' }}
                                                        </small>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        
                                        {{-- DURUM SÜTUNU (İNGİLİZCE ÇEVİRİLİ & RENKLİ) --}}
                                        <td class="text-center">
                                            @php
                                                // 1. Veritabanındaki Türkçe veriyi temizle (küçük harf yap)
                                                $rawStatus = mb_strtolower(trim($order->status), 'UTF-8');

                                                // 2. İngilizce Karşılığını Bul
                                                $englishStatus = match($rawStatus) {
                                                    'bekliyor'      => 'Pending',
                                                    'hazırlanıyor'  => 'Preparing',
                                                    'hazirlaniyor'  => 'Preparing',
                                                    'kargolandı'    => 'Shipped',
                                                    'kargolandi'    => 'Shipped',
                                                    'tamamlandı'    => 'Completed',
                                                    'tamamlandi'    => 'Completed',
                                                    'iptal'         => 'Cancelled',
                                                    'iptal edildi'  => 'Cancelled',
                                                    'ıptal'         => 'Cancelled',
                                                    default         => 'Updated'
                                                };

                                                // 3. Rengi İngilizce duruma göre seç
                                                $statusColor = match($englishStatus) {
                                                    'Pending'   => 'warning text-dark',
                                                    'Preparing' => 'info text-dark',
                                                    'Shipped'   => 'primary',
                                                    'Completed' => 'success',
                                                    'Cancelled' => 'danger',
                                                    default     => 'secondary'
                                                };
                                            @endphp
                                            
                                            {{-- Badge İçinde İngilizce Yazı --}}
                                            <span class="badge bg-{{ $statusColor }} bg-opacity-10 text-{{ str_replace(' text-dark', '', $statusColor) }} border border-{{ str_replace(' text-dark', '', $statusColor) }} rounded-pill px-3">
                                                {{ $englishStatus }}
                                            </span>
                                        </td>

                                        <td class="small fw-medium">€{{ number_format($item->price, 2) }} </td>
                                        <td class="small text-center">{{ $item->quantity }}</td>
                                        <td class="text-end pe-4 fw-bold">€{{ number_format($item->price * $item->quantity, 2) }} </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SAĞ TARAF (ÖZET VE ADRES) --}}
            <div class="col-lg-4">
                
                {{-- SİPARİŞ ÖZETİ --}}
                <div class="card border-0 shadow-sm rounded-0 mb-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold text-uppercase mb-4 border-bottom pb-2">Order Summary</h6>
                        
                       {{-- Ara Toplam --}}
<div class="d-flex justify-content-between mb-2 small text-muted">
    <span>Subtotal</span>
    <span>€{{ number_format($order->total_price - ($order->shipping_cost ?? 0) + ($order->discount_amount ?? 0), 2) }} </span>
</div>

                        {{-- İndirim --}}
                        @if($order->discount_amount > 0)
                            <div class="d-flex justify-content-between mb-2 small text-success">
                                <span>
                                    Discount 
                                    @if($order->coupon_code)
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success ms-1" style="font-size: 10px;">{{ $order->coupon_code }}</span>
                                    @endif
                                </span>
                                <span>-€{{ number_format($order->discount_amount, 2) }} </span>
                            </div>
                        @endif

                        
                       {{-- Kargo --}}
<div class="d-flex justify-content-between mb-3 small text-muted">
    <span>Shipping</span>
    <span>
        @if(($order->shipping_cost ?? 0) > 0)
            <span class="fw-bold">€{{ number_format($order->shipping_cost, 2) }}</span>
        @else
            <span class="text-success fw-bold">Free</span>
        @endif
    </span>
</div>

                        {{-- Toplam --}}
                        <div class="d-flex justify-content-between border-top pt-3 align-items-center">
                            <span class="fw-bold text-dark">Total</span>
                            <span class="fw-bold fs-4 text-dark">€{{ number_format($order->total_price, 2) }} </span>
                        </div>
                    </div>
                </div>

                {{-- TESLİMAT BİLGİLERİ --}}
                <div class="card border-0 shadow-sm rounded-0">
                    <div class="card-body p-4">
                        <h6 class="fw-bold text-uppercase mb-4 border-bottom pb-2">Shipping Details</h6>
                        
                        {{-- İsim --}}
                        <div class="d-flex mb-3">
                            <div class="me-3 text-center" style="width: 20px;">
                                <i class="bi bi-person text-muted fs-5"></i>
                            </div>
                            <div>
                                <span class="d-block small text-muted text-uppercase" style="font-size: 10px; letter-spacing: 1px;">Receiver</span>
                                <span class="fw-bold text-dark small">{{ $order->name }}</span>
                            </div>
                        </div>

                        {{-- Telefon --}}
                        <div class="d-flex mb-3">
                            <div class="me-3 text-center" style="width: 20px;">
                                <i class="bi bi-telephone text-muted fs-5"></i>
                            </div>
                            <div>
                                <span class="d-block small text-muted text-uppercase" style="font-size: 10px; letter-spacing: 1px;">Phone</span>
                                <span class="fw-medium text-dark small">{{ $order->phone ?? '-' }}</span>
                            </div>
                        </div>

                        {{-- Adres --}}
                       {{-- Adres --}}
<div class="d-flex mb-3">
    <div class="me-3 text-center" style="width: 20px;">
        <i class="bi bi-geo-alt text-muted fs-5"></i>
    </div>
    <div>
        <span class="d-block small text-muted text-uppercase" style="font-size: 10px; letter-spacing: 1px;">Address</span>
        <span class="fw-medium text-dark small d-block mb-1">
            {{ $order->address }}
        </span>
        <div class="d-flex gap-2 flex-wrap">
            @if($order->city)
                <span class="badge bg-light text-dark border rounded-1">
                    <i class="bi bi-building me-1"></i>{{ $order->city }}
                </span>
            @endif
            @if($order->country)
                <span class="badge bg-primary text-white border rounded-1">
                    <i class="bi bi-globe me-1"></i>{{ $order->country->name }}
                </span>
            @endif
        </div>
    </div>
</div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection