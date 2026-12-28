<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlacklistPatient;
use App\Models\Registration;
use App\Models\Vaccine;
use App\Models\WorkingTime;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:dashboard page', ['only' => ['index']]);
    }

    public function index()
    {
        $dateToday          = Carbon::now()->format('Y-m-d');
        $vaccineCount       = Vaccine::count();
        $registrationNow    = Registration::where('arrival_date', $dateToday)->count();
        $blackListCount     = BlacklistPatient::count();

        // Chart for chart patiens count as monthly
        $currentYear = Carbon::now()->year;
        $monthlyVisits = Registration::whereYear('arrival_date', $currentYear)
            ->selectRaw('MONTH(arrival_date) as month, count(*) as visits')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $months = [];
        $visits = [];

        for ($month = 1; $month <= 12; $month++) {
            $months[] = Carbon::create()->month($month)->format('F');
            $visits[] = $monthlyVisits->where('month', $month)->first()->visits ?? 0;
        }

        // Chart status patient on this day
        $arrivalStatus = Registration::getStatusEnumValues();

        $statusCount   = Registration::selectRaw('status, Count(*) as count')
            ->whereDate('arrival_date', $dateToday)
            ->groupBy('status')
            ->get();

        $statusLabels = $statusCount->pluck('status')->toArray();
        $statusData = $statusCount->pluck('count')->toArray();

        return view('admin.dashboard', [
            'vaccineCount'      => $vaccineCount,
            'registrationNow'   => $registrationNow,
            'blackListCount'    => $blackListCount,
            'months'            => $months,
            'visits'            => $visits,
            'currentYear'       => $currentYear,
            'arrivalStatus'     => $statusLabels,
            'statusCount'       => $statusData
        ]);
    }
}