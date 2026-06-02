@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Drivers</h2>
    <a href="{{ route('drivers.create') }}" class="btn btn-primary">Add Driver</a>
</div>
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>License</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($drivers as $driver)
                        <tr>
                            <td>{{ $driver->name }}</td>
                            <td>{{ $driver->phone }}</td>
                            <td>{{ $driver->license_number }}</td>
                            <td>{{ ucfirst($driver->status) }}</td>
                            <td>
                                <a href="{{ route('drivers.edit', $driver) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <form action="{{ route('drivers.destroy', $driver) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this driver?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center">No drivers found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3">{{ $drivers->links() }}</div>
@endsection
