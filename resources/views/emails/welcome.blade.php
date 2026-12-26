<!DOCTYPE html>
<html>
<head>
    <title>Welcome to LE OUZ</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #f8f9fa; margin: 0; padding: 0; color: #333; }
        .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 40px; border: 1px solid #e5e5e5; }
        .logo { text-align: center; margin-bottom: 30px; }
        .logo img { height: 50px; width: auto; }
        .content { font-size: 16px; line-height: 1.6; color: #555; }
        .btn-container { text-align: center; margin: 30px 0; }
        .btn { background-color: #000000; color: #ffffff !important; padding: 12px 30px; text-decoration: none; font-weight: bold; font-size: 14px; display: inline-block; border-radius: 0; text-transform: uppercase; letter-spacing: 1px; }
        .footer { margin-top: 30px; font-size: 12px; text-align: center; color: #999; border-top: 1px solid #eee; padding-top: 20px; }
        .footer a { color: #999; text-decoration: underline; }
    </style>
</head>
<body>

    <div class="container">
        
        {{-- LOGO ALANI --}}
        <div class="logo">
            <a href="{{ route('home') }}">
                @if(isset($settings) && $settings->header_logo)
                    <img src="{{ asset($settings->header_logo) }}" alt="LE OUZ">
                @else
                    {{-- Logo yoksa varsayılan --}}
                    <img src="{{ asset('img/core-img/logo.png') }}" alt="LE OUZ">
                @endif
            </a>
        </div>

        {{-- İÇERİK ALANI --}}
        <div class="content">
            <h2 style="color: #000; font-weight: bold; margin-bottom: 20px;">Welcome, {{ $user->name }}!</h2>
            
            <p>Thank you for joining <strong>LE OUZ</strong>. We are thrilled to have you as part of our exclusive community.</p>
            
            <p>Discover the latest trends, timeless pieces, and elevate your style with our curated collections.</p>
            
            <div class="btn-container">
                <a href="{{ route('shop') }}" class="btn">START SHOPPING</a>
            </div>

            <p>If you have any questions, feel free to reply to this email or contact our support team.</p>
            
            <p style="margin-top: 20px;">
                Best Regards,<br>
                <strong>LE OUZ Team</strong>
            </p>
        </div>

        {{-- FOOTER ALANI --}}
        <div class="footer">
            <p>&copy; {{ date('Y') }} LE OUZ. All rights reserved.</p>
            <p>
                <a href="{{ route('home') }}">Visit Website</a>
            </p>
        </div>

    </div>

</body>
</html>