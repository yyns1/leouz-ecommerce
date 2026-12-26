@extends('layout')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-pencil"></i> Edit Country</h2>
    <a href="{{ route('countries.index') }}" class="btn btn-secondary">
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
        <h5 class="mb-0">Country Information</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('countries.update', $country->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Country Name <span class="text-danger">*</span></label>
                    <input type="text" 
                           name="name" 
                           class="form-control" 
                           value="{{ old('name', $country->name) }}" 
                           placeholder="e.g., Turkey, Belgium, United States"
                           required>
                    <small class="text-muted">Full name of the country</small>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Country Code <span class="text-danger">*</span></label>
                    <input type="text" 
                           name="code" 
                           class="form-control text-uppercase" 
                           value="{{ old('code', $country->code) }}" 
                           placeholder="e.g., TR, BE, US"
                           maxlength="2"
                           style="text-transform: uppercase;"
                           required>
                    <small class="text-muted">ISO 2-letter country code</small>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Phone Code</label>
                    <input type="text" 
                           name="phone_code" 
                           class="form-control" 
                           value="{{ old('phone_code', $country->phone_code) }}" 
                           placeholder="e.g., +90, +32, +1"
                           maxlength="10">
                    <small class="text-muted">International phone code (e.g., +90 for Turkey)</small>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Display Order</label>
                    <input type="number" 
                           name="order" 
                           class="form-control" 
                           value="{{ old('order', $country->order) }}" 
                           min="0">
                    <small class="text-muted">Lower numbers appear first</small>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="form-check form-switch mt-4">
                        <input class="form-check-input" 
                               type="checkbox" 
                               name="is_active" 
                               id="is_active" 
                               value="1"
                               {{ old('is_active', $country->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold" for="is_active">
                            Active (Available for shipping)
                        </label>
                        <br>
                        <small class="text-muted">Inactive countries won't appear in checkout</small>
                    </div>
                </div>
            </div>

            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i>
                <strong>Note:</strong> This country has <strong>{{ $country->allCities->count() }}</strong> cities. 
                @if($country->allCities->count() > 0)
                    <a href="{{ route('cities.index') }}?country={{ $country->id }}" class="alert-link">View cities</a>
                @endif
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('countries.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-lg"></i> Update Country
                </button>
            </div>
        </form>
    </div>
</div>

@endsection



