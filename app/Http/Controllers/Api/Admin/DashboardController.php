<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlacklistPatient;
use App\Models\ContactMessage;
use App\Models\Registration;
use App\Models\Vaccine;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $today = Carbon::today()->toDateString();
        $year = Carbon::today()->year;

        $todayRegistrations = Registration::whereDate('arrival_date', $today)->get(['id', 'status']);

        $monthlyCounts = array_fill(1, 12, 0);
        $yearRegistrations = Registration::whereBetween('arrival_date', ["{$year}-01-01", "{$year}-12-31"])
            ->get(['id', 'arrival_date']);

        foreach ($yearRegistrations as $reg) {
            $month = (int) Carbon::parse($reg->arrival_date)->format('n');
            $monthlyCounts[$month] = ($monthlyCounts[$month] ?? 0) + 1;
        }

        $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $monthlyChart = [];
        foreach ($monthNames as $idx => $label) {
            $monthlyChart[] = [
                'month' => $label,
                'total' => $monthlyCounts[$idx + 1] ?? 0,
            ];
        }

        return response()->json([
            'stats' => [
                'total_vaccines' => Vaccine::count(),
                'available_vaccines' => Vaccine::where('stock', 'ada')->count(),
                'today_total' => $todayRegistrations->count(),
                'today_arrived' => $todayRegistrations->where('status', 'sudah datang')->count(),
                'today_pending' => $todayRegistrations->where('status', 'belum datang')->count(),
                'today_absent' => $todayRegistrations->where('status', 'tidak datang')->count(),
                'total_blacklist' => BlacklistPatient::count(),
                'unread_messages' => ContactMessage::where('is_read', false)->count(),
            ],
            'monthly_chart' => $monthlyChart,
        ]);
    }
}
