<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Services\PdfReportService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function daily(Request $request): JsonResponse
    {
        $date = $request->input('date', Carbon::today()->toDateString());
        $status = $request->input('status');

        $query = Registration::with(['biodata.user:id,email', 'vaccines'])
            ->whereDate('arrival_date', $date)
            ->orderBy('queue_number');

        if (filled($status)) {
            $query->where('status', $status);
        }

        return response()->json([
            'date' => $date,
            'status' => $status ?? '',
            'registrations' => $query->get(),
        ]);
    }

    public function dailyPdf(Request $request, PdfReportService $pdfService)
    {
        $date = $request->input('date', Carbon::today()->toDateString());
        $status = $request->input('status');

        $query = Registration::with(['biodata.user:id,email', 'vaccines'])
            ->whereDate('arrival_date', $date)
            ->orderBy('queue_number');

        if (filled($status)) {
            $query->where('status', $status);
        }

        return $pdfService->streamDailyReport($query->get(), $date, $status ?? '');
    }

    public function range(Request $request): JsonResponse
    {
        $startDate = $request->input('start_date', Carbon::today()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::today()->toDateString());

        $registrations = Registration::with(['biodata.user:id,email', 'vaccines'])
            ->whereDate('arrival_date', '>=', $startDate)
            ->whereDate('arrival_date', '<=', $endDate)
            ->orderBy('arrival_date')
            ->orderBy('queue_number')
            ->get();

        return response()->json([
            'start_date' => $startDate,
            'end_date' => $endDate,
            'registrations' => $registrations,
        ]);
    }

    public function rangePdf(Request $request, PdfReportService $pdfService)
    {
        $startDate = $request->input('start_date', Carbon::today()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::today()->toDateString());

        $registrations = Registration::with(['biodata.user:id,email', 'vaccines'])
            ->whereDate('arrival_date', '>=', $startDate)
            ->whereDate('arrival_date', '<=', $endDate)
            ->orderBy('arrival_date')
            ->orderBy('queue_number')
            ->get();

        return $pdfService->streamRangeReport($registrations, $startDate, $endDate);
    }
}
