<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rentang Tanggal - {{ $startDate }} s/d {{ $endDate }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        .header { border-bottom: 2px solid #0f766e; padding-bottom: 10px; margin-bottom: 14px; }
        .logo { height: 48px; margin-bottom: 6px; }
        .title { font-size: 16px; font-weight: bold; color: #0f766e; }
        .meta { font-size: 10px; color: #475569; margin-top: 2px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; vertical-align: top; }
        th { background-color: #f1f5f9; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        @if($logo)
            <img src="{{ $logo }}" class="logo" alt="Logo">
        @endif
        <div class="title">Rumah Vaksinasi Tebet Jakarta Selatan — Laporan Pendaftaran</div>
        <div class="meta">Periode: {{ $startDate }} s/d {{ $endDate }} | {{ $site?->address ?? '' }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Antrian</th>
                <th>Kode</th>
                <th>Nama Pasien</th>
                <th>NIK / No KK</th>
                <th>Email</th>
                <th>WhatsApp</th>
                <th>Vaksin</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($registrations as $idx => $reg)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $reg->arrival_date?->format('Y-m-d') ?? '-' }}</td>
                    <td>#{{ $reg->queue_number }}</td>
                    <td>{{ $reg->registration_code }}</td>
                    <td>{{ $reg->biodata?->full_name ?? '-' }}</td>
                    <td>{{ $reg->biodata?->nik_number ?? '-' }} / {{ $reg->biodata?->kk_number ?? '-' }}</td>
                    <td>{{ $reg->biodata?->user?->email ?? '-' }}</td>
                    <td>{{ $reg->biodata?->whatsapp_number ?? '-' }}</td>
                    <td>{{ $reg->vaccines->pluck('vaccine_name')->implode(', ') }}</td>
                    <td>{{ ucfirst($reg->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" style="text-align:center;">Tidak ada data pendaftaran pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
