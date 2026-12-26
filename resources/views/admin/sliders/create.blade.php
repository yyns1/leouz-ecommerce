@extends('layout')

@section('content')
<div class="container mt-4">
    <div class="card shadow" style="max-width: 800px; margin: auto;">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">Yeni Slider Ekle</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('sliders.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                {{-- 1. KONUM SEÇİMİ (YENİ) --}}
                <div class="mb-3 p-3 border rounded bg-light">
                    <label class="form-label fw-bold text-danger">Slider Konumu</label>
                    <select name="position" class="form-select">
                        <option value="main">Ana Slider (Sayfa En Üstü)</option>
                        <option value="bottom">Alt Slider (Mağaza Bilgisi Altı)</option>
                    </select>
                    <small class="text-muted">Bu görselin sayfanın neresinde görüneceğini seçin.</small>
                </div>

                {{-- 2. KATEGORİ SEÇİMİ (YENİ - Alt Slider İçin) --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Kategori Bağlantısı (Alt Slider İçin)</label>
                    <select name="category_id" class="form-select">
                        <option value="">Bir Kategori Seçiniz (Opsiyonel)</option>
                        {{-- Controller güncellenince buraya kategoriler gelecek --}}
                        @if(isset($categories))
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        @endif
                    </select>
                    <small class="text-muted">Eğer 'Alt Slider' seçerseniz, butona basılınca bu kategoriye gider.</small>
                </div>

                <hr>

                <div class="mb-3">
                    <label class="form-label fw-bold">Büyük Başlık (Title)</label>
                    <input type="text" name="title" class="form-control" placeholder="Örn: Stylish fabric, lasting comfort">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Alt Başlık (Subtitle)</label>
                    <input type="text" name="subtitle" class="form-control" placeholder="Örn: Your favorite tee, every single day.">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Slider Görseli (Zorunlu)</label>
                    <input type="file" name="image" class="form-control" required>
                    <small class="text-muted">Önerilen boyut: 1920x600 (Ana Slider) veya 1920x400 (Alt Slider)</small>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Manuel Buton Linki (Opsiyonel)</label>
                    <input type="text" name="link" class="form-control" value="{{ route('shop') }}" placeholder="Örn: {{ route('shop') }}">
                    <small class="text-muted">Eğer üstteki 'Kategori' kısmını boş bırakırsanız buradaki link kullanılır.</small>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('sliders.index') }}" class="btn btn-secondary">Geri Dön</a>
                    <button type="submit" class="btn btn-success">Kaydet ve Yayınla</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection