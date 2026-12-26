@extends('layout')

@section('content')

<h2>Ürünü Düzenle</h2>
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT') <div class="row">
 
        <div class="col-md-6 mb-3">
            <div class="row">
    <div class="col-md-6 mb-3">
        <label class="fw-bold">Ana Kategori:</label>
        <select id="mainCategorySelect" class="form-control">
            <option value="">-- Seçiniz --</option>
            @foreach ($mainCategories as $main)
                {{-- Ürünün şu anki kategorisinin babası bu mu? Kontrol et --}}
                @php 
                    $isSelected = false;
                    // Eğer ürünün kategorisinin parent_id'si bu ana kategoriye eşitse
                    if($product->category->parent_id == $main->id) {
                        $isSelected = true;
                    }
                    // Veya ürün direkt ana kategoriye bağlıysa (nadiren olur)
                    elseif($product->category_id == $main->id) {
                        $isSelected = true;
                    }
                @endphp
                
                <option value="{{ $main->id }}" {{ $isSelected ? 'selected' : '' }}>
                    {{ $main->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6 mb-3">
        <label class="fw-bold">Alt Kategori:</label>
        <select name="category_id" id="subCategorySelect" class="form-control" required>
            {{-- Sayfa ilk açıldığında seçili olan alt kategoriyi manuel ekliyoruz, JS sonra burayı yönetecek --}}
            <option value="{{ $product->category_id }}" selected>{{ $product->category->name }}</option>
        </select>
    </div>
</div>
{{-- MARKA SEÇİMİ (DÜZENLEME) --}}
<div class="mb-3">
    <label class="form-label fw-bold">Marka (Opsiyonel)</label>
    <select name="brand_id" class="form-select">
        <option value="">Marka Yok</option>
        @if(isset($brands))
            @foreach($brands as $brand)
                <option value="{{ $brand->id }}" {{ $product->brand_id == $brand->id ? 'selected' : '' }}>
                    {{ $brand->name }}
                </option>
            @endforeach
        @endif
    </select>
</div>
        </div>

        <div class="col-md-6 mb-3">
            <label>Ürün Adı:</label>
            <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
        </div>

        <div class="col-md-6 mb-3">
            <label>Fiyat (TL):</label>
            <input type="number" step="0.01" name="price" class="form-control" value="{{ $product->price }}" required>
        </div>
<div class="card mb-3 bg-light">
    <div class="card-header fw-bold">Varyasyon Seçenekleri</div>
    <div class="card-body">
        
        @php 
            $currentSizes = explode(',', $product->sizes ?? ''); 
            $currentColors = explode(',', $product->colors ?? '');
        @endphp

        <label class="fw-bold mb-2">Kıyafet Bedenleri:</label>
        <div class="d-flex flex-wrap gap-2 mb-3">
            @php $clothSizes = ['XS','S','M','L','XL','XXL','3XL']; @endphp
            @foreach($clothSizes as $size)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="sizes_cloth[]" value="{{ $size }}" 
                           id="c_{{ $size }}" {{ in_array($size, $currentSizes) ? 'checked' : '' }}>
                    <label class="form-check-label" for="c_{{ $size }}">{{ $size }}</label>
                </div>
            @endforeach
        </div>

        <hr>

        <label class="fw-bold mb-2">Ayakkabı Numaraları:</label>
        <div class="d-flex flex-wrap gap-2 mb-3">
            @foreach(range(36, 46) as $size)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="sizes_shoe[]" value="{{ $size }}" 
                           id="s_{{ $size }}" {{ in_array($size, $currentSizes) ? 'checked' : '' }}>
                    <label class="form-check-label" for="s_{{ $size }}">{{ $size }}</label>
                </div>
            @endforeach
        </div>

        <hr>

        <label class="fw-bold mb-2">Mevcut Renkler:</label>
        <div class="d-flex flex-wrap gap-3">
            @php $colors = ['Beyaz','Siyah','Gri','Kırmızı','Mavi','Yeşil','Sarı','Turuncu','Lacivert','Bej','Kahverengi','Pembe','Mor','Haki','Bordo']; @endphp
            @foreach($colors as $color)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="colors[]" value="{{ $color }}" 
                           id="col_{{ $color }}" {{ in_array($color, $currentColors) ? 'checked' : '' }}>
                    <label class="form-check-label" for="col_{{ $color }}">{{ $color }}</label>
                </div>
            @endforeach
        </div>
 </div>
                    <small class="text-muted">* Birden fazla renk seçebilirsiniz.</small>

                    {{-- RENK BAZLI GÖRSEL YÜKLEME --}}
                    <div id="color-images-container" class="mt-4"></div>
    </div>
</div>
        <div class="col-md-6 mb-3">
            <label>Ürün Resmi (Değiştirmek istemiyorsan boş bırak):</label>
            <input type="file" name="image" class="form-control">
            
            @if($product->image)
                <div class="mt-2">
                    <img src="{{ asset($product->image) }}" width="100">
                    <small class="text-muted">Mevcut Resim</small>
                </div>
            @endif
        </div>
         <div class="mb-4 p-3 border rounded">
    <label class="form-label fw-bold">2. Ürün Görseli (Hover - Arkası Dönük)</label>
    <input type="file" name="second_image" class="form-control">
    
    @if($product->second_image)
        <div class="mt-2">
            <label>Şu Anki Resim:</label><br>
            <img src="{{ asset($product->second_image) }}" width="100" class="img-thumbnail">
        </div>
    @endif
</div>

<div class="mb-4 p-3 border rounded">
    <label class="form-label fw-bold">3. Galeri Resimleri (Ekstra Fotolar)</label>
    <input type="file" name="gallery_images[]" class="form-control" multiple>
    <small class="text-muted">Mevcutlara ek olarak yeni resimler yükleyebilirsiniz.</small>

    @if($product->images->count() > 0)
        <div class="row mt-3 g-2">
            <p class="mb-1 fw-bold text-muted small">Mevcut Galeri:</p>
            @foreach($product->images as $img)
                <div class="col-6 col-md-2 position-relative">
                    <img src="{{ asset($img->image_path) }}" class="img-thumbnail w-100" style="height: 100px; object-fit: cover;">
                    
                    <a href="{{ route('product.image.delete', $img->id) }}" 
                       class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 p-0 rounded-circle d-flex align-items-center justify-content-center" 
                       style="width: 20px; height: 20px; line-height: 1;"
                       onclick="return confirm('Bu resmi silmek istediğine emin misin?')">
                        &times;
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</div>


{{-- MEVCUT RENK BAZLI GÖRSELLER --}}
@php
    $colorImages = $product->images->whereNotNull('color')->groupBy('color');
@endphp
@if($colorImages->count() > 0)
<div class="mb-4 p-3 border rounded bg-light">
    <label class="form-label fw-bold mb-3">Mevcut Renk Bazlı Görseller</label>
    @foreach($colorImages as $color => $images)
        <div class="mb-4 border-bottom pb-3">
            <h6 class="fw-bold text-primary mb-2">{{ $color }} Renk Görselleri</h6>
            <div class="row g-2">
                @foreach($images as $img)
                    <div class="col-6 col-md-2 position-relative">
                        <img src="{{ asset($img->image_path) }}" class="img-thumbnail w-100" style="height: 100px; object-fit: cover;">
                        <span class="badge bg-{{ $img->is_main ? 'success' : 'secondary' }} position-absolute top-0 start-0 m-1">
                            {{ $img->is_main ? 'Ana' : 'Galeri' }}
                        </span>
                        <a href="{{ route('product.image.delete', $img->id) }}" 
                           class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 p-0 rounded-circle d-flex align-items-center justify-content-center" 
                           style="width: 20px; height: 20px; line-height: 1;"
                           onclick="return confirm('Bu resmi silmek istediğine emin misin?')">
                            &times;
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
@endif
<div class="mb-4 p-3 border rounded bg-white">
    <label class="form-label fw-bold">Ürün Videosu</label>
    <input type="file" name="video" class="form-control" accept="video/mp4,video/x-m4v,video/*">
    <small class="text-muted">Değiştirmek istemiyorsan boş bırak.</small>

    @if($product->video)
        <div class="mt-3">
            <p class="mb-1 fw-bold small">Mevcut Video:</p>
            <video width="240" height="160" controls class="rounded border bg-black">
                <source src="{{ asset($product->video) }}" type="video/mp4">
                Tarayıcınız video etiketini desteklemiyor.
            </video>
        </div>
    @endif
</div>
        <div class="col-12 mb-3">
        <label>Açıklama:</label>
        <textarea name="description" class="form-control" rows="4"></textarea>
    </div>

    <div class="col-12 mb-4">
        <div class="card border-warning">
            <div class="card-body bg-warning bg-opacity-10 d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="card-title fw-bold text-dark mb-0">Ürün Durumu</h5>
                    <small class="text-muted">Ürünün sitede görünüp görünmeyeceğini belirleyin.</small>
                </div>
                
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="activeCheck" 
                           style="width: 3.5em; height: 1.75em; cursor: pointer;"
                           {{ (!isset($product) || $product->is_active) ? 'checked' : '' }}>
                    
                    <label class="form-check-label fw-bold ms-2 fs-5 text-success" for="activeCheck" style="line-height: 1.75em;">
                        SATIŞTA
                    </label>
                </div>
            </div>
        </div>
    </div>
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="form-check form-switch p-3 border rounded bg-light">
                <input class="form-check-input" type="checkbox" name="is_featured" value="1" 
                       {{ isset($product) && $product->is_featured ? 'checked' : '' }}>
                <label class="form-check-label fw-bold">Vitrin'de (Öne Çıkanlar) Göster</label>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-check form-switch p-3 border rounded bg-light">
                <input class="form-check-input" type="checkbox" name="is_popular" value="1"
                       {{ isset($product) && $product->is_popular ? 'checked' : '' }}>
                <label class="form-check-label fw-bold">Çok Satanlar Listesine Ekle</label>
            </div>
        </div>
    </div>

    <div class="d-grid gap-2">
        <button type="submit" class="btn btn-success btn-lg">KAYDET VE YAYINLA</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">İptal</a>
    </div>
    </form>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Elementleri Seç
        const clothInputs = document.querySelectorAll('input[name="sizes_cloth[]"]');
        const shoeInputs = document.querySelectorAll('input[name="sizes_shoe[]"]');

        // Kıyafet seçilirse Ayakkabıyı kilitle
        clothInputs.forEach(input => {
            input.addEventListener('change', function() {
                toggleInputs(clothInputs, shoeInputs);
            });
        });

        // Ayakkabı seçilirse Kıyafeti kilitle
        shoeInputs.forEach(input => {
            input.addEventListener('change', function() {
                toggleInputs(shoeInputs, clothInputs);
            });
        });

        // Sayfa ilk açıldığında (Edit sayfası için) kontrol et
        toggleInputs(clothInputs, shoeInputs);
        toggleInputs(shoeInputs, clothInputs);

        function toggleInputs(sourceInputs, targetInputs) {
            // Kaynak grupta en az bir tane tikli var mı?
            let isChecked = Array.from(sourceInputs).some(i => i.checked);
            
            // Varsa, hedef grubu kilitle (disable yap)
            targetInputs.forEach(input => {
                input.disabled = isChecked;
                // Eğer kilitlendiyse ve önceden seçiliyse tikini de kaldırabiliriz (Opsiyonel)
                // if(isChecked) input.checked = false; 
            });
        }
    });
