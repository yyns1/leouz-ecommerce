@extends('layout')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-pencil"></i> Edit City</h2>
    <a href="{{ route('cities.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to List
    </a>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card shadow-sm">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0">City Information</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('cities.update', $city->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Country <span class="text-danger">*</span></label>
                    <select name="country_id" class="form-select" required>
                        <option value="">-- Select Country --</option>
                        @foreach($countries as $country)
                            <option value="{{ $country->id }}" 
                                    {{ old('country_id', $city->country_id) == $country->id ? 'selected' : '' }}>
                                {{ $country->name }} ({{ $country->code }})
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Select the country this city belongs to</small>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">City Name <span class="text-danger">*</span></label>
                    <input type="text" 
                           name="name" 
                           class="form-control" 
                           value="{{ old('name', $city->name) }}" 
                           placeholder="e.g., Istanbul, Brussels, New York"
                           required>
                    <small class="text-muted">Name of the city</small>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Display Order</label>
                    <input type="number" 
                           name="order" 
                           class="form-control" 
                           value="{{ old('order', $city->order) }}" 
                           min="0">
                    <small class="text-muted">Lower numbers appear first</small>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="form-check form-switch mt-4">
                        <input class="form-check-input" 
                               type="checkbox" 
                               name="is_active" 
                               id="is_active" 
                               value="1"
                               {{ old('is_active', $city->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold" for="is_active">
                            Active (Available for shipping)
                        </label>
                        <br>
                        <small class="text-muted">Inactive cities won't appear in checkout</small>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('cities.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-lg"></i> Update City
                </button>
            </div>
        </form>
    </div>
</div>

@endsection




