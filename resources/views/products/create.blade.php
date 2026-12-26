@extends('layout')

@section('content')

<h2>Yeni Ürün Ekle</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="row">
        
        
        <div class="col-md-6 mb-3">
            <div class="row">
    <div class="col-md-6 mb-3">
        <label class="fw-bold">Ana Kategori:</label>
        <select id="mainCategorySelect" class="form-control">
            <option value="">-- Önce Burayı Seçin --</option>
            @foreach ($mainCategories as $main)
                <option value="{{ $main->id }}">{{ $main->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6 mb-3">
        <label class="fw-bold">Alt Kategori (Ürün buraya eklenecek):</label>
        <select name="category_id" id="subCategorySelect" class="form-control" disabled required>
            <option value="">-- Önce Ana Kategori Seçin --</option>
        </select>
    </div>
</div>
{{-- MARKA SEÇİMİ --}}
<div class="mb-3">
    <label class="form-label fw-bold">Marka (Opsiyonel)</label>
    <select name="brand_id" class="form-select">
        <option value="">Marka Yok</option>
        @if(isset($brands))
            @foreach($brands as $brand)
                <option value="{{ $brand->id }}">{{ $brand->name }}</option>
            @endforeach
        @endif
    </select>
</div>
        </div>

        <div class="col-md-6 mb-3">
            <label>Ürün Adı:</label>
            <input type="text" name="name" class="form-control" required placeholder="Örn: Mavi Kot">
        </div>

        <div class="col-md-6 mb-3">
            <label>Fiyat (TL):</label>
            <input type="number" step="0.01" name="price" class="form-control" required>
        </div>

        <div class="col-12">
            <div class="card mb-3 bg-light">
                <div class="card-header fw-bold">Varyasyon Seçenekleri</div>
                <div class="card-body">
                    
                    <label class="fw-bold mb-2">Kıyafet Bedenleri:</label>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        @php $clothSizes = ['XS','S','M','L','XL','XXL','3XL']; @endphp
                        @foreach($clothSizes as $size)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="sizes_cloth[]" value="{{ $size }}" id="c_{{ $size }}">
                                <label class="form-check-label" for="c_{{ $size }}">{{ $size }}</label>
                            </div>
                        @endforeach
                    </div>

                    <hr>

                    <label class="fw-bold mb-2">Ayakkabı Numaraları:</label>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        @php $shoeSizes = range(36, 46); @endphp
                        @foreach($shoeSizes as $size)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="sizes_shoe[]" value="{{ $size }}" id="s_{{ $size }}">
                                <label class="form-check-label" for="s_{{ $size }}">{{ $size }}</label>
                            </div>
                        @endforeach
                    </div>

                    <hr>

                    <label class="fw-bold mb-2">Mevcut Renkler:</label>
                    <div class="d-flex flex-wrap gap-3">
                        @php 
                            $colors = ['Beyaz','Siyah','Gri','Kırmızı','Mavi','Yeşil','Sarı','Turuncu','Lacivert','Bej','Kahverengi','Pembe','Mor','Haki','Bordo']; 
                        @endphp
                        @foreach($colors as $color)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="colors[]" value="{{ $color }}" id="col_{{ $color }}">
                                <label class="form-check-label" for="col_{{ $color }}">{{ $color }}</label>
                            </div>
                        @endforeach
                    </div>
                    <small class="text-muted">* Birden fazla renk seçebilirsiniz.</small>

                    {{-- RENK BAZLI GÖRSEL YÜKLEME --}}
{{-- RENK BAZLI GÖRSEL YÜKLEME ALANLARI (Dinamik) --}}
<div id="color-images-container" class="mt-4"></div>
                </div>
            </div>
        </div>

        <div class="mb-3">
    <label class="form-label fw-bold">1. Ana Ürün Resmi (Zorunlu)</label>
    <input type="file" name="image" class="form-control" required>
    <small class="text-muted">Ürün listesinde ilk gözükecek resim.</small>
</div>

<div class="mb-3">
    <label class="form-label fw-bold">2. Hover Resmi (Mouse Üzerine Gelince)</label>
    <input type="file" name="second_image" class="form-control">
    <small class="text-muted">Mouse ile üzerine gelince çıkacak özel resim (Örn: Arkası dönük hali).</small>
</div>

<div class="mb-3">
    <label class="form-label fw-bold">3. Diğer Galeri Resimleri (Max 4-5 adet)</label>
    <input type="file" name="gallery_images[]" class="form-control" multiple> 
    <small class="text-muted">Ürün detayında görünecek diğer açılar. (Birden fazla seçebilirsiniz - CTRL tuşu ile).</small>
</div>
<div class="mb-3 p-3 border rounded bg-white">
    <label class="form-label fw-bold">Ürün Videosu (Opsiyonel)</label>
    <input type="file" name="video" class="form-control" accept="video/mp4,video/x-m4v,video/*">
    <small class="text-muted">MP4 formatında, max 50MB. Ürün detayında slider içinde görünecek.</small>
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
        const clothInputs = document.querySelectorAll('input[name="sizes_cloth[]"]');
        const shoeInputs = document.querySelectorAll('input[name="sizes_shoe[]"]');

        clothInputs.forEach(input => {
            input.addEventListener('change', function() {
                toggleInputs(clothInputs, shoeInputs);
            });
        });

        shoeInputs.forEach(input => {
            input.addEventListener('change', function() {
                toggleInputs(shoeInputs, clothInputs);
            });
        });

        toggleInputs(clothInputs, shoeInputs);
        toggleInputs(shoeInputs, clothInputs);

        function toggleInputs(sourceInputs, targetInputs) {
            let isChecked = Array.from(sourceInputs).some(i => i.checked);
            targetInputs.forEach(input => {
                input.disabled = isChecked;
            });
        }
    });
