<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Identitas / Surat Persetujuan Pasien Anak - {{ $biodata?->full_name ?? $registration->registration_code }}</title>
    <style>
        @page {
            size: A5 portrait;
            margin: 12mm 14mm 12mm 14mm;
        }
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 9.5px;
            line-height: 1.35;
            color: #111827;
        }
        .doc-title {
            text-align: center;
            font-size: 11px;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 14px;
            letter-spacing: 0.2px;
        }
        table.info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        table.info-table td {
            padding: 2.5px 0;
            vertical-align: top;
        }
        table.info-table td.label {
            width: 128px;
            padding-right: 8px;
        }
        table.info-table td.colon {
            width: 10px;
            text-align: left;
        }
        table.info-table td.value {
            text-align: left;
        }
        .section-title {
            font-size: 9.5px;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 6px;
        }
        table.history-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        table.history-table td {
            padding: 2.5px 0;
            vertical-align: top;
        }
        table.history-table td.q-label {
            width: 66%;
            padding-right: 8px;
        }
        table.history-table td.q-colon {
            width: 10px;
        }
        table.history-table td.q-value {
            width: 32%;
        }
        .consent-text {
            margin-top: 8px;
            margin-bottom: 18px;
        }
        .signature-wrapper {
            width: 100%;
            text-align: right;
            margin-top: 6px;
        }
        .signature-box {
            display: inline-block;
            text-align: center;
            min-width: 160px;
        }
        .signature-space {
            height: 44px;
        }
    </style>
</head>
<body>
@php
    $months = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    $dobFormatted = '-';
    if (!empty($biodata?->date_of_birth)) {
        try {
            $dob = \Carbon\Carbon::parse($biodata->date_of_birth);
            $dobFormatted = $dob->day . ' ' . ($months[$dob->month] ?? $dob->format('F')) . ' ' . $dob->year;
        } catch (\Throwable $e) {
            $dobFormatted = (string) $biodata->date_of_birth;
        }
    }

    $birthPlace = trim((string) ($biodata?->birth_place ?? ''));
    $ttl = $birthPlace !== '' ? ($birthPlace . ' , ' . $dobFormatted) : $dobFormatted;

    $genderRaw = strtolower(trim((string) ($biodata?->gender ?? '')));
    $genderShort = match (true) {
        str_starts_with($genderRaw, 'l') => 'L',
        str_starts_with($genderRaw, 'p') => 'P',
        default => $biodata?->gender ?: '-',
    };
    $childOrder = $biodata?->child_order ? ('Anak ke - ' . $biodata->child_order) : 'Anak ke - ....';

    $addrPartsLine1 = array_filter([
        trim((string) ($biodata?->address ?? '')),
        !empty($biodata?->rt) ? 'RT. ' . ltrim((string) $biodata->rt, '0') : null,
        !empty($biodata?->rw) ? 'RW. ' . ltrim((string) $biodata->rw, '0') : null,
        !empty($biodata?->kelurahan) ? 'Kel. ' . $biodata->kelurahan : null,
        !empty($biodata?->kecamatan) ? 'Kec. ' . $biodata->kecamatan : null,
    ]);
    $addrPartsLine2 = array_filter([
        !empty($biodata?->city) ? 'Kab/Kota. ' . strtoupper((string) $biodata->city) : null,
        !empty($biodata?->province) ? strtoupper((string) $biodata->province) : null,
    ]);

    $printDate = $registration->arrival_date
        ? \Carbon\Carbon::parse($registration->arrival_date)->format('d-m-Y')
        : now()->format('d-m-Y');
@endphp

    <div class="doc-title">DATA IDENTITAS/ SURAT PERSETUJUAN PASIEN ANAK</div>

    <table class="info-table">
        <tr>
            <td class="label">Nama lengkap pasien</td>
            <td class="colon">:</td>
            <td class="value"><strong>{{ $biodata?->full_name ?? '-' }}</strong></td>
        </tr>
        <tr>
            <td class="label">NIK pasien</td>
            <td class="colon">:</td>
            <td class="value">{{ $biodata?->nik_number ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Tempat, Tanggal Lahir</td>
            <td class="colon">:</td>
            <td class="value">{{ $ttl }}</td>
        </tr>
        <tr>
            <td class="label">Jenis Kelamin</td>
            <td class="colon">:</td>
            <td class="value">{{ $genderShort }} &nbsp;/&nbsp; {{ $childOrder }}</td>
        </tr>
        <tr>
            <td class="label">Nama Orang Tua (Ibu)</td>
            <td class="colon">:</td>
            <td class="value">{{ $biodata?->parent_name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">NIK Orang Tua (Ibu)</td>
            <td class="colon">:</td>
            <td class="value">{{ $biodata?->parent_nik_number ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Alamat Lengkap (Domisili)</td>
            <td class="colon">:</td>
            <td class="value">
                {{ !empty($addrPartsLine1) ? implode(' ', $addrPartsLine1) : '-' }}
                @if(!empty($addrPartsLine2))
                    <br>{{ implode(' ', $addrPartsLine2) }}
                @endif
            </td>
        </tr>
        <tr>
            <td class="label">Agama</td>
            <td class="colon">:</td>
            <td class="value">{{ $biodata?->religion ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">No Telepon</td>
            <td class="colon">:</td>
            <td class="value">{{ $biodata?->whatsapp_number ?? '-' }}</td>
        </tr>
    </table>

    <div class="section-title">RIWAYAT PASIEN:</div>

    <table class="history-table">
        <tr>
            <td class="q-label">Persalinan</td>
            <td class="q-colon">:</td>
            <td class="q-value">Dokter / Bidan</td>
        </tr>
        <tr>
            <td class="q-label">Pemberian Vit K saat lahir</td>
            <td class="q-colon">:</td>
            <td class="q-value">Ya / Tidak</td>
        </tr>
        <tr>
            <td class="q-label">Apakah kondisi kesehatan FIT saat ini</td>
            <td class="q-colon">:</td>
            <td class="q-value">Ya / Tidak</td>
        </tr>
        <tr>
            <td class="q-label">Alergi telur?</td>
            <td class="q-colon">:</td>
            <td class="q-value">Ya / Tidak</td>
        </tr>
        <tr>
            <td class="q-label">Alergi obat?</td>
            <td class="q-colon">:</td>
            <td class="q-value">Ya / Tidak</td>
        </tr>
        <tr>
            <td class="q-label">Reaksi setelah imunisasi sebelumnya?</td>
            <td class="q-colon">:</td>
            <td class="q-value">Ya / Tidak</td>
        </tr>
        <tr>
            <td class="q-label">Kejang demam pada ortu / saudaranya</td>
            <td class="q-colon">:</td>
            <td class="q-value">Ya / Tidak</td>
        </tr>
    </table>

    <div class="consent-text">
        Dengan ini saya menyetujui dilakukan tindakan. Demikian keterangan saya, dibuat dengan sebenarnya.
    </div>

    <div class="signature-wrapper">
        <div class="signature-box">
            <div>Jakarta Selatan, {{ $printDate }}</div>
            <div class="signature-space"></div>
            <div>(Tanda tangan orang tua pasien)</div>
        </div>
    </div>
</body>
</html>
