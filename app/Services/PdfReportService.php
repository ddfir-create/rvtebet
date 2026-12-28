<?php

namespace App\Services;

use App\Models\Profile;
use App\Models\Registration;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;

class PdfReportService
{
    public function getBase64Logo(?Profile $site): ?string
    {
        if (! $site || empty($site->logo)) {
            return null;
        }

        $relative = ltrim($site->logo, '/');
        $candidates = [
            storage_path('app/public/' . $relative),
            public_path('storage/' . $relative),
            public_path($relative),
        ];

        foreach ($candidates as $path) {
            if (is_file($path)) {
                $mime = mime_content_type($path) ?: 'image/jpeg';
                return 'data:' . $mime . ';base64,' . base64_encode((string) file_get_contents($path));
            }
        }

        return null;
    }

    public function streamDailyReport(Collection $registrations, string $selectedDate, string $selectedStatus)
    {
        $site = Profile::first();
        $logo = $this->getBase64Logo($site);

        $pdf = Pdf::loadView('reports.daily', [
            'registrations' => $registrations,
            'selectedDate' => $selectedDate,
            'selectedStatus' => $selectedStatus,
            'site' => $site,
            'logo' => $logo,
        ])->setPaper('a4', 'landscape');

        return $pdf->stream("laporan-harian-{$selectedDate}.pdf");
    }

    public function streamRangeReport(Collection $registrations, string $startDate, string $endDate)
    {
        $site = Profile::first();
        $logo = $this->getBase64Logo($site);

        $pdf = Pdf::loadView('reports.range', [
            'registrations' => $registrations,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'site' => $site,
            'logo' => $logo,
        ])->setPaper('a4', 'landscape');

        return $pdf->stream("laporan-{$startDate}-sd-{$endDate}.pdf");
    }

    public function streamPatientConsent(Registration $registration)
    {
        $registration->loadMissing(['biodata.user']);

        $pdf = Pdf::loadView('reports.patient-consent', [
            'registration' => $registration,
            'biodata' => $registration->biodata,
        ])->setPaper('a5', 'portrait');

        $filename = 'persetujuan-pasien-' . ($registration->registration_code ?: $registration->id) . '.pdf';

        return $pdf->stream($filename);
    }
}
