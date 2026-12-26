@extends('layout') @section('content')

<h2 class="mb-4">Gelen Siparişler</h2>

<table class="table table-bordered table-striped table-hover">
    <thead class="table-dark">
        <tr>
            <th>Sipariş No</th>
            <th>Müşteri</th>
            <th>Toplam Tutar</th>
            <th>Durum</th>
            <th>Tarih</th>
            <th>İşlem</th>
        </tr>
    </thead>
    <tbody>
        @foreach($orders as $order)
        <tr>
            <td>{{ $order->order_no }}</td>
            <td>{{ $order->name }}</td>
            <td>€{{ $order->total_price }} </td>
       <td>
    @if($order->status == 'bekliyor')
        <span class="badge bg-warning text-dark">Bekliyor</span>
    
    {{-- Eski kod: kargolandi -> Yeni kod: kargoda --}}
    @elseif($order->status == 'kargoda') 
        <span class="badge bg-primary">Kargolandı</span>
    
    {{-- Eski kod: tamamlandi -> Yeni kod: teslim_edildi --}}
    @elseif($order->status == 'teslim_edildi')
        <span class="badge bg-success">Tamamlandı</span>
        
    @elseif($order->status == 'iptal')
        <span class="badge bg-danger">İptal Edildi</span>

    @else
        <span class="badge bg-secondary">{{ $order->status }}</span>
    @endif
</td>
            <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
            <td>
                <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-info btn-sm text-white">Detay / Yönet</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection