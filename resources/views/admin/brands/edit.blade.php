@extends('layout')

@section('content')
<div class="container mt-4">
    <div class="card shadow" style="max-width: 600px; margin: auto;">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">Markayı Düzenle</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('brands.update', $brand->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-bold">Marka Adı</label>
                    <input type="text" name="name" class="form-control" value="{{ $brand->name }}" required>
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="status" id="status" {{ $brand->status ? 'checked' : '' }}>
                    <label class="form-check-label" for="status">Marka Aktif Olsun</label>
                </div>
                <button type="submit" class="btn btn-primary w-100">Güncelle</button>
            </form>
        </div>
    </div>
</div>
@endsection