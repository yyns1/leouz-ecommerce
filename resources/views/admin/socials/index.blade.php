@extends('layout') @section('content')
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Sosyal Medya Yönetimi</h4>
            <small>Sadece aktif ettikleriniz sitede görünür.</small>
        </div>
        <div class="card-body">
            
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('admin.socials.update') }}" method="POST">
                @csrf
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle border">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" width="80">İkon</th>
                                <th width="200">Platform</th>
                                <th>Profil Linki (URL)</th>
                                <th class="text-center" width="150">Durum</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($socials as $social)
                            <tr>
                                <td class="text-center fs-4">
                                    <i class="{{ $social->icon_class }}"></i>
                                </td>
                                
                                <td class="fw-bold text-uppercase">{{ $social->name }}</td>
                                
                                <td>
                                    <input type="text" 
                                           name="socials[{{ $social->id }}][url]" 
                                           class="form-control" 
                                           value="{{ $social->url }}" 
                                           placeholder="https://...">
                                </td>
                                
                                <td class="text-center">
                                    <div class="form-check form-switch d-flex justify-content-center">
                                        <input class="form-check-input" type="checkbox" 
                                               name="socials[{{ $social->id }}][status]" 
                                               value="1" 
                                               style="width: 50px; height: 25px; cursor: pointer;"
                                               {{ $social->status ? 'checked' : '' }}>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-grid gap-2 mt-3">
                    <button type="submit" class="btn btn-success btn-lg">AYARLARI KAYDET</button>
                </div>

            </form>
        </div>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
@endsection