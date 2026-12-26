@extends('layout')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Kupon Yönetimi</h2>
    <a href="{{ route('coupons.create') }}" class="btn btn-primary">+ Yeni Kupon Ekle</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0 align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Kod</th>
                    <th>İndirim</th>
                    <th>Kullanım / Limit</th>
                    <th>Son Tarih</th>
                    <th>Durum</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
                @foreach($coupons as $coupon)
                <tr>
                    <td>
                        <span class="fw-bold text-primary">{{ $coupon->code }}</span>
                    </td>
                    <td>
                        @if($coupon->type == 'percent')
                            <span class="badge bg-info text-dark">%{{ intval($coupon->value) }}</span>
                        @else
                            <span class="badge bg-success">€{{ intval($coupon->value) }} </span>
                        @endif
                    </td>
                    <td>
                        {{ $coupon->used_count }} / 
                        {{ $coupon->usage_limit ? $coupon->usage_limit : '∞' }}
                    </td>
                    <td>
                        {{ $coupon->expiry_date ? \Carbon\Carbon::parse($coupon->expiry_date)->format('d.m.Y') : 'Süresiz' }}
                    </td>
                    <td>
                        @if(!$coupon->is_active)
                            <span class="badge bg-danger">Pasif</span>
                        @elseif($coupon->expiry_date && \Carbon\Carbon::now()->gt($coupon->expiry_date))
                            <span class="badge bg-secondary">Süresi Doldu</span>
                        @elseif($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit)
                            <span class="badge bg-dark">Tükendi</span>
                        @else
                            <span class="badge bg-success">Aktif</span>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('coupons.destroy', $coupon->id) }}" method="POST" onsubmit="return confirm('Bu kuponu silmek istediğine emin misin?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Sil</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection