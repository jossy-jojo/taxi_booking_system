@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Rides</h2>
    <a href="{{ route('rides.create') }}" class="btn btn-primary">Book Ride</a>
</div>
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('rides.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Filter by status</label>
                <select name="status" class="form-select">
                    <option value="">All statuses</option>
                    @foreach(['pending', 'assigned', 'in-progress', 'completed', 'cancelled'] as $status)
                        <option value="{{ $status }}"{{ request('status') === $status ? ' selected' : '' }}>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-secondary">Filter</button>
            </div>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Driver</th>
                        <th>Pickup</th>
                        <th>Destination</th>
                        <th>Fare</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rides as $ride)
                        <tr>
                            <td>{{ $ride->date->format('Y-m-d H:i') }}</td>
                            <td>{{ $ride->customer?->name ?? 'N/A' }}</td>
                            <td>{{ $ride->driver?->name ?? 'Unassigned' }}</td>
                            <td>{{ $ride->pickup }}</td>
                            <td>{{ $ride->destination }}</td>
                            <td>{{ number_format($ride->fare, 2) }}</td>
                            <td>{{ ucfirst($ride->status) }}</td>
                            <td>
                                <a href="{{ route('rides.edit', $ride) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <form action="{{ route('rides.destroy', $ride) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this ride?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center">No rides found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3">{{ $rides->withQueryString()->links() }}</div>
@endsection
