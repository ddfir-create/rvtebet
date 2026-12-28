<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Registration;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\pdf as PDF;
use App\Http\Controllers\Controller;
use App\Models\Profile;

class DailyReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:daily report index page', ['only' => ['index']]);
    }

    public function index(Request $request)
    {
        $dateNow        = Carbon::now()->format('Y-m-d');
        $selectedDate   = $request->input('date', $dateNow);
        $selectedStatus = $request->input('status', '');

        $query    = Registration::with(['biodata', 'vaccines'])
            ->where('arrival_date', $selectedDate);

        if ($selectedStatus !== '') {
            $query->where('status', $selectedStatus);
        }

        $reportToday = $query->get();

        return view('admin.laporan-harian.index', [
            'reportToday'       => $reportToday,
            'selectedDate'      => $selectedDate,
            'selectedStatus'    => $selectedStatus,
        ]);
    }

    public function generatePdf(Request $request)
    {
        $dateNow        = Carbon::now()->format('Y-m-d');
        $selectedDate   = $request->input('date', $dateNow);
        $selectedStatus = $request->input('status', '');

        $query = Registration::with(['biodata', 'vaccines'])
            ->where('arrival_date', $selectedDate);

        if ($selectedStatus) {
            $query->where('status', $selectedStatus);
        }

        $sites          = Profile::first();
        $logoPath       = storage_path('app/public/' . $sites->logo);
        $logo           = base64_encode(file_get_contents($logoPath));

        $reportToday = $query->get();
        $pdf = Pdf::loadView('admin.laporan-harian.get-pdf', [
            'reportToday'    => $reportToday,
            'selectedDate'   => $selectedDate,
            'selectedStatus' => $selectedStatus,
            'sites'          => $sites,
            'logo'           => $logo
        ]);
        return $pdf->stream('laporan-harian- ' . $selectedDate . ' .pdf');
    }
}