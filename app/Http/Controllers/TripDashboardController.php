<?php

namespace App\Http\Controllers;

use App\Models\TripRequest;
use Illuminate\Http\Request;

class TripDashboardController extends Controller
{
    public function index(Request $request)
    {
        // Same filters as index()
        $query = TripRequest::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('department')) {
            $query->where('department', 'like', '%' . $request->department . '%');
        }
        if ($request->filled('date_from')) {
            $query->whereDate('request_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('request_date', '<=', $request->date_to);
        }

        // Summary numbers
        $total     = (clone $query)->count();
        $pending   = (clone $query)->where('status', 'pending')->count();
        $approved  = (clone $query)->where('status', 'approved')->count();
        $rejected  = (clone $query)->where('status', 'rejected')->count();

        // Group by department
        $byDepartment = (clone $query)
            ->selectRaw('department, count(*) as total')
            ->groupBy('department')
            ->orderBy('department')
            ->get();

        // Group by month (YYYY-MM)
        $byMonth = (clone $query)
            ->selectRaw("DATE_FORMAT(request_date, '%Y-%m') as ym, count(*) as total")
            ->groupBy('ym')
            ->orderBy('ym')
            ->get();

        return view('trip_requests.dashboard', compact(
            'total', 'pending', 'approved', 'rejected', 'byDepartment', 'byMonth'
        ));
    }
}
