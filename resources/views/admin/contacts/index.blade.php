@extends('layout')

@section('content')

<div class="container-fluid py-4"> {{-- Kaymayı düzeltmek için container ekledim --}}
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark"><i class="bi bi-envelope-fill me-2"></i> Gelen Mesajlar</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow border-0">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Gönderen</th>
                        <th>Konu</th>
                        <th>Tarih</th>
                        <th class="text-end pe-4">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($messages as $msg)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark">{{ $msg->name }}</div>
                            <div class="text-muted small">{{ $msg->email }}</div>
                            @if($msg->phone) <div class="text-muted small"><i class="bi bi-phone"></i> {{ $msg->phone }}</div> @endif
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $msg->subject }}</span>
                        </td>
                        <td class="text-muted small">
                            {{ $msg->created_at->diffForHumans() }}
                        </td>
                        <td class="text-end pe-4">
                            {{-- OKU BUTONU (MODAL AÇAR) --}}
                            <button type="button" class="btn btn-primary btn-sm me-1" data-bs-toggle="modal" data-bs-target="#readModal{{ $msg->id }}">
                                <i class="bi bi-eye"></i> Oku
                            </button>

                            {{-- SİLME BUTONU --}}
                            <form action="{{ route('contacts.destroy', $msg->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Mesajı silmek istediğine emin misin?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>

                    {{-- --- MESAJ DETAY PENCERESİ (MODAL) --- --}}
                    <div class="modal fade" id="readModal{{ $msg->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header bg-light">
                                    <h5 class="modal-title fw-bold">Mesaj Detayı</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <small class="text-uppercase text-muted fw-bold">Gönderen</small>
                                            <p class="mb-0 fw-bold">{{ $msg->name }}</p>
                                            <p class="text-muted">{{ $msg->email }}</p>
                                        </div>
                                        <div class="col-md-6 text-md-end">
                                            <small class="text-uppercase text-muted fw-bold">Tarih</small>
                                            <p>{{ $msg->created_at->format('d.m.Y H:i') }}</p>
                                            <p class="small text-muted">IP: {{ $msg->ip_address }}</p>
                                        </div>
                                    </div>
                                    
                                    <hr class="text-muted">
                                    
                                    <div class="mb-2">
                                        <small class="text-uppercase text-muted fw-bold">Konu</small>
                                        <p class="fw-bold">{{ $msg->subject }}</p>
                                    </div>

                                    <div class="bg-light p-3 rounded border">
                                        {{ $msg->message }}
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <a href="mailto:{{ $msg->email }}" class="btn btn-dark"><i class="bi bi-reply-fill"></i> Yanıtla</a>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kapat</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- MODAL BİTİŞ --}}

                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">Henüz mesaj yok.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">
            {{ $messages->links() }}
        </div>
    </div>
</div>
@endsection