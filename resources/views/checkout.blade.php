@extends('frontend_layout')

@section('content')

<style>
    /* Genel Ayarlar */
    body { background-color: #fff; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; }
    .checkout-wrapper { min-height: 100vh; display: flex; flex-wrap: wrap; }
    
    /* SOL TARAFA (FORM) */
    .checkout-main { flex: 1; padding: 50px 5%; background: #fff; order: 1; }
    .checkout-main-content { max-width: 600px; margin-left: auto; margin-right: 20px; }
    
    /* SAĞ TARAF (ÖZET) */
    .checkout-sidebar { width: 45%; padding: 50px 5%; background: #fafafa; border-left: 1px solid #e6e6e6; order: 2; }
    .checkout-sidebar-content { max-width: 450px; margin-left: 20px; margin-right: auto; }

    /* Form Elemanları */
    .form-control, .form-select { height: 50px; border-radius: 5px; border-color: #d9d9d9; font-size: 14px; padding: 12px; transition: all 0.3s; }
    .form-control:focus { border-color: #333; box-shadow: 0 0 0 1px #333; }
    .form-label { font-size: 13px; font-weight: 500; color: #555; margin-bottom: 5px; }
    
    /* Başlıklar ve Breadcrumb */
    .checkout-logo { font-size: 24px; font-weight: 700; color: #000; text-decoration: none; display: block; margin-bottom: 20px; }
    .breadcrumb { font-size: 12px; color: #737373; margin-bottom: 30px; }
    .breadcrumb span { margin: 0 5px; }
    .breadcrumb .active { font-weight: 600; color: #333; }
    .section-title { font-size: 17px; font-weight: 600; color: #333; margin-bottom: 15px; margin-top: 30px; }

    /* Ürün Listesi (Sağ Taraf) */
    .product-row { display: flex; align-items: center; margin-bottom: 20px; }
    .product-image { position: relative; width: 64px; height: 64px; border: 1px solid #e6e6e6; border-radius: 8px; background: #fff; }
    .product-image img { width: 100%; height: 100%; object-fit: cover; border-radius: 8px; }
    .product-badge { position: absolute; top: -10px; right: -10px; background: #737373; color: #fff; width: 20px; height: 20px; border-radius: 50%; font-size: 11px; display: flex; align-items: center; justify-content: center; font-weight: 600; }
    .product-info { flex: 1; padding-left: 15px; }
    .product-name { font-size: 14px; font-weight: 500; color: #333; display: block; }
    .product-variant { font-size: 12px; color: #737373; }
    .product-price { font-size: 14px; font-weight: 500; color: #333; }

    /* Özet Rakamlar */
    .summary-row { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 14px; color: #535353; }
    .total-row { display: flex; justify-content: space-between; margin-top: 20px; padding-top: 20px; border-top: 1px solid #e6e6e6; align-items: center; }
    .total-label { font-size: 16px; color: #333; }
    .total-amount { font-size: 24px; font-weight: 700; color: #333; }
    .total-amount small { font-size: 12px; font-weight: 400; color: #737373; margin-right: 5px; }

    /* Ödeme Yöntemi Kutusu */
    .payment-box { border: 1px solid #d9d9d9; border-radius: 5px; overflow: hidden; margin-bottom: 30px; }
    .payment-option { display: flex; align-items: center; padding: 15px; background: #fff; border-bottom: 1px solid #d9d9d9; cursor: pointer; }
    .payment-option:last-child { border-bottom: none; }
    .payment-option input { margin-right: 15px; width: 18px; height: 18px; accent-color: #000; }
    .payment-label { font-size: 14px; font-weight: 500; color: #333; flex: 1; }
    .payment-icons i { font-size: 20px; color: #737373; margin-left: 5px; }
    
    /* Buton */
    .btn-pay { background: #000; color: #fff; width: 100%; padding: 18px; border-radius: 5px; font-size: 16px; font-weight: 600; border: none; cursor: pointer; transition: opacity 0.3s; }
    .btn-pay:hover { opacity: 0.9; color: #fff; }
    .return-link { color: #000; text-decoration: none; font-size: 14px; display: flex; align-items: center; }
    .return-link:hover { text-decoration: underline; }

    /* MOBİL AYARLARI */
    @media (max-width: 991px) {
        .checkout-main { order: 2; width: 100%; padding: 30px 20px; }
        .checkout-sidebar { order: 1; width: 100%; padding: 20px; border-left: none; border-bottom: 1px solid #e6e6e6; background: #fafafa; }
        .checkout-main-content, .checkout-sidebar-content { max-width: 100%; margin: 0; }
        .logo-mobile { display: block; text-align: center; margin-bottom: 20px; }
        .breadcrumb { justify-content: center; display: flex; }
    }
</style>

<div class="checkout-wrapper">
    
    <div class="checkout-main">
        <div class="checkout-main-content">
            
            <div class="d-flex align-items-center mb-4 text-muted small breadcrumb">
                <a href="{{ url('/cart') }}" class="text-decoration-none text-muted">{{ __('cart') }}</a> 
                <span><i class="bi bi-chevron-right" style="font-size: 10px;"></i></span>
                <span class="active">{{ __('contact_information') }}</span>
                <span><i class="bi bi-chevron-right" style="font-size: 10px;"></i></span>
                <span>{{ __('payment_method') }}</span>
            </div>

            {{-- HATA GÖSTERİM ALANI (YENİ EKLENDİ) --}}
            @if ($errors->any())
                <div class="alert alert-danger rounded-0 mb-4">
                    <ul class="mb-0 small ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf
                
                <h4 class="section-title">{{ __('contact_information') }}</h4>
                <div class="mb-4">
                    {{-- EMAIL ALANI (GÜNCELLENDİ: Misafir girebilsin diye) --}}
                    <label class="form-label">{{ __('email_address') }}</label>
                    <input type="email" name="email" class="form-control" 
                           value="{{ Auth::check() ? Auth::user()->email : old('email') }}" 
                           placeholder="contact@example.com"
                           {{ Auth::check() ? 'readonly' : 'required' }}
                           style="{{ Auth::check() ? 'background: #fafafa;' : '' }}">
                </div>

                <h4 class="section-title">{{ __('shipping_address') }}</h4>
                
                <div class="mb-3">
                    <label class="form-label">{{ __('full_name') }}</label>
                    <input type="text" name="name" class="form-control" placeholder="John Doe" value="{{ optional(Auth::user())->name ?? old('name') }}" required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">{{ __('phone') }}</label>
                        <div class="input-group">
                            <span class="input-group-text" id="phoneCodeDisplay" style="background: #000; color: #fff; border-right: none; font-weight: 500; min-width: 70px; justify-content: center;">
                                <span id="phoneCodeText">--</span>
                            </span>
                            <input type="tel" 
                                   name="phone" 
                                   id="phoneInput"
                                   class="form-control" 
                                   placeholder="Phone number" 
                                   value="{{ old('phone') }}" 
                                   maxlength="15"
                                   pattern="[0-9]*"
                                   inputmode="numeric"
                                   style="border-left: none;"
                                   required>
                        </div>
                        <input type="hidden" name="phone_code" id="phoneCodeHidden" value="">
                        <div id="phoneError" class="text-danger small mt-1" style="display: none;">
                            <i class="bi bi-exclamation-circle"></i> {{ __('invalid_phone') }}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('country') }}</label>
                        <select name="country_id" id="countrySelect" class="form-select" required>
                            <option value="">-- {{ __('select_country') }} --</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}" 
                                        data-phone-code="{{ $country->phone_code ?? '' }}"
                                        {{ old('country_id') == $country->id ? 'selected' : '' }}>
                                    {{ $country->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">{{ __('city') }}</label>
                        <input type="text" 
                               name="city" 
                               id="cityInput"
                               class="form-control" 
                               placeholder="{{ __('city_placeholder') }}" 
                               value="{{ old('city') }}" 
                               maxlength="255"
                               required>
                    </div>
                </div>

<div class="mb-4">
    <label class="form-label">{{ __('address') }}</label>
   <textarea name="address" 
          class="form-control" 
          style="height: 150px;"
          rows="4" 
          placeholder="{{ __('address_placeholder') }}" 
          maxlength="500"
          required>{{ old('address') }}</textarea>
<small class="text-muted"></small>
</div>

               <h4 class="section-title">{{ __('payment_options') }}</h4>
                
                <div class="alert alert-light border p-4 mb-4" role="alert">
                    <p class="mb-3 text-muted small">
                        {{ __('payment_info') }}
                    </p>

                    <div class="bg-white p-3 border rounded text-center">
                        <p class="mb-0 text-dark small">
                            <i class="bi bi-whatsapp me-2" style="color: #25D366; font-size: 1.2em;"></i>
                            <span class="fw-bold">WhatsApp:</span> 
                            <span class="font-monospace">—</span>
                        </p>
                    </div>
                </div>

                {{-- ÖNEMLİ: Backend hata vermesin diye seçimi gizli olarak gönderiyoruz --}}
                <input type="hidden" name="payment_method" value="havale">

                <div class="d-flex justify-content-between align-items-center mt-5">
                    <a href="{{ url('/cart') }}" class="return-link"><i class="bi bi-chevron-left me-2"></i> {{ __('return_to_cart') }}</a>
                    <button type="submit" class="btn-pay" style="width: auto; padding: 18px 40px;">{{ __('pay_now') }}</button>
                </div>

            </form>
        </div>
    </div>

    <div class="checkout-sidebar">
        <div class="checkout-sidebar-content">
            
@if(session('cart'))
    @php 
        $total = 0;
        $freeShippingThreshold = 100;
        $shippingCost = 6;
    @endphp
    @foreach(session('cart') as $details)
        @php $total += $details['price'] * $details['quantity']; @endphp
        <div class="product-row">
            <div class="product-image">
                <img src="{{ $details['image'] ? asset($details['image']) : 'https://dummyimage.com/64x64/ddd/000' }}">
                <span class="product-badge">{{ $details['quantity'] }}</span>
            </div>
            <div class="product-info">
                <span class="product-name">{{ $details['name'] }}</span>
                @if(isset($details['size']) || isset($details['color']))
                    <span class="product-variant">
                        {{ isset($details['size']) ? $details['size'] : '' }} 
                        {{ isset($details['color']) ? '/ '.$details['color'] : '' }}
                    </span>
                @endif
            </div>
            <div class="product-price">€{{ number_format($details['price'] * $details['quantity'], 2) }} </div>
        </div>
    @endforeach
    @php
        $shippingFee = ($total < $freeShippingThreshold) ? $shippingCost : 0;
        $discountAmount = session('coupon') ? session('coupon')['discount'] : 0;
        $subtotalAfterDiscount = $total - $discountAmount;
        $finalTotal = $subtotalAfterDiscount + $shippingFee;
    @endphp
@endif

            <hr class="my-4" style="border-color: #e6e6e6;">

            <div class="mb-4">
                @if(!session('coupon'))
                    <form action="{{ route('cart.coupon.apply') }}" method="POST" class="d-flex gap-2">
                        @csrf
                        <input type="text" name="code" class="form-control" placeholder="{{ __('discount_code_placeholder') }}">
                        <button class="btn btn-dark rounded" type="submit">{{ __('apply_button') }}</button>
                    </form>
                @else
                    <div class="alert alert-success d-flex justify-content-between align-items-center p-2 mb-0" style="font-size: 13px;">
                        <span><i class="bi bi-tag-fill me-1"></i> <strong>{{ session('coupon')['code'] }}</strong> applied!</span>
                        <a href="{{ route('cart.coupon.remove') }}" class="text-success"><i class="bi bi-x-lg"></i></a>
                    </div>
                @endif
            </div>

            <hr class="my-4" style="border-color: #e6e6e6;">

            <div class="summary-row">
                <span>{{ __('subtotal') }}</span>
                <span>€{{ number_format($total ?? 0, 2) }} </span>
            </div>
            
          <div class="summary-row">
    <span>{{ __('shipping') }}</span>
    <span>
        @if($total < $freeShippingThreshold)
            <span class="small">€{{ number_format($shippingCost, 2) }}</span>
        @else
            <span class="small text-success">{{ __('shipping_free') }}</span>
        @endif
    </span>
</div>

            @if(session('coupon'))
            <div class="summary-row text-success">
                <span>{{ __('discount') }}</span>
                <span>-€{{ number_format(session('coupon')['discount'], 2) }} </span>
            </div>
            @endif

           <div class="total-row">
    <span class="total-label">{{ __('total') }}</span>
    <span class="total-amount">
        <small>EUR</small> 
        {{ number_format($finalTotal, 2) }}
        €
    </span>
</div>

        </div>
    </div>

</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // ===== PHONE VALIDATION =====
    const phoneInput = document.getElementById('phoneInput');
    const phoneError = document.getElementById('phoneError');
    
    if (phoneInput && phoneError) {
        // Her tuş girişinde kontrol et
        phoneInput.addEventListener('input', function(e) {
            const value = this.value;
            const numbersOnly = value.replace(/[^0-9]/g, '');
            
            // Eğer harf veya özel karakter varsa uyarı göster
            if (value !== numbersOnly) {
                phoneError.style.display = 'block';
                this.classList.add('is-invalid');
                // Otomatik temizle (sadece sayıları bırak)
                this.value = numbersOnly.substring(0, 15);
            } else {
                phoneError.style.display = 'none';
                this.classList.remove('is-invalid');
            }
        });
        
        // Yapıştırma (paste) olayında da kontrol et
        phoneInput.addEventListener('paste', function(e) {
            setTimeout(() => {
                const value = this.value;
                const numbersOnly = value.replace(/[^0-9]/g, '');
                
                if (value !== numbersOnly) {
                    phoneError.style.display = 'block';
                    this.classList.add('is-invalid');
                    this.value = numbersOnly.substring(0, 15);
                } else {
                    phoneError.style.display = 'none';
                    this.classList.remove('is-invalid');
                }
            }, 10);
        });
        
        // Form gönderilmeden önce son kontrol
        const form = phoneInput.closest('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                const value = phoneInput.value;
                const numbersOnly = value.replace(/[^0-9]/g, '');
                
                if (value !== numbersOnly || value.length === 0) {
                    e.preventDefault();
                    phoneError.style.display = 'block';
                    phoneInput.classList.add('is-invalid');
                    phoneInput.focus();
                    return false;
                }
            });
        }
    }

    // ===== PHONE CODE DISPLAY =====
    const countrySelect = document.getElementById('countrySelect');
    const phoneCodeDisplay = document.getElementById('phoneCodeText');
    const phoneCodeHidden = document.getElementById('phoneCodeHidden');
    
    if (countrySelect && phoneCodeDisplay && phoneCodeHidden) {
        // Sayfa yüklendiğinde varsayılan değeri kontrol et
        function updatePhoneCode() {
            const selectedOption = countrySelect.options[countrySelect.selectedIndex];
            const phoneCode = selectedOption.getAttribute('data-phone-code');
            
            // DEBUG: Konsola yazdır
            console.log('=== PHONE CODE DEBUG ===');
            console.log('Selected country:', selectedOption.textContent);
            console.log('Country ID:', selectedOption.value);
            console.log('Phone code from data attribute:', phoneCode);
            console.log('Phone code type:', typeof phoneCode);
            console.log('Phone code length:', phoneCode ? phoneCode.length : 0);
            
            if (phoneCode && phoneCode.trim() !== '') {
                phoneCodeDisplay.textContent = phoneCode;
                phoneCodeHidden.value = phoneCode;
                console.log('✅ Phone code set:', phoneCode);
            } else {
                phoneCodeDisplay.textContent = '--';
                phoneCodeHidden.value = '';
                console.log('❌ Phone code is empty or null');
            }
        }
        
        // İlk yüklemede kontrol et
        updatePhoneCode();
        
        // Ülke değiştiğinde güncelle
        countrySelect.addEventListener('change', function() {
            updatePhoneCode();
        });
    }
}); // DOMContentLoaded kapanışı
</script>
@endsection