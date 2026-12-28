<?php

namespace App\Services;

use App\Models\Registration;
use App\Models\WhatsappToken;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteWhatsappService
{
    private const ENDPOINT = 'https://api.fonnte.com/send';

    public function sendRegistrationConfirmation(Registration $registration): array
    {
        $registration->loadMissing(['biodata', 'vaccines']);
        $vaccineNames = $registration->vaccines->pluck('vaccine_name')->implode(', ');
        $arrivalTime = $registration->estimated_arrival?->format('H:i') ?? '-';
        $arrivalDate = $registration->arrival_date?->format('d-m-Y') ?? '-';

        $message = "Halo {$registration->biodata->full_name},\n\n"
            . "Terima kasih telah melakukan registrasi vaksinasi di Rumah Vaksinasi Tebet Jakarta Selatan. Berikut detail registrasi Anda:\n\n"
            . "- Nama Lengkap      : {$registration->biodata->full_name}\n"
            . "- Kode Registrasi   : {$registration->registration_code}\n"
            . "- Tanggal Kedatangan: " . ucfirst($registration->day) . ", {$arrivalDate}\n"
            . "- Jenis Pasien      : " . ucfirst($registration->patient_type) . "\n"
            . "- Metode Pembayaran : {$registration->payment_method}\n"
            . "- Vaksin Dipilih    : {$vaccineNames}\n"
            . "- Nomor Antrian     : {$registration->queue_number}\n"
            . "- Harap Hadir Pada  : {$arrivalTime}\n\n"
            . "Mohon datang sesuai jadwal agar proses vaksinasi berjalan lancar. Terima kasih.\n"
            . "Rumah Vaksinasi Tebet Jakarta Selatan.";

        return $this->send($registration->biodata->whatsapp_number, $message);
    }

    public function sendReminder(Registration $registration): array
    {
        $registration->loadMissing(['biodata', 'vaccines']);
        $vaccineNames = $registration->vaccines->pluck('vaccine_name')->implode(', ');
        $arrivalTime = $registration->estimated_arrival?->format('H:i') ?? '-';

        $message = "Halo {$registration->biodata->full_name},\n\n"
            . "Pengingat jadwal vaksinasi Anda hari ini di Rumah Vaksinasi Tebet Jakarta Selatan:\n"
            . "- Kode Registrasi : {$registration->registration_code}\n"
            . "- Nomor Antrian   : {$registration->queue_number}\n"
            . "- Estimasi Hadir  : {$arrivalTime}\n"
            . "- Vaksin          : {$vaccineNames}\n\n"
            . "Mohon hadir tepat waktu. Terima kasih.";

        return $this->send($registration->biodata->whatsapp_number, $message);
    }

    public function send(string $target, string $message): array
    {
        $token = WhatsappToken::query()->value('token');

        if (empty($token)) {
            return [
                'success' => false,
                'message' => 'Token WhatsApp Fonnte belum dikonfigurasi.',
            ];
        }

        try {
            $request = Http::timeout(10)
                ->retry(2, 200)
                ->withHeaders(['Authorization' => $token])
                ->asForm();

            $caBundle = storage_path('certs/cacert.pem');
            if (is_file($caBundle)) {
                $request = $request->withOptions(['verify' => $caBundle]);
            }

            $response = $request->post(self::ENDPOINT, [
                'target' => $target,
                'message' => $message,
            ]);

            if ($response->successful()) {
                return ['success' => true, 'message' => 'Notifikasi WhatsApp terkirim.'];
            }

            Log::warning('Fonnte API returned non-2xx status', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return ['success' => false, 'message' => 'Gagal mengirim notifikasi WhatsApp.'];
        } catch (\Throwable $e) {
            Log::warning('Fonnte API request failed', ['error' => $e->getMessage()]);

            return ['success' => false, 'message' => 'Layanan WhatsApp sedang tidak dapat dijangkau.'];
        }
    }
}
