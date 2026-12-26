@extends('layout')

@section('content')

<h2>Kategoriyi Düzenle</h2>

<form action="{{ route('categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
    
    @csrf
    @method('PUT')

{{-- ANA KATEGORİ SEÇİMİ --}}
    <div class="mb-3">
        <label class="form-label">Ana Kategori (Opsiyonel)</label>
        <select name="parent_id" class="form-select">
            <option value="">-- Bu Kendisi Bir Ana Kategori Olsun --</option>
            
            @foreach($mainCategories as $main)
                {{-- Eğer mevcut parent_id bu kategoriye eşitse 'selected' yap --}}
                <option value="{{ $main->id }}" {{ $category->parent_id == $main->id ? 'selected' : '' }}>
                    {{ $main->name }}
                </option>
            @endforeach
            
        </select>
        <small class="text-muted">Bu kategoriyi başka bir kategorinin altına taşımak istersen buradan seç. </small>
    </div>
    {{-- BİTİŞ --}}

    <div class="mb-3">
        <label>Kategori Adı</label>
        <input type="text" name="name" class="form-control" value="{{ $category->name }}" required>
    </div>

    <div class="mb-3">
        <label>Mevcut Görsel</label><br>
        @if($category->image)
            <img src="{{ asset($category->image) }}" width="100" class="mb-2">
        @endif
        <input type="file" name="image" class="form-control">
    </div>
    <div class="mb-3">
    <label for="banner_image" class="form-label">Banner Görseli (Shop Sayfası İçin)</label>
    <input type="file" class="form-control" id="banner_image" name="banner_image" accept="image/*">
    <small class="text-muted">Kategori banner görseli (1920x300px önerilir)</small>
    @if(isset($category) && $category->banner_image)
        <div class="mt-2">
            <img src="{{ asset($category->banner_image) }}" alt="Banner" style="max-height: 100px;">
        </div>
    @endif
</div>
<div class="mb-3 form-check">
    <input type="checkbox" class="form-check-input" name="show_in_menu" id="showInMenu" value="1" {{ $category->show_in_menu ? 'checked' : '' }}>
    <label class="form-check-label fw-bold" for="showInMenu">Collection Menüsünde Göster</label>
</div>
    <button type="submit" class="btn btn-primary">Güncelle</button>
</form>

@endsection