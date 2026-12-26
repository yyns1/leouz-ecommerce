<!DOCTYPE html>
<html>
<head>
    <title>Order Status Update</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #f8f9fa; margin: 0; padding: 0; color: #333; }
        .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 40px; border: 1px solid #e5e5e5; }
        .logo { text-align: center; margin-bottom: 30px; }
        .logo img { height: 50px; width: auto; }
        .status-box { background-color: #f4f4f4; padding: 20px; text-align: center; margin: 30px 0; border-left: 5px solid #000; }
        .btn { background-color: #000; color: #fff !important; padding: 12px 30px; text-decoration: none; font-weight: bold; font-size: 14px; display: inline-block; text-transform: uppercase; }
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

        <h2 style="text-align: center; font-weight: bold; text-transform: uppercase;">Status Update</h2>
        
        <p style="text-align: center; font-size: 16px;">
            Hello {{ $order->user ? $order->user->name : 'Customer' }}, <br>
           The status of your order <strong>#{{ $order->order_no }}</strong> has been updated.
        </p>

        <div class="status-box">
    <span style="display: block; font-size: 12px; text-transform: uppercase; color: #777;">Current Status</span>
    
    {{-- Burası Controller'dan güncellenip gelen veriyi basar --}}
   <strong style="font-size: 24px; text-transform: uppercase; letter-spacing: 1px;">
        {{ $statusLabel }}
    </strong>
</div>

        <div style="text-align: center;">
            <a href="{{ route('user.orders.show', $order->id) }}" class="btn">TRACK YOUR ORDER</a>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} LE OUZ. All rights reserved.</p>
        </div>
    </div>
</body>
</html>