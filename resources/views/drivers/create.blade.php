@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Add Driver</div>
            <div class="card-body">
                <form method="POST" action="{{ route('drivers.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">License Number</label>
                        <input type="text" name="license_number" value="{{ old('license_number') }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="available"{{ old('status') === 'available' ? ' selected' : '' }}>Available</option>
                            <option value="on-duty"{{ old('status') === 'on-duty' ? ' selected' : '' }}>On Duty</option>
                            <option value="unavailable"{{ old('status') === 'unavailable' ? ' selected' : '' }}>Unavailable</option>
                        </select>
                    </div>
                    <button class="btn btn-primary">Save Driver</button>
                    <a href="{{ route('drivers.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
