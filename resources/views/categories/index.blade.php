@extends('layout') {{-- Senin layout dosyanın adı neyse onu yaz --}}

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Kategori Yönetimi</h2>
    <a href="{{ route('categories.create') }}" class="btn btn-success">
        <i class="bi bi-plus-lg"></i> Yeni Kategori Ekle
    </a>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="m-0"><i class="bi bi-list-ul me-2"></i> Ana Kategoriler</h5>
            </div>
            <div class="list-group list-group-flush" id="mainCategoryList">
                @foreach($categories as $category)
                    <a href="javascript:void(0)" 
                       onclick="showSubCategories({{ $category->id }}, this)" 
                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center main-cat-item"
                       data-id="{{ $category->id }}">
                        
                        <div class="fw-bold">
                            @if($category->image)
                                <img src="{{ asset($category->image) }}" class="rounded-circle me-2" style="width: 30px; height: 30px; object-fit: cover;">
                            @endif
                            {{ $category->name }}
                            <span class="badge bg-secondary rounded-pill ms-1">{{ $category->children->count() }}</span>
                        </div>
                        
                        {{-- Ana Kategori İşlemleri (Küçük butonlar) --}}
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-outline-primary border-0" title="Düzenle"><i class="bi bi-pencil"></i></a>
                            <a href="{{ route('categories.toggle', $category->id) }}" 
   class="btn btn-sm {{ $category->is_active ? 'btn-success' : 'btn-secondary' }}"
   title="{{ $category->is_active ? 'Yayından Kaldır' : 'Yayına Al' }}">
    
   <i class="bi {{ $category->is_active ? 'bi-eye' : 'bi-eye-slash' }}"></i>
   
   {{ $category->is_active ? 'Aktif' : 'Pasif' }}
</a>
                            
                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bu ana kategoriyi ve içindeki her şeyi silmek istediğine emin misin?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger border-0" title="Sil"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm" style="min-height: 400px;">
            <div class="card-body">
                
                {{-- Başlangıçta görünecek mesaj --}}
                <div id="empty-state" class="text-center text-muted py-5">
                    <i class="bi bi-arrow-left-circle display-4"></i>
                    <p class="mt-3 fs-5">Alt kategorilerini görmek için soldan bir Ana Kategori seçin.</p>
                </div>

                {{-- Her Ana Kategori için gizli bir kutu oluşturuyoruz --}}
                @foreach($categories as $parent)
                    <div id="sub-list-{{ $parent->id }}" class="sub-category-container d-none">
                        
                        <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                            <h4 class="text-primary">{{ $parent->name }} <small class="text-muted fs-6">alt kategorileri</small></h4>
                            <a href="{{ route('categories.create') }}" class="btn btn-sm btn-outline-success">
                                + Bu Gruba Ekle
                            </a>
                        </div>

                        @if($parent->children->count() > 0)
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Görsel</th>
                                        <th>Alt Kategori Adı</th>
                                        <th>Menüde Göster</th>
                                        <th class="text-end">İşlemler</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($parent->children as $child)
                                    <tr>
                                        <td>
                                            @if($child->image)
                                                <img src="{{ asset($child->image) }}" class="rounded" style="width: 40px; height: 40px; object-fit: cover;">
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="fw-bold">{{ $child->name }}</td>
                                        <td>
                                            @if($child->show_in_menu)
                                                <span class="badge bg-success">Evet</span>
                                            @else
                                                <span class="badge bg-secondary">Hayır</span>
                                            @endif
                                        </td>
                                       <td class="text-end">
    {{-- Düzenle Butonu --}}
    <a href="{{ route('categories.edit', $child->id) }}" class="btn btn-sm btn-primary" title="Düzenle"><i class="bi bi-pencil"></i></a>

    {{-- YENİ EKLENEN: Aktif/Pasif Butonu --}}
    <a href="{{ route('categories.toggle', $child->id) }}" 
       class="btn btn-sm {{ $child->is_active ? 'btn-success' : 'btn-secondary' }}"
       title="{{ $child->is_active ? 'Yayından Kaldır' : 'Yayına Al' }}">
       <i class="bi {{ $child->is_active ? 'bi-eye' : 'bi-eye-slash' }}"></i>
    </a>
    
    {{-- Silme Butonu --}}
    <form action="{{ route('categories.destroy', $child->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Silmek istediğine emin misin?');">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-sm btn-danger" title="Sil"><i class="bi bi-trash"></i></button>
    </form>
</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="alert alert-warning">
                                <i class="bi bi-info-circle"></i> Bu ana kategoriye ait henüz alt kategori yok.
                            </div>
                        @endif
                    </div>
                @endforeach

            </div>
        </div>
    </div>
</div>

{{-- Tıklama Mantığı için Basit JavaScript --}}
<script>
    function showSubCategories(parentId, element) {
        // 1. Tüm sağ taraf kutularını gizle
        document.querySelectorAll('.sub-category-container').forEach(el => el.classList.add('d-none'));
        document.getElementById('empty-state').classList.add('d-none');

        // 2. Tıklanan ID'ye ait kutuyu göster
        const targetDiv = document.getElementById('sub-list-' + parentId);
        if(targetDiv) {
            targetDiv.classList.remove('d-none');
        }

        // 3. Sol menüdeki aktiflik rengini değiştir
        document.querySelectorAll('.main-cat-item').forEach(el => el.classList.remove('active', 'bg-primary', 'text-white'));
        
        // Tıklanan öğeyi mavi yap
        element.classList.add('active', 'bg-primary', 'text-white');
        
        // İçindeki butonların rengini düzelt (Mavi üstünde mavi buton görünmez diye beyaza çeviriyoruz)
        element.querySelectorAll('.btn-outline-primary').forEach(btn => {
            btn.classList.remove('btn-outline-primary');
            btn.classList.add('btn-light', 'text-primary');
        });
        element.querySelectorAll('.btn-outline-danger').forEach(btn => {
            btn.classList.remove('btn-outline-danger');
            btn.classList.add('btn-light', 'text-danger');
        });
    }
</script>

@endsection