<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\Registration;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\pdf as PDF;

class AllDateReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:all date report index page', ['only' => ['index']]);
    }


    public function index(Request $request)
    {
        $startDate  = $request->input('start_date');
        $endDate    = $request->input('end_date');

        $reportAllDate = Registration::with(['biodata', 'vaccines'])
            ->whereBetween('arrival_date', [$startDate, $endDate])
            ->orderBy('id', 'DESC')
            ->get();

        return view('admin.laporan-semua-tanggal.index', [
            'reportAllDate' => $reportAllDate,
            'start_date'     => $startDate,
            'end_date'       => $endDate
        ]);
    }

    public function generatePdf(Request $request)
    {
        $startDate  = $request->input('start_date');
        $endDate    = $request->input('end_date');

        if (empty($startDate) || empty($endDate)) {
            return redirect()->back()->with('error', 'Harap pilih rentang tanggal!');
        }

        $reportAllDate = Registration::with(['biodata', 'vaccines'])
            ->whereBetween('arrival_date', [$startDate, $endDate])
            ->orderBy('id', 'DESC')
            ->get();

        $sites          = Profile::first();
        $logoPath       = storage_path('app/public/' . $sites->logo);
        $logo           = base64_encode(file_get_contents($logoPath));

        $pdf = Pdf::loadView('admin.laporan-semua-tanggal.get-pdf', [
            'sites'          => $sites,
            'reportAllDate'  => $reportAllDate,
            'start_date'     => $startDate,
            'end_date'       => $endDate,
            'logo'           => $logo
        ]);

        return $pdf->stream('laporan-tanggal-' . $startDate . '-' . $endDate . '.pdf');
    }
}