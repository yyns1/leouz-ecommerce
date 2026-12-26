@extends('layout')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-building"></i> City Management</h2>
    <a href="{{ route('cities.create') }}" class="btn btn-success">
        <i class="bi bi-plus-lg"></i> Add New City
    </a>
</div>



<div class="row mb-3">
    <div class="col-md-4">
        <label class="form-label fw-bold">Filter by Country:</label>
        <select class="form-select" id="countryFilter" onchange="filterByCountry(this.value)">
            <option value="">All Countries</option>
            @foreach($countries as $country)
                <option value="{{ $country->id }}" {{ request('country') == $country->id ? 'selected' : '' }}>
                    {{ $country->name }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i> All Cities</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">Order</th>
                        <th>City Name</th>
                        <th>Country</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" style="width: 150px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cities as $city)
                    <tr>
                        <td>
                            <span class="badge bg-secondary">{{ $city->order }}</span>
                        </td>
                        <td>
                            <strong>{{ $city->name }}</strong>
                        </td>
                        <td>
                            <span class="badge bg-info text-dark">
                                <i class="bi bi-globe me-1"></i>{{ $city->country->name }} ({{ $city->country->code }})
                            </span>
                        </td>
                        <td class="text-center">
                            @if($city->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('cities.edit', $city->id) }}" 
                                   class="btn btn-outline-primary" 
                                   title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('cities.destroy', $city->id) }}" 
                                      method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this city?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox display-4 d-block mb-3"></i>
                            No cities found. <a href="{{ route('cities.create') }}">Add your first city</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function filterByCountry(countryId) {
    if (countryId) {
        window.location.href = '{{ route("cities.index") }}?country=' + countryId;
    } else {
        window.location.href = '{{ route("cities.index") }}';
    }
}
</script>

@endsection




