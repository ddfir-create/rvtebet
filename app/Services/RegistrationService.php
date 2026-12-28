<?php

namespace App\Services;

use App\Models\Biodata;
use App\Models\BlacklistPatient;
use App\Models\Holiday;
use App\Models\Registration;
use App\Models\User;
use App\Models\Vaccine;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RegistrationService
{
    public function __construct(
        private readonly QueueEstimationService $queueService,
        private readonly FonnteWhatsappService $whatsappService,
    ) {}

    public function register(User $user, array $data): array
    {
        $arrivalDate = Carbon::parse($data['arrival_date'])->startOfDay();

        // 1. Check clinic holiday
        $holiday = Holiday::whereDate('holiday', $arrivalDate->toDateString())->first();
        if ($holiday) {
            $reason = $holiday->information ? " ({$holiday->information})" : '';
            throw ValidationException::withMessages([
                'arrival_date' => ["Klinik libur pada tanggal yang dipilih{$reason}. Silakan pilih tanggal lain."],
            ]);
        }

        // 2. Check blacklist by WhatsApp number
        $normalizedPhone = preg_replace('/\D+/', '', (string) $data['whatsapp_number']);
        $isBlacklisted = BlacklistPatient::query()
            ->where('number', $data['whatsapp_number'])
            ->orWhere('number', $normalizedPhone)
            ->exists();

        if ($isBlacklisted) {
            throw ValidationException::withMessages([
                'whatsapp_number' => ['Nomor WhatsApp ini terdaftar dalam daftar pembatasan klinik. Silakan hubungi admin klinik.'],
            ]);
        }

        $registration = DB::transaction(function () use ($user, $data, $arrivalDate) {
            // 3. Upsert or retrieve biodata for authenticated user
            $biodata = Biodata::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'full_name' => $data['full_name'],
                    'gender' => $data['gender'] ?? null,
                    'child_order' => $data['child_order'] ?? null,
                    'religion' => $data['religion'] ?? null,
                    'birth_place' => $data['birth_place'] ?? null,
                    'date_of_birth' => $data['date_of_birth'],
                    'whatsapp_number' => $data['whatsapp_number'],
                    'nik_number' => $data['nik_number'] ?? null,
                    'kk_number' => $data['kk_number'] ?? null,
                    'parent_name' => $data['parent_name'] ?? null,
                    'parent_nik_number' => $data['parent_nik_number'] ?? null,
                    'address' => $data['address'] ?? null,
                    'rt' => $data['rt'] ?? null,
                    'rw' => $data['rw'] ?? null,
                    'kelurahan' => $data['kelurahan'] ?? null,
                    'kecamatan' => $data['kecamatan'] ?? null,
                    'city' => $data['city'] ?? null,
                    'province' => $data['province'] ?? null,
                ]
            );

            // 4. Prevent duplicate active registration on same date
            $alreadyRegistered = Registration::where('biodata_id', $biodata->id)
                ->whereDate('arrival_date', $arrivalDate->toDateString())
                ->where('status', '!=', 'dibatalkan')
                ->exists();

            if ($alreadyRegistered) {
                throw ValidationException::withMessages([
                    'arrival_date' => ['Anda sudah terdaftar pada tanggal tersebut. Satu akun hanya dapat mendaftar 1 kali per hari.'],
                ]);
            }

            // 5. Calculate queue slot & day name
            $slot = $this->queueService->calculateNextSlot($arrivalDate);
            $dayName = $slot['day'];

            // 6. Validate selected vaccines stock and day availability
            $vaccines = Vaccine::with('availabilities')
                ->whereIn('id', $data['vaccines'])
                ->get();

            if ($vaccines->count() !== count(array_unique($data['vaccines']))) {
                throw ValidationException::withMessages([
                    'vaccines' => ['Satu atau lebih vaksin tidak ditemukan.'],
                ]);
            }

            foreach ($vaccines as $vaccine) {
                if ($vaccine->stock !== 'ada') {
                    throw ValidationException::withMessages([
                        'vaccines' => ["Vaksin {$vaccine->vaccine_name} sedang kosong."],
                    ]);
                }
                $availableDays = $vaccine->availabilities->pluck('day')->toArray();
                if (! in_array($dayName, $availableDays, true)) {
                    throw ValidationException::withMessages([
                        'vaccines' => ["Vaksin {$vaccine->vaccine_name} tidak tersedia pada hari {$dayName}."],
                    ]);
                }
            }

            // 7. Generate unique registration code
            do {
                $code = 'RVP-' . Str::upper(Str::random(5));
            } while (Registration::where('registration_code', $code)->exists());

            $registration = Registration::create([
                'biodata_id' => $biodata->id,
                'registration_code' => $code,
                'day' => $dayName,
                'arrival_date' => $arrivalDate->toDateString(),
                'patient_type' => $data['patient_type'],
                'assurance_name' => $data['payment_method'] === 'Asuransi' ? ($data['assurance_name'] ?? null) : null,
                'payment_method' => $data['payment_method'],
                'notes' => $data['notes'] ?? null,
                'status' => 'belum datang',
                'estimated_arrival' => $slot['estimated_arrival'],
                'queue_number' => $slot['queue_number'],
            ]);

            $registration->vaccines()->sync($vaccines->pluck('id')->all());

            return $registration->load(['biodata', 'vaccines']);
        });

        // 8. Send WhatsApp notification outside transaction so network failure never rolls back booking
        $waResult = $this->whatsappService->sendRegistrationConfirmation($registration);

        return [
            'registration' => $registration,
            'whatsapp' => $waResult,
        ];
    }
}
