@extends('layout')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-grid-3x3-gap"></i> Ürün Yönetimi</h2>
    <a href="{{ route('products.create') }}" class="btn btn-success">
        <i class="bi bi-plus-lg"></i> Yeni Ürün Ekle
    </a>
</div>

<div class="row" style="min-height: 600px;">
    
    <div class="col-md-3 border-end">
        <h5 class="text-muted border-bottom pb-2">Ana Kategori</h5>
        <div class="list-group list-group-flush" id="main-cat-list">
            {{-- "Tümü" Seçeneği --}}
            <a href="javascript:void(0)" onclick="resetFilters()" class="list-group-item list-group-item-action active" id="btn-all">
                <i class="bi bi-layers"></i> TÜM ÜRÜNLER
            </a>

            @foreach($categories as $main)
                <a href="javascript:void(0)" 
                   onclick="selectMainCategory({{ $main->id }}, this)" 
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center main-item"
                   data-id="{{ $main->id }}">
                    {{ $main->name }}
                    <i class="bi bi-chevron-right text-muted small"></i>
                </a>
            @endforeach
        </div>
    </div>

    <div class="col-md-3 border-end bg-light">
        <h5 class="text-muted border-bottom pb-2 ps-2">Alt Kategori</h5>
        
        <div id="sub-cat-placeholder" class="text-center text-muted mt-5">
            <i class="bi bi-arrow-left"></i><br>Soldan Seçim Yapın
        </div>

        {{-- Her Ana Kategori için gizli bir alt kategori listesi --}}
        @foreach($categories as $main)
            <div id="subs-for-{{ $main->id }}" class="sub-cat-group d-none">
                <div class="list-group list-group-flush">
                    @foreach($main->children as $sub)
                        <a href="javascript:void(0)" 
                           onclick="filterProducts({{ $sub->id }}, this)" 
                           class="list-group-item list-group-item-action list-group-item-light sub-item">
                            {{ $sub->name }}
                        </a>
                    @endforeach
                    
                    @if($main->children->count() == 0)
                        <div class="p-3 text-muted small">Bu kategorinin alt kategorisi yok.</div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <div class="col-md-6">
        <h5 class="text-muted border-bottom pb-2">Ürünler</h5>
        
        <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
            <table class="table table-hover align-middle border">
                <thead class="table-dark sticky-top">
                    <tr>
                        <th>Resim</th>
                        <th>Ürün Adı</th>
                        <th>Fiyat</th>
                        <th>İşlemler</th>
                    </tr>
                </thead>
                <tbody id="product-table-body">
                    @foreach ($products as $product)
                    {{-- SATIRLARA KATEGORİ ID'SİNİ GİZLİYORUZ (DATA-CAT-ID) --}}
                    <tr class="product-row" data-cat-id="{{ $product->category_id }}">
                        <td style="width: 80px;">
                            @if($product->image)
                                <img src="{{ asset($product->image) }}" width="60" class="img-thumbnail">
                            @else
                                <span class="badge bg-secondary">Yok</span>
                            @endif
                        </td>
                        <td>
                            <span class="fw-bold d-block">{{ $product->name }}</span>
                            <small class="text-muted">{{ optional($product->category)->name }}</small>
                        </td>
                        <td class="fw-bold text-success">€{{ $product->price }} </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary" title="Düzenle">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('products.toggleStatus', $product->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn {{ $product->is_active ? 'btn-warning' : 'btn-success' }}" title="Durum">
                                        <i class="bi {{ $product->is_active ? 'bi-eye-slash' : 'bi-eye' }}"></i>
                                    </button>
                                </form>

                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Silmek istediğine emin misin?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger" title="Sil">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            {{-- HİÇ ÜRÜN BULUNAMAZSA --}}
            <div id="no-products-msg" class="alert alert-warning mt-3 d-none">
                Bu kategoride ürün bulunamadı.
            </div>
        </div>
    </div>
</div>

<script>
    function selectMainCategory(mainId, element) {
        // 1. SOL SÜTUN RENGİNİ GÜNCELLE
        document.querySelectorAll('.main-item').forEach(el => el.classList.remove('active'));
        document.getElementById('btn-all').classList.remove('active');
        element.classList.add('active');

        // 2. ORTA SÜTUNU GÜNCELLE (İlgili Alt Kategorileri Göster)
        document.getElementById('sub-cat-placeholder').classList.add('d-none');
        document.querySelectorAll('.sub-cat-group').forEach(el => el.classList.add('d-none'));
        
        const targetSubGroup = document.getElementById('subs-for-' + mainId);
        if(targetSubGroup) targetSubGroup.classList.remove('d-none');

        // 3. SAĞ SÜTUN: Ana kategori seçildiğinde ürünleri şimdilik temizle (veya ana kategoriye bağlıları göster)
        // Kullanıcı bir alt kategori seçene kadar ürünleri gizleyelim ki kafa karışmasın
        document.querySelectorAll('.product-row').forEach(row => row.classList.add('d-none'));
        document.getElementById('no-products-msg').classList.remove('d-none');
        document.getElementById('no-products-msg').innerText = "Lütfen ortadaki listeden bir Alt Kategori seçin.";
    }

    function filterProducts(subId, element) {
        // 1. ORTA SÜTUN RENGİNİ GÜNCELLE
        document.querySelectorAll('.sub-item').forEach(el => el.classList.remove('active', 'bg-primary', 'text-white'));
        element.classList.add('active', 'bg-primary', 'text-white');

        // 2. SAĞ SÜTUN: Sadece bu ID'ye sahip ürünleri göster
        let visibleCount = 0;
        document.querySelectorAll('.product-row').forEach(row => {
            if(row.getAttribute('data-cat-id') == subId) {
                row.classList.remove('d-none');
                visibleCount++;
            } else {
                row.classList.add('d-none');
            }
        });

        // Ürün yok mesajı kontrolü
        const msgBox = document.getElementById('no-products-msg');
        if(visibleCount === 0) {
            msgBox.innerText = "Bu kategoride henüz ürün yok.";
            msgBox.classList.remove('d-none');
        } else {
            msgBox.classList.add('d-none');
        }
    }

    function resetFilters() {
        // Her şeyi sıfırla ve tüm ürünleri göster
        document.querySelectorAll('.main-item').forEach(el => el.classList.remove('active'));
        document.querySelectorAll('.sub-item').forEach(el => el.classList.remove('active', 'bg-primary', 'text-white'));
        document.getElementById('btn-all').classList.add('active');

        document.getElementById('sub-cat-placeholder').classList.remove('d-none');
        document.querySelectorAll('.sub-cat-group').forEach(el => el.classList.add('d-none'));

        document.querySelectorAll('.product-row').forEach(row => row.classList.remove('d-none'));
        document.getElementById('no-products-msg').classList.add('d-none');
    }
</script>

@endsection