<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlacklistPatient;
use App\Models\ContactMessage;
use App\Models\Holiday;
use App\Models\Profile;
use App\Models\ServiceDuration;
use App\Models\WhatsappToken;
use App\Models\WorkingTime;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MasterDataController extends Controller
{
    public function workingTimes(): JsonResponse
    {
        return response()->json(['working_times' => WorkingTime::all()]);
    }

    public function updateWorkingTime(Request $request, WorkingTime $workingTime): JsonResponse
    {
        $validated = $request->validate([
            'is_active' => ['sometimes', 'boolean'],
            'open' => ['required', 'date_format:H:i'],
            'closed' => ['required', 'date_format:H:i'],
            'break_start' => ['nullable', 'date_format:H:i'],
            'break_finish' => ['nullable', 'date_format:H:i'],
        ]);

        if (empty($validated['break_start']) || empty($validated['break_finish'])) {
            $validated['break_start'] = null;
            $validated['break_finish'] = null;
        }

        $workingTime->update($validated);

        return response()->json([
            'message' => "Jam kerja hari {$workingTime->day} berhasil diperbarui.",
            'working_time' => $workingTime,
        ]);
    }

    public function serviceDuration(): JsonResponse
    {
        return response()->json(['service_duration' => ServiceDuration::first()]);
    }

    public function updateServiceDuration(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'duration' => ['required', 'integer', 'min:1', 'max:120'],
        ]);

        $record = ServiceDuration::firstOrNew(['id' => 1]);
        $record->duration = $validated['duration'];
        $record->save();

        return response()->json([
            'message' => 'Durasi estimasi pelayanan diperbarui.',
            'service_duration' => $record,
        ]);
    }

    public function blacklistIndex(): JsonResponse
    {
        return response()->json([
            'blacklist' => BlacklistPatient::orderByDesc('id')->get(),
        ]);
    }

    public function blacklistStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'number' => ['required', 'string', 'max:30'],
            'patient_name' => ['required', 'string', 'max:255'],
            'information' => ['required', 'string', 'max:1000'],
        ]);

        $item = BlacklistPatient::create($validated);

        return response()->json([
            'message' => 'Pasien berhasil ditambahkan ke blacklist.',
            'item' => $item,
        ], 201);
    }

    public function blacklistDestroy(BlacklistPatient $blacklistPatient): JsonResponse
    {
        $blacklistPatient->delete();

        return response()->json(['message' => 'Pasien dihapus dari blacklist.']);
    }

    public function holidaysIndex(): JsonResponse
    {
        return response()->json([
            'holidays' => Holiday::orderByDesc('holiday')->get(),
        ]);
    }

    public function holidaysStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'holiday' => ['required', 'date', 'unique:holidays,holiday'],
            'information' => ['nullable', 'string', 'max:255'],
        ]);

        $item = Holiday::create($validated);

        return response()->json([
            'message' => 'Hari libur klinik berhasil ditambahkan.',
            'item' => $item,
        ], 201);
    }

    public function holidaysDestroy(Holiday $holiday): JsonResponse
    {
        $holiday->delete();

        return response()->json(['message' => 'Hari libur klinik berhasil dihapus.']);
    }

    public function siteProfile(): JsonResponse
    {
        return response()->json([
            'profile' => Profile::first(),
            'whatsapp_token' => WhatsappToken::first()?->token ?? '',
        ]);
    }

    public function updateSiteProfile(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'phone_number' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:1000'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);

        $profile = Profile::firstOrNew(['id' => 1]);
        $profile->phone_number = $validated['phone_number'];
        $profile->email = $validated['email'];
        $profile->address = $validated['address'];

        if ($request->hasFile('logo')) {
            if ($profile->logo && Storage::disk('public')->exists($profile->logo)) {
                Storage::disk('public')->delete($profile->logo);
            }
            $profile->logo = $request->file('logo')->store('logo', 'public');
        } elseif (! $profile->logo) {
            $profile->logo = '/logo/logo.jpeg';
        }

        $profile->save();

        return response()->json([
            'message' => 'Profil klinik berhasil diperbarui.',
            'profile' => $profile,
        ]);
    }

    public function updateWhatsappToken(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'token' => ['nullable', 'string', 'max:500'],
        ]);

        $record = WhatsappToken::firstOrNew(['id' => 1]);
        $record->token = $validated['token'] ?? '';
        $record->save();

        return response()->json([
            'message' => 'Token WhatsApp Fonnte berhasil disimpan.',
        ]);
    }

    public function contactMessages(): JsonResponse
    {
        return response()->json([
            'messages' => ContactMessage::orderByDesc('id')->get(),
        ]);
    }

    public function markContactRead(ContactMessage $contactMessage): JsonResponse
    {
        $contactMessage->update(['is_read' => true]);

        return response()->json(['message' => 'Pesan ditandai sudah dibaca.']);
    }

    public function destroyContactMessage(ContactMessage $contactMessage): JsonResponse
    {
        $contactMessage->delete();

        return response()->json(['message' => 'Pesan kontak berhasil dihapus.']);
    }
}
