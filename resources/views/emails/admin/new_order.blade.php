<!DOCTYPE html>
<html>
<head>
    <title>Yeni Sipariş Bildirimi</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 20px; border: 1px solid #ddd; }
        .header { background-color: #000; color: #fff; padding: 15px; text-align: center; font-weight: bold; text-transform: uppercase; }
        .section-title { border-bottom: 2px solid #eee; padding-bottom: 5px; margin-top: 20px; margin-bottom: 10px; font-weight: bold; color: #333; text-transform: uppercase; font-size: 14px; }
        .info-table { width: 100%; border-collapse: collapse; font-size: 14px; }
        .info-table td { padding: 8px 0; vertical-align: top; }
        .label { font-weight: bold; color: #555; width: 120px; }
        .product-table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 13px; }
        .product-table th { background-color: #f8f9fa; text-align: left; padding: 8px; border-bottom: 1px solid #ddd; }
        .product-table td { padding: 8px; border-bottom: 1px solid #eee; }
        .total-row { font-size: 16px; font-weight: bold; text-align: right; padding-top: 15px; }
        .btn { display: inline-block; background-color: #000; color: #fff; padding: 10px 20px; text-decoration: none; font-weight: bold; margin-top: 20px; text-align: center; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        YENİ SİPARİŞ GELDİ! 🚀
    </div>

    {{-- MÜŞTERİ BİLGİLERİ --}}
    <div class="section-title">Müşteri Bilgileri</div>
    <table class="info-table">
        <tr>
            <td class="label">Sipariş No:</td>
            <td><strong>#{{ $order->order_no }}</strong></td>
        </tr>
        <tr>
            <td class="label">Müşteri Adı:</td>
            <td>{{ $order->name }}</td>
        </tr>
        <tr>
            <td class="label">Email:</td>
            <td><a href="mailto:{{ $order->email }}">{{ $order->email }}</a></td>
        </tr>
        <tr>
            <td class="label">Telefon:</td>
            <td>{{ $order->phone }}</td>
        </tr>
        <tr>
            <td class="label">Tarih:</td>
            <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
        </tr>
    </table>

    {{-- ADRES BİLGİLERİ --}}
    <div class="section-title">Teslimat Adresi</div>
    <p style="font-size: 14px; color: #333; line-height: 1.5;">
        {{ $order->address }}<br>
        <strong>{{ $order->city }}</strong>
    </p>

    {{-- SİPARİŞ DETAYLARI --}}
    <div class="section-title">Sipariş İçeriği</div>
    <table class="product-table">
        <thead>
            <tr>
                <th>Ürün</th>
                <th style="text-align: center;">Adet</th>
                <th style="text-align: right;">Fiyat</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>
                    <strong>{{ $item->product_name ?? $item->product->name }}</strong><br>
                    <span style="font-size: 11px; color: #777;">
                        {{ $item->size ? 'Size: '.$item->size : '' }} {{ $item->color ? '/ '.$item->color : '' }}
                    </span>
                </td>
                <td style="text-align: center;">{{ $item->quantity }}</td>
                <td style="text-align: right;">€{{ number_format($item->price, 2) }} </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- TOPLAM TUTAR --}}
    <div class="total-row">
        TOPLAM KAZANÇ: €{{ number_format($order->total_price, 2) }} 
    </div>
    
    @if($order->payment_method == 'havale')
        <p style="background: #fff3cd; padding: 10px; font-size: 13px; border: 1px solid #ffeeba; color: #856404;">
            <strong>⚠️ Ödeme Yöntemi: Havale/EFT</strong><br>
            Lütfen banka hesabını kontrol edip ödemeyi onaylayın.
        </p>
    @endif

    {{-- ADMİN PANELİNE GİT BUTONU --}}
    <div style="text-align: center;">
        {{-- Eğer admin panelinde sipariş detay rotan varsa buraya yaz --}}
        {{-- Örn: route('admin.orders.show', $order->id) --}}
        <a href="{{ url('/admin/orders/'.$order->id) }}" class="btn">ADMİN PANELİNE GİT</a>
    </div>

</div>

</body>
</html>