</script>
<script>
    // PHP'den gelen kategori ağacını JavaScript değişkenine aktarıyoruz
    const allCategories = @json($mainCategories);

    document.getElementById('mainCategorySelect').addEventListener('change', function() {
        const mainId = this.value;
        const subSelect = document.getElementById('subCategorySelect');
        
        // Önce alt kutuyu temizle
        subSelect.innerHTML = '<option value="">Seçiniz...</option>';
        subSelect.disabled = true;

        if (mainId) {
            // Seçilen ana kategoriyi bul
            const selectedMain = allCategories.find(cat => cat.id == mainId);
            
            // Eğer alt kategorileri varsa döngüye sok
            if (selectedMain && selectedMain.children.length > 0) {
                subSelect.disabled = false;
                selectedMain.children.forEach(child => {
                    const option = document.createElement('option');
                    option.value = child.id;
                    option.textContent = child.name;
                    subSelect.appendChild(option);
                });
            } else {
                // Eğer alt kategorisi yoksa, direkt ana kategoriyi seçtirt (Opsiyonel)
                // Ama genelde ürünler alt kategoriye eklenir.
                const option = document.createElement('option');
                option.value = selectedMain.id;
                option.textContent = selectedMain.name + " (Alt kategorisi yok)";
                subSelect.appendChild(option);
                subSelect.disabled = false;
            }
        }
    });
</script>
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
                    
                    const colorDiv = document.createElement('div');
                    colorDiv.id = colorId;
                    colorDiv.className = 'mb-4 border p-3 bg-light rounded';
                    colorDiv.innerHTML = `
                        <h6 class="fw-bold text-uppercase mb-3 text-primary">
                            <i class="bi bi-palette"></i> ${color} Renk Görselleri
                        </h6>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Ana Resim (${color}) <span class="text-danger">*</span></label>
                            <input type="file" name="color_images[${color}][main]" class="form-control" accept="image/*" required>
                            <small class="text-muted">Bu renk için ana ürün resmi</small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Galeri Resimleri (${color})</label>
                            <input type="file" name="color_images[${color}][gallery][]" class="form-control" accept="image/*" multiple>
                            <small class="text-muted">Bu renk için ek görseller (birden fazla seçebilirsiniz)</small>
                        </div>
                    `;
                    
                    container.appendChild(colorDiv);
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