</script>
<script>
    const allCategories = @json($mainCategories);
    const currentSubId = "{{ $product->category_id }}"; // Mevcut seçili ID

    const mainSelect = document.getElementById('mainCategorySelect');
    const subSelect = document.getElementById('subCategorySelect');

    // Ana kategori değişince çalışacak fonksiyon
    function updateSubCategories() {
        const mainId = mainSelect.value;
        subSelect.innerHTML = '<option value="">Seçiniz...</option>';

        if (mainId) {
            const selectedMain = allCategories.find(cat => cat.id == mainId);
            if (selectedMain && selectedMain.children.length > 0) {
                selectedMain.children.forEach(child => {
                    const option = document.createElement('option');
                    option.value = child.id;
                    option.textContent = child.name;
                    
                    // Eğer bu çocuk, bizim veritabanındaki kayıtlı ID ise onu seçili yap
                    if (child.id == currentSubId) {
                        option.selected = true;
                    }
                    subSelect.appendChild(option);
                });
            } else {
                 // Alt kategori yoksa ana kategoriyi ekle
                const option = document.createElement('option');
                option.value = selectedMain.id;
                option.textContent = selectedMain.name;
                if (selectedMain.id == currentSubId) option.selected = true;
                subSelect.appendChild(option);
            }
        }
    }

    // 1. Dinleyici ekle
    mainSelect.addEventListener('change', updateSubCategories);

    // 2. Sayfa açılır açılmaz (eğer ana kategori seçiliyse) listeyi doldur ama mevcudu koru
    // Not: Blade kısmında zaten manuel doldurduk ama JS ile listeyi tazelemek daha sağlıklıdır.
    document.addEventListener("DOMContentLoaded", function() {
        if(mainSelect.value) {
            updateSubCategories();
        }
    });
