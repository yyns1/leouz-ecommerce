@extends('layout')

@section('content')

<div class="card shadow-sm">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-activity"></i> Sistem Logları (Hareket Dökümü)</h5>
        <span class="badge bg-secondary">{{ $activities->total() }} Kayıt</span>
    </div>
    <div class="card-header bg-white p-3">
        <form action="{{ route('admin.logs.index') }}" method="GET">
            <div class="row g-2 align-items-center">
                {{-- Başlık --}}
                <div class="col-md-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-activity"></i> Log Kayıtları</h5>
                </div>

                {{-- Olay Filtresi --}}
                <div class="col-md-3">
                    <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">📋 Tüm İşlemler</option>
                        
                        <optgroup label="Veri Tabanı İşlemleri">
                            <option value="created" {{ request('type') == 'created' ? 'selected' : '' }}>✨ Yeni Kayıt (Created)</option>
                            <option value="updated" {{ request('type') == 'updated' ? 'selected' : '' }}>📝 Güncelleme (Updated)</option>
                            <option value="deleted" {{ request('type') == 'deleted' ? 'selected' : '' }}>🗑️ Silme (Deleted)</option>
                        </optgroup>

                        <optgroup label="Oturum & Güvenlik">
                            <option value="giris_yapti" {{ request('type') == 'giris_yapti' ? 'selected' : '' }}>🔑 Giriş Yaptı</option>
                            <option value="cikis_yapti" {{ request('type') == 'cikis_yapti' ? 'selected' : '' }}>🚪 Çıkış Yaptı</option>
                            <option value="hatali_giris_denemesi" {{ request('type') == 'hatali_giris_denemesi' ? 'selected' : '' }}>⚠️ Hatalı Giriş</option>
                            <option value="sifre_sifirlama_istegi" {{ request('type') == 'sifre_sifirlama_istegi' ? 'selected' : '' }}>📧 Şifre Sıfırlama İsteği</option>
                        </optgroup>

                        <optgroup label="Tehdit & Ban Yönetimi">
                            <option value="ip_manuel_banlandi" {{ request('type') == 'ip_manuel_banlandi' ? 'selected' : '' }}>🚫 IP Banlandı (Manuel)</option>
                            <option value="ip_otomatik_banlandi" {{ request('type') == 'ip_otomatik_banlandi' ? 'selected' : '' }}>🤖 IP Banlandı (Otomatik)</option>
                            <option value="ip_bani_kaldirildi" {{ request('type') == 'ip_bani_kaldirildi' ? 'selected' : '' }}>🔓 Ban Kaldırıldı</option>
                            <option value="404_tarama_tespit" {{ request('type') == '404_tarama_tespit' ? 'selected' : '' }}>👻 404 Tarama Tespiti</option>
                        </optgroup>

                        <optgroup label="Müşteri Hareketleri">
                            <option value="sepete_ekledi" {{ request('type') == 'sepete_ekledi' ? 'selected' : '' }}>🛒 Sepete Ekleme</option>
                            <option value="favoriye_aldi" {{ request('type') == 'favoriye_aldi' ? 'selected' : '' }}>❤️ Favoriye Alma</option>
                            <option value="favoriden_cikardi" {{ request('type') == 'favoriden_cikardi' ? 'selected' : '' }}>💔 Favoriden Çıkarma</option>
                        </optgroup>
                    </select>
                </div>
                {{-- İsim Arama --}}
                <div class="col-md-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Kullanıcı Adı veya E-mail..." value="{{ request('search') }}">
                        <button class="btn btn-dark" type="submit">Ara</button>
                    </div>
                </div>

                {{-- Sıfırla Butonu --}}
                <div class="col-md-2 text-end">
                    <a href="{{ route('admin.logs.index') }}" class="btn btn-sm btn-outline-secondary">Filtreyi Temizle</a>
                </div>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover table-striped mb-0 text-sm">
            <thead class="bg-light">
                <tr>
                    <th>Kim Yaptı? (User)</th>
                    <th>Ne Yaptı? (Olay)</th>
                    <th>Neyin Üzerinde? (Konu)</th>
                    <th>Detaylar</th>
                    <th>Tarih</th>
                </tr>
            </thead>
            <tbody>
                @forelse($activities as $log)
                <tr>
                    {{-- 1. KİM YAPTI? --}}
                   <td>
                        @if($log->causer)
                            {{-- Linki kaldırdık, artık hata vermez --}}
                            <span class="fw-bold text-dark">
                                {{ $log->causer->name }}
                            </span>
                            <div class="text-muted small">{{ $log->causer->email }}</div>
                        @else
                            <span class="badge bg-secondary">Sistem / Anonim</span>
                        @endif
                    </td>

                    {{-- 2. NE YAPTI? (RENKLENDİRME KISMI) --}}
                    <td>
                        @if($log->description == 'created')
                            <span class="badge bg-success">Oluşturdu</span>
                        @elseif($log->description == 'updated')
                            <span class="badge bg-primary">Güncelledi</span>
                        @elseif($log->description == 'deleted')
                            <span class="badge bg-danger">Sildi</span>
                        
                        {{-- YENİ EKLENEN GİRİŞ/ÇIKIŞ RENKLERİ --}}
                        @elseif($log->description == 'giris_yapti')
                            <span class="badge bg-success text-white">
                                <i class="bi bi-box-arrow-in-right"></i> Giriş Yaptı
                            </span>
                        @elseif($log->description == 'cikis_yapti')
                            <span class="badge bg-danger text-white">
                                <i class="bi bi-box-arrow-left"></i> Çıkış Yaptı
                            </span>
                        @elseif($log->description == 'hatali_giris_denemesi')
                            <span class="badge bg-warning text-dark">
                                <i class="bi bi-shield-exclamation"></i> Hatalı Giriş
                            </span>
                        
                        {{-- DİĞERLERİ --}}
                        @elseif($log->description == 'sepete_ekledi')
                            <span class="badge bg-warning text-dark">Sepete Attı</span>
                        @elseif($log->description == 'siparis_olusturdu')
                            <span class="badge bg-info text-dark">Sipariş Verdi</span>
                        @elseif($log->description == 'favoriye_aldi')
                            <span class="badge bg-danger"><i class="bi bi-heart-fill"></i> Beğendi</span>
                        @else
                            <span class="badge bg-secondary">{{ $log->description }}</span>
                        @endif
                    </td>

                    {{-- 3. NEYİN ÜZERİNDE? --}}
                    <td>
                        @if($log->subject)
                            <span class="fw-bold">{{ class_basename($log->subject_type) }}:</span> 
                            {{ $log->subject->name ?? $log->subject->title ?? '#'.$log->subject->id }}
                        @else
                            <span class="text-muted text-decoration-line-through">Silinmiş Kayıt</span>
                        @endif
                    </td>

                    {{-- 4. DETAYLAR (ESKİ/YENİ DEĞERLER) --}}
                    <td style="max-width: 300px; font-size: 12px;">
                        @if($log->properties->count() > 0)
                            <div style="max-height: 80px; overflow-y: auto;">
                                @foreach($log->properties as $key => $value)
                                    @if(is_array($value))
                                        <strong>{{ $key }}:</strong> {{ json_encode($value) }}<br>
                                    @else
                                        <strong>{{ $key }}:</strong> {{ $value }}<br>
                                    @endif
                                @endforeach
                            </div>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                        {{-- --- YENİ EKLENEN BAN BUTONU --- --}}
                        @if(isset($log->properties['ip']))
                            <div class="mt-2 pt-2 border-top">
                                <form action="{{ route('admin.banned.store') }}" method="POST" onsubmit="return confirm('{{ $log->properties['ip'] }} adresini yasaklamak istediğinize emin misiniz?');">
                                    @csrf
                                    <input type="hidden" name="ip_address" value="{{ $log->properties['ip'] }}">
                                    <button type="submit" class="btn btn-danger btn-sm py-0" style="font-size: 11px;">
                                        <i class="bi bi-shield-x"></i> IP Banla
                                    </button>
                                </form>
                            </div>
                        @endif
                        {{-- -------------------------------- --}}
                    </td>

                    
                    {{-- 5. TARİH --}}
                    <td>
                        {{ $log->created_at->format('d.m.Y H:i') }}
                        <div class="text-muted small">{{ $log->created_at->diffForHumans() }}</div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4">Henüz kayıtlı bir işlem yok.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $activities->links() }}
    </div>
</div>
@endsection