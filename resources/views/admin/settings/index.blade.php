@extends('layout') {{-- SENİN ADMİN PANELİ LAYOUT ADIN NEYSE ONU YAZ --}}

@section('content')

<div class="container-fluid px-4">
    <h1 class="mt-4">Genel Ayarlar</h1>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-cog me-1"></i>
            Site Logoları ve Ayarları
        </div>
        <div class="card-body">
            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Header Logo (Üst Kısım)</label>
                        <input type="file" name="header_logo" class="form-control">
                        @if($setting->header_logo)
                            <div class="mt-2 p-2 border rounded bg-dark">
                                <img src="{{ asset($setting->header_logo) }}" style="max-height: 50px;">
                            </div>
                        @endif
                        <small class="text-muted">Önerilen Yükseklik: 50px (PNG)</small>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Footer Logo (Alt Kısım)</label>
                        <input type="file" name="footer_logo" class="form-control">
                        @if($setting->footer_logo)
                            <div class="mt-2 p-2 border rounded bg-dark">
                                <img src="{{ asset($setting->footer_logo) }}" style="max-height: 50px;">
                            </div>
                        @endif
                        <small class="text-muted">Genelde beyaz renkli logo kullanılır.</small>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Favicon (Sekme İkonu)</label>
                        <input type="file" name="favicon" class="form-control">
                        @if($setting->favicon)
                            <div class="mt-2">
                                <img src="{{ asset($setting->favicon) }}" style="max-height: 32px;">
                            </div>
                        @endif
                        <small class="text-muted">32x32 px boyutunda.</small>
                    </div>
                </div>

                <hr>

                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-save me-2"></i> Ayarları Kaydet
                </button>
            </form>
        </div>
    </div>
</div>

@endsection