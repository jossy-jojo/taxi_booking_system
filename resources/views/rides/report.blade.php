@extends('layouts.app')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-primary">
            <div class="card-body">
                <h5 class="card-title">Total Rides</h5>
                <p class="display-5">{{ $stats['totalRides'] }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-success">
            <div class="card-body">
                <h5 class="card-title">Completed</h5>
                <p class="display-6">{{ $stats['completed'] }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-warning">
            <div class="card-body">
                <h5 class="card-title">Pending</h5>
                <p class="display-6">{{ $stats['pending'] }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-info">
            <div class="card-body">
                <h5 class="card-title">Assigned</h5>
                <p class="display-6">{{ $stats['assigned'] }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-danger">
            <div class="card-body">
                <h5 class="card-title">Cancelled</h5>
                <p class="display-6">{{ $stats['cancelled'] }}</p>
            </div>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-header">Recent Ride Report</div>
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
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center">No rides available.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
