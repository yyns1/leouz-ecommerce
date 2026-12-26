@extends('layout')

@section('content')
<div class="container mt-4">
    <div class="card shadow" style="max-width: 600px; margin: auto;">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">Yeni Marka Ekle</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('brands.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">Marka Adı</label>
                    <input type="text" name="name" class="form-control" placeholder="Örn: Nike, Zara, Apple" required>
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="status" id="status" checked>
                    <label class="form-check-label" for="status">Marka Aktif Olsun</label>
                </div>
                <button type="submit" class="btn btn-success w-100">Kaydet</button>
            </form>
        </div>
    </div>
</div>
@endsection