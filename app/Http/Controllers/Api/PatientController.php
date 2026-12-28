<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRegistrationRequest;
use App\Models\Biodata;
use App\Models\Holiday;
use App\Models\Registration;
use App\Models\ServiceDuration;
use App\Models\Vaccine;
use App\Models\WorkingTime;
use App\Services\QueueEstimationService;
use App\Services\RegistrationService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function slotPreview(Request $request, QueueEstimationService $queueService): JsonResponse
    {
        $request->validate([
            'date' => ['required', 'date'],
        ]);

        $date = Carbon::parse($request->input('date'))->startOfDay();
        $today = Carbon::today();
        $maxDate = Carbon::today()->addDays(6);
        $dayName = $queueService->getIndonesianDayName($date);

        if ($date->lt($today) || $date->gt($maxDate)) {
            return response()->json([
                'available' => false,
                'day' => $dayName,
                'reason' => 'Pendaftaran hanya tersedia dari hari ini sampai H+7.',
                'vaccines' => [],
            ]);
        }

        $holiday = Holiday::whereDate('holiday', $date->toDateString())->first();
        if ($holiday) {
            return response()->json([
                'available' => false,
                'day' => $dayName,
                'reason' => 'Klinik libur' . ($holiday->information ? " ({$holiday->information})" : ''),
                'vaccines' => [],
            ]);
        }

        try {
            $slot = $queueService->previewNextSlot($date);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $msg = collect($e->errors())->flatten()->first() ?? 'Jadwal tidak tersedia.';
            return response()->json([
                'available' => false,
                'day' => $dayName,
                'reason' => $msg,
                'vaccines' => [],
            ]);
        }

        $vaccines = Vaccine::with('availabilities')
            ->where('stock', 'ada')
            ->whereHas('availabilities', fn ($q) => $q->where('day', $dayName))
            ->orderBy('vaccine_name')
            ->get();

        return response()->json([
            'available' => true,
            'day' => $dayName,
            'working_time' => $slot['working_time'],
            'next_queue_number' => $slot['queue_number'],
            'estimated_arrival' => $slot['estimated_arrival']->format('H:i'),
            'reason' => null,
            'vaccines' => $vaccines,
        ]);
    }

    public function storeRegistration(StoreRegistrationRequest $request, RegistrationService $service): JsonResponse
    {
        $result = $service->register($request->user(), $request->validated());

        return response()->json([
            'message' => 'Pendaftaran vaksinasi berhasil!',
            'registration' => $result['registration'],
            'whatsapp' => $result['whatsapp'],
        ], 201);
    }

    public function history(Request $request): JsonResponse
    {
        $user = $request->user()->load('biodata');
        $biodata = $user->biodata;

        $registrations = $biodata
            ? Registration::with('vaccines')
                ->where('biodata_id', $biodata->id)
                ->orderByDesc('arrival_date')
                ->orderByDesc('id')
                ->paginate(8)
            : null;

        return response()->json([
            'biodata' => $biodata,
            'registrations' => $registrations,
        ]);
    }

    public function updateBiodata(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'gender' => ['nullable', 'in:Laki-laki,Perempuan'],
            'child_order' => ['nullable', 'integer', 'min:1', 'max:30'],
            'religion' => ['nullable', 'string', 'max:30'],
            'birth_place' => ['nullable', 'string', 'max:100'],
            'date_of_birth' => ['required', 'date', 'before_or_equal:today'],
            'whatsapp_number' => ['required', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'nik_number' => ['nullable', 'string', 'max:20'],
            'kk_number' => ['nullable', 'string', 'max:20'],
            'parent_name' => ['nullable', 'string', 'max:255'],
            'parent_nik_number' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'rt' => ['nullable', 'string', 'max:10'],
            'rw' => ['nullable', 'string', 'max:10'],
            'kelurahan' => ['nullable', 'string', 'max:100'],
            'kecamatan' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
        ]);

        $biodata = Biodata::updateOrCreate(
            ['user_id' => $request->user()->id],
            $validated
        );

        return response()->json([
            'message' => 'Biodata berhasil diperbarui.',
            'biodata' => $biodata,
        ]);
    }

    public function cancelRegistration(Request $request, Registration $registration): JsonResponse
    {
        $registration->loadMissing('biodata');

        if (! $registration->biodata || $registration->biodata->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak berhak membatalkan pendaftaran ini.');
        }

        if ($registration->status !== 'belum datang') {
            return response()->json([
                'message' => 'Hanya pendaftaran dengan status "belum datang" yang dapat dibatalkan.',
            ], 422);
        }

        $registration->update(['status' => 'dibatalkan']);

        return response()->json([
            'message' => 'Pendaftaran berhasil dibatalkan dan slot jadwal telah dikembalikan.',
            'registration' => $registration->fresh('vaccines'),
        ]);
    }
}
