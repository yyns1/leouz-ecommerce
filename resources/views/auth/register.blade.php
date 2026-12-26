@extends('frontend_layout')

@section('content')

<section class="breadcrumb-area" style="position: relative; overflow: hidden;">
    <div class="ratio-container" style="position: relative; width: 100%; padding-top: 15.625%;">
        <img src="https://images.pexels.com/photos/996329/pexels-photo-996329.jpeg?auto=compress&cs=tinysrgb&w=1920" 
             alt="Account Banner" 
             style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; filter: brightness(0.6);">
    </div>

    <div class="container" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 2; width: 100%;">
        <div class="breadcrumb-index text-center">
            <ul class="breadcrumb-list list-unstyled d-flex justify-content-center align-items-center mb-2 p-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}" title="Back to the home page" style="color: #fff; text-decoration: none; text-transform: uppercase;">Home</a>
                </li>
                <li class="mx-2 text-white-50">-</li>
                <li class="breadcrumb-item">
                    <span style="color: #fff; text-transform: uppercase;">Account</span>
                </li>
            </ul>
            <div class="breadcrumb-title">
                <h1 class="m-0 text-white fw-bold text-uppercase" style="font-size: 42px; letter-spacing: 1px;">Account</h1>
            </div>
        </div>
    </div>
</section>

<section class="customer-page py-5 my-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                
                <div class="acc-form bg-light p-5 rounded shadow-sm border">
                    
                    <div class="text-center mb-4">
                        <h2 class="fw-bold text-uppercase">Create Account</h2>
                        <p class="text-muted small">Please fill in the details below.</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger rounded-0">
                            <ul class="mb-0 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Full Name</label>
                            <input type="text" name="name" class="form-control rounded-0 py-2" placeholder="Your Name" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Email address</label>
                            <input type="email" name="email" class="form-control rounded-0 py-2" placeholder="Email address" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Password</label>
                            <input type="password" name="password" class="form-control rounded-0 py-2" placeholder="Password" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control rounded-0 py-2" placeholder="Confirm Password" required>
                        </div>

                        {{-- GİZLİLİK POLİTİKASI ONAY KUTUSU --}}
                        <div class="form-check mb-3">
                            {{-- Backend tarafında "kvkk_approve" olarak bekliyorsa name'i değiştirmedim --}}
                            <input class="form-check-input border-dark rounded-0" type="checkbox" name="kvkk_approve" id="privacyCheck" required>
                            <label class="form-check-label small text-muted" for="privacyCheck">
                                I have read and approved the 
                                <a href="#" data-bs-toggle="modal" data-bs-target="#privacyPolicyModal" class="text-dark fw-bold text-decoration-underline">
                                    Privacy Policy (GDPR)
                                </a>.
                            </label>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-dark rounded-0 py-2 text-uppercase fw-bold">Register</button>
                            <a href="{{ route('login') }}" class="btn btn-link text-decoration-none text-muted small">Already have an account? Login</a>
                        </div>
                    </form>

                </div>

            </div>
        </div>
    </div>
</section>

<style>
    @media(max-width: 768px){
        .ratio-container {
            padding-top: 40% !important;
        }
        .breadcrumb-title h1 {
            font-size: 28px !important;
        }
    }
</style>

{{-- GİZLİLİK POLİTİKASI (GDPR) MODAL PENCERESİ --}}
<div class="modal fade" id="privacyPolicyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content rounded-0 border-0 shadow-lg">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold text-uppercase">Privacy Policy (GDPR)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-muted small" style="line-height: 1.6;">
                
                <p><strong>Last updated:</strong> 20.12.2025</p>

                <p><strong>Data Controller</strong><br>
                Individual seller operating under the name Le Ouz<br>
                Website: example.com<br>
                Contact: contact@example.com</p>

                <h6 class="fw-bold text-dark mt-3">Scope</h6>
                <p>This Privacy Policy explains how Le Ouz collects, uses, stores, and protects personal data in accordance with the EU General Data Protection Regulation (GDPR).</p>

                <h6 class="fw-bold text-dark mt-3">Personal Data Collected</h6>
                <ul class="list-unstyled ps-2">
                    <li>• Full name</li>
                    <li>• Email address</li>
                    <li>• Phone number</li>
                    <li>• Billing and delivery address</li>
                    <li>• Payment information (processed securely by third parties)</li>
                </ul>

                <h6 class="fw-bold text-dark mt-3">Purposes of Processing</h6>
                <ul class="list-unstyled ps-2">
                    <li>• User account creation and management</li>
                    <li>• Order processing and delivery</li>
                    <li>• Payment processing</li>
                    <li>• Customer support and communication</li>
                    <li>• Legal and accounting obligations</li>
                </ul>

                <h6 class="fw-bold text-dark mt-3">Legal Basis</h6>
                <ul class="list-unstyled ps-2">
                    <li>• Performance of a contract (Art. 6(1)(b) GDPR)</li>
                    <li>• Legal obligation (Art. 6(1)(c))</li>
                    <li>• Legitimate interest (Art. 6(1)(f))</li>
                    <li>• Consent where required (Art. 6(1)(a))</li>
                </ul>

                <h6 class="fw-bold text-dark mt-3">Payment Processing</h6>
                <p>Payments are processed via Stripe and bank transfer. Le Ouz does not store full payment card details. Stripe processes data in compliance with GDPR.</p>

                <h6 class="fw-bold text-dark mt-3">Data Retention</h6>
                <p>Personal data is kept only as long as necessary for the purposes stated above or as required by law.</p>

                <h6 class="fw-bold text-dark mt-3">Data Sharing</h6>
                <p>Data may be shared with:</p>
                <ul class="list-unstyled ps-2">
                    <li>• Payment service providers (Stripe)</li>
                    <li>• Delivery and logistics partners</li>
                    <li>• Legal or tax authorities when required by law</li>
                </ul>

                <h6 class="fw-bold text-dark mt-3">International Transfers</h6>
                <p>Where data is transferred outside the EU, appropriate safeguards are applied in accordance with GDPR.</p>

                <h6 class="fw-bold text-dark mt-3">Your Rights</h6>
                <p>You have the right to:</p>
                <ul class="list-unstyled ps-2">
                    <li>• Access your data</li>
                    <li>• Rectify incorrect data</li>
                    <li>• Request deletion</li>
                    <li>• Restrict or object to processing</li>
                    <li>• Data portability</li>
                    <li>• Withdraw consent at any time</li>
                </ul>
                <p>Requests can be sent to: contact@example.com</p>

                <h6 class="fw-bold text-dark mt-3">Cookies</h6>
                <p>The website uses cookies necessary for functionality and analytics. You may manage cookie preferences via the cookie banner.</p>

                <h6 class="fw-bold text-dark mt-3">Changes</h6>
                <p>Le Ouz reserves the right to update this policy. Changes will be published on this page.</p>

            </div>
            <div class="modal-footer border-top p-2">
                <button type="button" class="btn btn-dark btn-sm rounded-0 w-100" data-bs-dismiss="modal">I HAVE READ & AGREE</button>
            </div>
        </div>
    </div>
</div>
@endsection