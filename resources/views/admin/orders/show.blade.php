@extends('layout')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Sipariş Detayı: #{{ $order->order_no }}</h2>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Listeye Dön</a>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header bg-dark text-white">Müşteri Bilgileri</div>
            <div class="card-body">
                <p><strong>Ad Soyad:</strong> {{ $order->name }}</p>
<p><strong>Telefon:</strong> {{ $order->phone }}</p>
<p><strong>Email:</strong> {{ $order->email ?? '-' }}</p>
<p><strong>Ülke:</strong> {{ $order->country ? $order->country->name : '-' }}</p>
<p><strong>Şehir:</strong> {{ $order->city }}</p>
<p><strong>Adres:</strong> {{ $order->address }}</p>
<p><strong>Ödeme Yöntemi:</strong> {{ strtoupper($order->payment_method) }}</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-primary text-white">Sipariş Durumu</div>
            <div class="card-body">
                <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label>Durumu Değiştir:</label>
                        <select name="status" class="form-select">
                            <option value="bekliyor" {{ $order->status == 'bekliyor' ? 'selected' : '' }}>Bekliyor</option>
                            
                            <option value="hazirlaniyor" {{ $order->status == 'hazirlaniyor' ? 'selected' : '' }}>Hazırlanıyor</option>
                            
                            {{-- HATA BURADAYDI: value="kargolandi" yerine value="kargoda" yaptık --}}
                            <option value="kargoda" {{ $order->status == 'kargoda' ? 'selected' : '' }}>Kargolandı</option>
                            
                            {{-- HATA BURADAYDI: value="tamamlandi" yerine value="teslim_edildi" yaptık --}}
                            <option value="teslim_edildi" {{ $order->status == 'teslim_edildi' ? 'selected' : '' }}>Tamamlandı / Teslim Edildi</option>
                            
                            <option value="iptal" {{ $order->status == 'iptal' ? 'selected' : '' }}>İptal Edildi</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success w-100">Güncelle</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Sipariş İçeriği ({{ $order->items->count() }} Ürün)</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Ürün Görseli</th>
                                <th>Ürün Adı & Özellikler</th>
                                <th class="text-center">Adet</th>
                                <th class="text-end">Birim Fiyat</th>
                                <th class="text-end">Ara Toplam</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td style="width: 80px;">
                                    @if(optional($item->product)->image)
                                        <img src="{{ asset($item->product->image) }}" class="rounded border" width="60" height="60" style="object-fit: cover;">
                                    @else
                                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">Yok</div>
                                    @endif
                                </td>

                               <td>
    <span class="fw-bold d-block">{{ optional($item->product)->name ?? 'Silinmiş Ürün' }}</span>
    
    <div class="mt-1">
        @if($item->size)
            <span class="badge bg-info text-dark border">Beden: {{ $item->size }}</span>
        @endif
        @if($item->color)
            <span class="badge bg-warning text-dark border">Renk: {{ $item->color }}</span>
        @endif
    </div>
    
    <small class="text-muted">Ürün ID: #{{ $item->product_id }}</small>
</td>

                                <td class="text-center">
                                    <span class="badge bg-secondary rounded-pill fs-6">{{ $item->quantity }}</span>
                                </td>

                                <td class="text-end">€{{ number_format($item->price, 2) }} </td>

                                <td class="text-end fw-bold">€{{ number_format($item->price * $item->quantity, 2) }} </td>
                            </tr>
                            @endforeach
                        </tbody>
                        
                        <tfoot class="bg-light">
    <tr>
        <td colspan="4" class="text-end text-muted">Ara Toplam:</td>
        <td class="text-end">
           €{{ number_format($order->total_price + $order->discount_amount - ($order->shipping_cost ?? 0), 2) }} 
        </td>
    </tr>

    @if($order->discount_amount > 0)
    <tr>
        <td colspan="4" class="text-end text-danger">
            İndirim ({{ $order->coupon_code }}):
        </td>
        <td class="text-end text-danger">
           € -{{ number_format($order->discount_amount, 2) }} 
        </td>
    </tr>
    @endif

    <tr>
        <td colspan="4" class="text-end">
            Kargo Ücreti:
        </td>
        <td class="text-end">
            @if(($order->shipping_cost ?? 0) > 0)
                €{{ number_format($order->shipping_cost, 2) }}
            @else
                <span class="text-success">Ücretsiz</span>
            @endif
        </td>
    </tr>

    <tr>
        <td colspan="4" class="text-end fw-bold fs-5">GENEL TOPLAM:</td>
        <td class="text-end fw-bold fs-5 text-success">
           € {{ number_format($order->total_price, 2) }} 
        </td>
    </tr>
</tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection