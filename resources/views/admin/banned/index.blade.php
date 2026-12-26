@extends('layout')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-shield-lock-fill"></i> Yasaklı IP Listesi</h5>
        <a href="{{ route('admin.logs.index') }}" class="btn btn-sm btn-light text-danger">Loglara Dön</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>IP Adresi</th>
                    <th>Sebep</th>
                    <th>Yasaklanma Tarihi</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bannedIps as $ban)
                <tr>
                    <td class="fw-bold text-danger">{{ $ban->ip_address }}</td>
                    <td>{{ $ban->reason ?? '-' }}</td>
                    <td>{{ $ban->created_at->format('d.m.Y H:i') }}</td>
                    <td>
                        <form action="{{ route('admin.banned.destroy', $ban->id) }}" method="POST" onsubmit="return confirm('Bu IP engelini kaldırmak istediğinize emin misiniz?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-unlock-fill"></i> Banı Aç
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-4 text-muted">Şu an yasaklı bir IP bulunmuyor.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $bannedIps->links() }}
    </div>
</div>
@endsection