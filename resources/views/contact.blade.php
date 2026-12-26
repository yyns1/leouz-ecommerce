@extends('frontend_layout')

@section('content')

{{-- BANNER ALANI (Aynen Korundu) --}}
<section class="breadcrumb-area" style="position: relative; overflow: hidden;">
    <div class="ratio-container" style="position: relative; width: 100%; padding-top: 15.625%;">
        <img src="https://images.pexels.com/photos/996329/pexels-photo-996329.jpeg?auto=compress&cs=tinysrgb&w=1920" 
             alt="Contact Banner" 
             style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; filter: brightness(0.6);">
    </div>

    <div class="container" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 2; width: 100%;">
        <div class="breadcrumb-index text-center">
            <ul class="breadcrumb-list list-unstyled d-flex justify-content-center align-items-center mb-2 p-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}" title="Back to the home page">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <span>Contact</span>
                </li>
            </ul>
            <div class="breadcrumb-title">
                <h1 class="m-0 text-white fw-bold text-uppercase" style="font-size: 42px; letter-spacing: 1px;">Contact</h1>
            </div>
        </div>
    </div>
</section>

{{-- İLETİŞİM FORMU VE BİLGİLER --}}
<section class="contact-page-section py-5">
    <div class="container py-5"> {{-- Padding arttırıldı --}}
        
        {{-- align-items-center: Form ve yazıları birbirine dikeyde ortalar --}}
        <div class="row g-5 align-items-center"> 
            
            {{-- SOL TARA (BİLGİLER) - col-lg-5 yaptık (Eskisi 4'tü) --}}
            <div class="col-lg-5">
                <h3 class="fw-bold mb-4 display-6">Get in touch</h3>
                <p class="text-muted mb-5 lead" style="font-size: 16px;">
                    We are here to help you. Fill out the form or contact us directly using the information below.
                </p>
                
                <div class="d-flex align-items-center mb-4 p-3 border rounded bg-white shadow-sm">
                    <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                        <i class="bi bi-geo-alt fs-4"></i>
                    </div>
                   <div>
    <h6 class="fw-bold mb-1">Address</h6>
    <div class="text-muted small">
        <p class="m-0 mb-1">
               <span class="fw-semibold">Location:</span> Online
            
        </p>
        <p class="m-0">
         <span class="fw-semibold">Location:</span> Online
        </p>
    </div>
</div>
                </div>

                <div class="d-flex align-items-center mb-4 p-3 border rounded bg-white shadow-sm">
                    <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                        <i class="bi bi-envelope fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Email</h6>
                       
                        <p class="text-muted small m-0">contact@example.com</p>
                    </div>
                </div>

              {{--  <div class="d-flex align-items-center p-3 border rounded bg-white shadow-sm">
                    <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                        <i class="bi bi-telephone fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Phone</h6>
                        <p class="text-muted small m-0">soon</p>
                      {{--  <p class="text-muted small m-0">Mon - Sat: 9:00 - 18:00</p>
                    </div>
                </div>--}}
            </div>

            {{-- SAĞ TARAF (FORM) - col-lg-7 yaptık (Eskisi 8'di) --}}
            <div class="col-lg-7">
               {{-- shadow-lg eklendi: Form artık havada duruyor gibi daha şık --}}
               <div class="bg-white p-5 rounded shadow-lg border">
                    <h3 class="fw-bold mb-4">Send us a message</h3>
                    
                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST">
                        @csrf
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Name</label>
                                <input type="text" name="name" class="form-control form-control-lg rounded-0 bg-light border-0" placeholder="Your Name" value="{{ old('name') }}" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Email</label>
                                <input type="email" name="email" class="form-control form-control-lg rounded-0 bg-light border-0" placeholder="Your Email" value="{{ old('email') }}" required>
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label fw-bold small">Phone Number</label>
                                <input type="text" name="phone" class="form-control form-control-lg rounded-0 bg-light border-0" placeholder="Your Phone" value="{{ old('phone') }}">
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold small">Subject</label>
                                <input type="text" name="subject" class="form-control form-control-lg rounded-0 bg-light border-0" placeholder="Subject" value="{{ old('subject') }}" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold small">Message</label>
                                <textarea name="message" class="form-control form-control-lg rounded-0 bg-light border-0" rows="5" placeholder="How can we help?" required>{{ old('message') }}</textarea>
                            </div>
                            
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-dark rounded-0 px-5 py-3 fw-bold text-uppercase w-100 shadow">
                                    Send Message <i class="bi bi-send ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- HARİTA BÖLÜMÜ SİLİNDİ --}}

<style>
    /* Banner Yazı Stilleri */
    ul.breadcrumb-list li {
        position: relative;
        font-weight: 500;
        text-transform: uppercase;
        color: #fff;
    }
    
    ul.breadcrumb-list li + li::before {
        content: "-";
        color: rgba(255, 255, 255, 0.6);
        margin: 0 10px;
    }

    ul.breadcrumb-list li a {
        color: #fff;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    ul.breadcrumb-list li a:hover {
        color: #ddd;
    }

    /* Mobilde Banner Yüksekliği */
    @media(max-width: 768px){
        .ratio-container {
            padding-top: 40% !important;
        }
        .breadcrumb-title h1 {
            font-size: 28px !important;
        }
    }
</style>

@endsection