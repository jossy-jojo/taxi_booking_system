@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Book Ride</div>
            <div class="card-body">
                <form method="POST" action="{{ route('rides.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Customer</label>
                        <select name="customer_id" class="form-select" required>
                            <option value="">Select a customer</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}"{{ old('customer_id') == $customer->id ? ' selected' : '' }}>{{ $customer->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Driver (optional)</label>
                        <select name="driver_id" class="form-select">
                            <option value="">No driver assigned</option>
                            @foreach($drivers as $driver)
                                <option value="{{ $driver->id }}"{{ old('driver_id') == $driver->id ? ' selected' : '' }}>{{ $driver->name }} ({{ ucfirst($driver->status) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pickup Location</label>
                        <input type="text" name="pickup" value="{{ old('pickup') }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Destination</label>
                        <input type="text" name="destination" value="{{ old('destination') }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date & Time</label>
                        <input type="datetime-local" name="date" value="{{ old('date') }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fare</label>
                        <input type="number" name="fare" value="{{ old('fare', 0) }}" class="form-control" step="0.01" min="0" required>
                    </div>
                    <button class="btn btn-primary">Book Ride</button>
                    <a href="{{ route('rides.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
