@extends('frontend_layout')

@section('content')

<div class="container py-5">
    <div class="row">
        <div class="col-md-3">
            <div class="list-group">
                <a href="#" class="list-group-item list-group-item-action active bg-dark border-dark">Hesap Özeti</a>
                <a href="{{ route('profile.edit') }}" class="list-group-item list-group-item-action">Profili Düzenle</a>
               <a href="{{ route('user.orders.index') }}" class="list-group-item list-group-item-action">Siparişlerim</a>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="list-group-item list-group-item-action text-danger">Çıkış Yap</button>
                </form>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card">
                <div class="card-header bg-white">
                    Hesabım
                </div>
                <div class="card-body">
                    <h5 class="card-title">Hoşgeldin, {{ Auth::user()->name }}</h5>
                    <p class="card-text">Buradan hesap bilgilerinizi güncelleyebilir ve geçmiş siparişlerinizi takip edebilirsiniz.</p>
                    
                    <hr>
                    
                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="p-3 border bg-light rounded">
                                <h3>{{ $activeOrders }}</h3>
                                <small>Aktif Sipariş</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 border bg-light rounded">
                                <h3>{{ $totalOrders }}</h3>
                                <small>Toplam Sipariş</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 border bg-light rounded">
                                <h3>{{ Auth::user()->email }}</h3>
                                <small>Kayıtlı E-Posta</small>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('home') }}" class="btn btn-dark">Alışverişe Devam Et</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection