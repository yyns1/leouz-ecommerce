@extends('layout') 

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Slider Yönetimi</h2>
        <a href="{{ route('sliders.create') }}" class="btn btn-success">
            <i class="bi bi-plus-lg"></i> Yeni Slider Ekle
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 150px;">Resim</th>
                        <th>Konum</th> {{-- YENİ SÜTUN --}}
                        <th>Başlık (Title)</th>
                        <th>Bağlantı/Kategori</th>
                        <th>İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sliders as $slider)
                    <tr>
                        <td>
                            <img src="{{ asset($slider->image) }}" style="height: 60px; width: 100px; object-fit: cover; border-radius: 5px; border: 1px solid #ddd;">
                        </td>
                        
                        {{-- KONUM BİLGİSİ (RENKLİ ROZET) --}}
                        <td>
                            @if($slider->position == 'main')
                                <span class="badge bg-primary">Ana Slider (Üst)</span>
                            @else
                                <span class="badge bg-warning text-dark">Alt Slider (Footer)</span>
                            @endif
                        </td>

                        <td>
                            <strong>{{ $slider->title ?? '-' }}</strong><br>
                            <small class="text-muted">{{ $slider->subtitle ?? '' }}</small>
                        </td>

                        {{-- BAĞLANTI BİLGİSİ --}}
                        <td>
                            @if($slider->category)
                                <span class="badge bg-info text-dark">Kategori: {{ $slider->category->name }}</span>
                            @elseif($slider->link)
                                <small class="text-muted">Link: {{ Str::limit($slider->link, 20) }}</small>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        <td>
                            <form action="{{ route('sliders.destroy', $slider->id) }}" method="POST" onsubmit="return confirm('Silmek istediğine emin misin?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i> Sil
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection