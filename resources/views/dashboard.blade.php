@extends('layouts.app')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-success">
            <div class="card-body">
                <h5 class="card-title">Drivers</h5>
                <p class="card-text display-6">{{ $driverCount }}</p>
                <a href="{{ route('drivers.index') }}" class="btn btn-outline-success">Manage drivers</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-info">
            <div class="card-body">
                <h5 class="card-title">Customers</h5>
                <p class="card-text display-6">{{ $customerCount }}</p>
                <a href="{{ route('customers.index') }}" class="btn btn-outline-info">Manage customers</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-primary">
            <div class="card-body">
                <h5 class="card-title">Rides</h5>
                <p class="card-text display-6">{{ $rideCount }}</p>
                <a href="{{ route('rides.index') }}" class="btn btn-outline-primary">View rides</a>
            </div>
        </div>
    </div>
</div>

@if($lastDashboardVisit)
    <div class="alert alert-info">
        Your previous dashboard visit was <strong>{{ $lastDashboardVisit }}</strong>.
    </div>
@endif

@if($lastLoginCookie)
    <div class="alert alert-secondary">
        Your last successful login was <strong>{{ $lastLoginCookie }}</strong>.
    </div>
@endif

@if($dashboardVisitCookie)
    <div class="alert alert-warning">
        Cookie saved from your previous visit: <strong>{{ $dashboardVisitCookie }}</strong>.
    </div>
@endif

<div class="card mt-4">
    <div class="card-header">Recent rides</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Driver</th>
                        <th>Pickup</th>
                        <th>Destination</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentRides as $ride)
                        <tr>
                            <td>{{ $ride->date->format('Y-m-d H:i') }}</td>
                            <td>{{ $ride->customer?->name ?? 'N/A' }}</td>
                            <td>{{ $ride->driver?->name ?? 'Unassigned' }}</td>
                            <td>{{ $ride->pickup }}</td>
                            <td>{{ $ride->destination }}</td>
                            <td>{{ ucfirst($ride->status) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">No rides yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
