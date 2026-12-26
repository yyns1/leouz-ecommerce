@extends('layout')

@section('content')

<h2 class="mb-4">Yeni İndirim Kuponu Oluştur</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('coupons.store') }}" method="POST">
    @csrf

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="fw-bold">Kupon Kodu:</label>
            <input type="text" name="code" class="form-control form-control-lg text-uppercase" placeholder="Örn: YAZ2025" required>
            <small class="text-muted">Türkçe karakter ve boşluk kullanmamaya çalışın.</small>
        </div>

        <div class="col-md-6 mb-3">
            <label class="fw-bold">İndirim Türü:</label>
            <select name="type" class="form-select form-select-lg">
                <option value="percent">Yüzde İndirim (%)</option>
                <option value="fixed">Sabit Tutar İndirimi (TL)</option>
            </select>
        </div>

        <div class="col-md-6 mb-3">
            <label class="fw-bold">İndirim Miktarı:</label>
            <input type="number" name="value" step="0.01" class="form-control" placeholder="Örn: 10" required>
            <small class="text-muted">Yüzde ise %10, Sabit ise 10 TL olarak işlenir.</small>
        </div>

        <div class="col-md-6 mb-3">
            <label class="fw-bold">Kullanım Limiti (Opsiyonel):</label>
            <input type="number" name="usage_limit" class="form-control" placeholder="Örn: 100">
            <small class="text-muted">Boş bırakırsanız sınırsız olur. Sayı yazarsanız (örn: 10) o kadar kişi kullanabilir.</small>
        </div>

        <div class="col-md-6 mb-3">
            <label class="fw-bold">Son Kullanma Tarihi:</label>
            <input type="date" name="expiry_date" class="form-control">
        </div>

        <div class="col-md-6 mb-3 d-flex align-items-center">
            <div class="form-check form-switch mt-4">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="activeCheck" checked style="width: 3em; height: 1.5em;">
                <label class="form-check-label ms-2 mt-1 fw-bold" for="activeCheck">Kupon Aktif</label>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-success btn-lg mt-3">Kuponu Oluştur</button>
    <a href="{{ route('coupons.index') }}" class="btn btn-secondary btn-lg mt-3">İptal</a>

</form>

@endsection