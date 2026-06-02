<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Driver;
use App\Models\Ride;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;

class RideController extends Controller
{
    public function index(Request $request)
    {
        $query = Ride::with(['customer', 'driver'])->orderBy('date', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return view('rides.index', [
            'rides' => $query->paginate(10),
            'statuses' => Ride::select('status')->distinct()->pluck('status'),
        ]);
    }

    public function create()
    {
        return view('rides.create', [
            'customers' => Customer::orderBy('name')->get(),
            'drivers' => Driver::whereIn('status', ['available', 'on-duty'])->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->only(['customer_id', 'driver_id', 'pickup', 'destination', 'date', 'fare']);
        $data['status'] = $request->filled('driver_id') ? 'assigned' : 'pending';

        $validator = Validator::make($data, [
            'customer_id' => ['required', 'exists:customers,id'],
            'driver_id' => ['nullable', 'exists:drivers,id'],
            'pickup' => ['required', 'string', 'max:255'],
            'destination' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'fare' => ['required', 'numeric', 'min:0'],
        ]);

        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator)->withInput();
        }

        Ride::create($data);

        return redirect()->route('rides.index')->with('success', 'Ride booked successfully.');
    }

    public function edit(Ride $ride)
    {
        return view('rides.edit', [
            'ride' => $ride,
            'customers' => Customer::orderBy('name')->get(),
            'drivers' => Driver::orderBy('name')->get(),
            'statuses' => ['pending', 'assigned', 'in-progress', 'completed', 'cancelled'],
        ]);
    }

    public function update(Request $request, Ride $ride)
    {
        $data = $request->only(['customer_id', 'driver_id', 'pickup', 'destination', 'date', 'status', 'fare']);

        $validator = Validator::make($data, [
            'customer_id' => ['required', 'exists:customers,id'],
            'driver_id' => ['nullable', 'exists:drivers,id'],
            'pickup' => ['required', 'string', 'max:255'],
            'destination' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'status' => ['required', 'in:pending,assigned,in-progress,completed,cancelled'],
            'fare' => ['required', 'numeric', 'min:0'],
        ]);

        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator)->withInput();
        }

        $ride->update($data);

        return redirect()->route('rides.index')->with('success', 'Ride updated successfully.');
    }

    public function destroy(Ride $ride)
    {
        $ride->delete();

        return redirect()->route('rides.index')->with('success', 'Ride removed successfully.');
    }

    public function reports()
    {
        $stats = [
            'totalRides' => Ride::count(),
            'completed' => Ride::where('status', 'completed')->count(),
            'pending' => Ride::where('status', 'pending')->count(),
            'assigned' => Ride::where('status', 'assigned')->count(),
            'cancelled' => Ride::where('status', 'cancelled')->count(),
            'inProgress' => Ride::where('status', 'in-progress')->count(),
        ];

        return view('rides.report', [
            'stats' => $stats,
            'rides' => Ride::with(['customer', 'driver'])->latest('date')->limit(12)->get(),
        ]);
    }
}
