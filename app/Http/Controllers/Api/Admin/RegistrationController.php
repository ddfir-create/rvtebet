<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Services\FonnteWhatsappService;
use App\Services\PdfReportService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $date = $request->input('date', Carbon::today()->toDateString());
        $status = $request->input('status');

        $query = Registration::with(['biodata.user:id,email', 'vaccines'])
            ->whereDate('arrival_date', $date)
            ->orderByRaw("CASE WHEN status = 'belum datang' THEN 1 WHEN status = 'sudah datang' THEN 2 WHEN status = 'tidak datang' THEN 3 ELSE 4 END")
            ->orderBy('queue_number');

        if (filled($status)) {
            $query->where('status', $status);
        }

        return response()->json([
            'date' => $date,
            'registrations' => $query->get(),
        ]);
    }

    public function updateStatus(Request $request, Registration $registration): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:sudah datang,belum datang,tidak datang,dibatalkan'],
        ]);

        $registration->update(['status' => $validated['status']]);

        return response()->json([
            'message' => 'Status kehadiran berhasil diperbarui.',
            'registration' => $registration->fresh(['biodata.user:id,email', 'vaccines']),
        ]);
    }

    public function sendReminder(Registration $registration, FonnteWhatsappService $whatsapp): JsonResponse
    {
        $result = $whatsapp->sendReminder($registration);

        return response()->json([
            'message' => $result['message'],
            'success' => $result['success'],
        ], $result['success'] ? 200 : 422);
    }

    public function printConsent(Registration $registration, PdfReportService $pdfService)
    {
        return $pdfService->streamPatientConsent($registration);
    }
}
