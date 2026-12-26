@extends('layout')

@section('content')

<h2>Yeni Kategori Ekle</h2>

<form action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data">
    
    <div class="mb-3">
    <label class="form-label">Ana Kategori (Opsiyonel)</label>
    <select name="parent_id" class="form-select">
        <option value="">-- Bu Kendisi Bir Ana Kategori Olsun --</option>
        
        @foreach($mainCategories as $main)
            <option value="{{ $main->id }}">{{ $main->name }}</option>
        @endforeach
        
    </select>
    <small class="text-muted">Eğer Pantolon gibi bir alt kategori ekliyorsan, buradan "Erkek" gibi bir üst kategori seç. Not: Ana Kategori olusturacaksan görsel yükleme!!</small>
</div>
    @csrf 
    <div class="mb-3">
        <label>Kategori Adı:</label>
        <input type="text" name="name" class="form-control" required placeholder="Örn: Pantolon">
    </div>

    <div class="mb-3">
    <label class="form-label">Kategori Görseli</label>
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
    <input type="checkbox" class="form-check-input" name="show_in_menu" id="showInMenu" value="1">
    <label class="form-check-label fw-bold" for="showInMenu">Collection Menüsünde Göster</label>
    <small class="d-block text-muted">İşaretlerseniz üst menüde ürünleriyle birlikte listelenir.</small>
</div>
    <button type="submit" class="btn btn-success">Kaydet</button>
    <a href="{{ route('categories.index') }}" class="btn btn-secondary">İptal</a>
</form>

@endsection