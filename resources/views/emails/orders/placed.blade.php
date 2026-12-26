<!DOCTYPE html>
<html>
<head>
    <title>Order Confirmation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #f8f9fa; margin: 0; padding: 0; color: #333; }
        .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 40px; border: 1px solid #e5e5e5; }
        .logo { text-align: center; margin-bottom: 30px; }
        .logo img { height: 50px; width: auto; }
        .header { text-align: center; margin-bottom: 30px; }
        .order-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 14px; }
        .order-table th { text-align: left; border-bottom: 2px solid #000; padding: 10px 0; text-transform: uppercase; font-size: 12px; }
        .order-table td { border-bottom: 1px solid #eee; padding: 15px 0; vertical-align: middle; }
        .total-area { text-align: right; margin-top: 20px; font-size: 18px; font-weight: bold; }
        .btn { background-color: #000; color: #fff !important; padding: 12px 30px; text-decoration: none; font-weight: bold; font-size: 14px; display: inline-block; text-transform: uppercase; margin-top: 20px; }
        .footer { margin-top: 40px; font-size: 12px; text-align: center; color: #999; border-top: 1px solid #eee; padding-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        
        <div class="logo">
            <a href="{{ route('home') }}">
                @if(isset($settings) && $settings->header_logo)
                    <img src="{{ asset($settings->header_logo) }}" alt="LE OUZ">
                @else
                    <img src="{{ asset('img/core-img/logo.png') }}" alt="LE OUZ">
                @endif
            </a>
        </div>

        <div class="header">
            <h2 style="font-weight: bold; text-transform: uppercase;">Thank You For Your Order!</h2>
            <p>Your order <strong>#{{ $order->order_no }}</strong> has been received and is being processed.</p>
        </div>

        <table class="order-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th style="text-align: center;">Qty</th>
                    <th style="text-align: right;">Price</th>
                </tr>
            </thead>
            <tbody>
    @foreach($order->items as $item)
    <tr>
        <td style="padding: 15px 0; border-bottom: 1px solid #eee;">
            {{-- DÜZELTME: Ürün ismini ilişkiden çekiyoruz --}}
            <strong>{{ $item->product ? $item->product->name : 'Ürün Silinmiş' }}</strong>
            <br>
            <span style="font-size: 12px; color: #777;">
                {{-- Beden ve Renk Kontrolü --}}
                @if($item->size) Size: {{ $item->size }} @endif
                @if($item->color) / Color: {{ $item->color }} @endif
            </span>
        </td>
        <td style="text-align: center; padding: 15px 0; border-bottom: 1px solid #eee;">
            {{ $item->quantity }}
        </td>
        <td style="text-align: right; padding: 15px 0; border-bottom: 1px solid #eee;">
           € {{ number_format($item->price, 2) }} 
        </td>
    </tr>
    @endforeach
</tbody>
        </table>

        <div class="total-area">
            TOTAL: € {{ number_format($order->total_price, 2) }} 
        </div>

        <div style="text-align: center;">
            <a href="{{ route('user.orders.show', $order->id) }}" class="btn">VIEW ORDER</a>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} LE OUZ. All rights reserved.</p>
        </div>
    </div>
</body>
</html>