</script>

</script>

{{-- RENK BAZLI GÖRSEL YÜKLEME JAVASCRIPT --}}
<script>
// Renk seçildiğinde görsel yükleme alanlarını göster
document.addEventListener('DOMContentLoaded', function() {
    const colorCheckboxes = document.querySelectorAll('input[name="colors[]"]');
    const container = document.getElementById('color-images-container');
    
    // Seçili renkleri takip et
    const selectedColors = new Set();
    
    // Her renk checkbox'ına event listener ekle
    colorCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const color = this.value;
            const colorId = 'color-images-' + color.replace(/\s+/g, '-').toLowerCase();
            
            if (this.checked) {
                // Renk seçildi, görsel alanlarını ekle
                if (!selectedColors.has(color)) {
                    selectedColors.add(color);
                    
                    // Bu renk için zaten alan var mı kontrol et
                    if (!document.getElementById(colorId)) {
                        const colorDiv = document.createElement('div');
                        colorDiv.id = colorId;
                        colorDiv.className = 'mb-4 border p-3 bg-light rounded';
                        colorDiv.innerHTML = `
                            <h6 class="fw-bold text-uppercase mb-3 text-primary">
                                <i class="bi bi-palette"></i> ${color} Renk Görselleri
                            </h6>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Ana Resim (${color}) <span class="text-danger">*</span></label>
                                <input type="file" name="color_images[${color}][main]" class="form-control" accept="image/*">
                                <small class="text-muted">Bu renk için ana ürün resmi (Değiştirmek istemiyorsan boş bırak)</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Galeri Resimleri (${color})</label>
                                <input type="file" name="color_images[${color}][gallery][]" class="form-control" accept="image/*" multiple>
                                <small class="text-muted">Bu renk için ek görseller (birden fazla seçebilirsiniz)</small>
                            </div>
                        `;
                        
                        container.appendChild(colorDiv);
                    }
                }
            } else {
                // Renk seçimi kaldırıldı, görsel alanlarını sil
                if (selectedColors.has(color)) {
                    selectedColors.delete(color);
                    const colorDiv = document.getElementById(colorId);
                    if (colorDiv) {
                        colorDiv.remove();
                    }
                }
            }
        });
    });
    
    // Sayfa yüklendiğinde zaten seçili olan renkleri kontrol et
    colorCheckboxes.forEach(checkbox => {
        if (checkbox.checked) {
            checkbox.dispatchEvent(new Event('change'));
        }
    });
});
</script>
@endsection
