<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Total Customers
        $totalCustomers = Customer::count();

        // Active Customers
        $activeCustomers = Customer::where('is_active', 1)->count(); // Assuming status 1 = active

        // Yearly Customer Count for Last 2 Years
        $currentYear = Carbon::now()->year;
        $lastYear = $currentYear - 1;

        $yearlyCustomers = Customer::select(
            DB::raw('YEAR(created_at) as year'),
            DB::raw('COUNT(*) as total')
        )
            ->whereYear('created_at', $lastYear)
            ->orWhereYear('created_at', $currentYear)
            ->groupBy('year')
            ->orderBy('year', 'asc')
            ->pluck('total', 'year')
            ->toArray();

        // Ensure both years exist
        $yearlyCustomers = [
            $lastYear => $yearlyCustomers[$lastYear] ?? 0,
            $currentYear => $yearlyCustomers[$currentYear] ?? 0
        ];

        return view('admin.dashboard', compact(
            'totalCustomers',
            'activeCustomers',
            'yearlyCustomers'
        ));
    }

}
