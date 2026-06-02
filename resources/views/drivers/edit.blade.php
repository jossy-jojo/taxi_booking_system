@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Edit Driver</div>
            <div class="card-body">
                <form method="POST" action="{{ route('drivers.update', $driver) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" value="{{ old('name', $driver->name) }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $driver->phone) }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">License Number</label>
                        <input type="text" name="license_number" value="{{ old('license_number', $driver->license_number) }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="available"{{ old('status', $driver->status) === 'available' ? ' selected' : '' }}>Available</option>
                            <option value="on-duty"{{ old('status', $driver->status) === 'on-duty' ? ' selected' : '' }}>On Duty</option>
                            <option value="unavailable"{{ old('status', $driver->status) === 'unavailable' ? ' selected' : '' }}>Unavailable</option>
                        </select>
                    </div>
                    <button class="btn btn-primary">Update Driver</button>
                    <a href="{{ route('drivers.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
