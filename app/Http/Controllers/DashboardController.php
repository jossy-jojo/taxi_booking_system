<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Driver;
use App\Models\Ride;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $lastDashboardVisit = $request->session()->get('dashboard_last_visit');
        $request->session()->put('dashboard_last_visit', now()->toDateTimeString());

        $lastLoginCookie = $request->cookie('last_login');
        $dashboardVisitCookie = $request->cookie('dashboard_visit');

        return response()->view('dashboard', [
            'driverCount' => Driver::count(),
            'customerCount' => Customer::count(),
            'rideCount' => Ride::count(),
            'recentRides' => Ride::with(['customer', 'driver'])->latest('date')->limit(8)->get(),
            'lastDashboardVisit' => $lastDashboardVisit,
            'lastLoginCookie' => $lastLoginCookie,
            'dashboardVisitCookie' => $dashboardVisitCookie,
        ])->cookie('dashboard_visit', now()->toDateTimeString(), 60 * 24 * 30);
    }
}
