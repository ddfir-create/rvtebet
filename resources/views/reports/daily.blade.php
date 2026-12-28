<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Harian - {{ $selectedDate }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        .header { display: flex; border-bottom: 2px solid #0f766e; padding-bottom: 10px; margin-bottom: 14px; }
        .logo { height: 48px; margin-right: 12px; }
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
        <div>
            <div class="title">Rumah Vaksinasi Tebet Jakarta Selatan — Laporan Harian</div>
            <div class="meta">
                Tanggal: {{ $selectedDate }} |
                Status: {{ $selectedStatus ?: 'Semua Status' }} |
                {{ $site?->address ?? '' }}
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Antrian</th>
                <th>Kode</th>
                <th>Nama Pasien</th>
                <th>NIK / No KK</th>
                <th>WhatsApp / Email</th>
                <th>Vaksin</th>
                <th>Pembayaran</th>
                <th>Estimasi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($registrations as $idx => $reg)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>#{{ $reg->queue_number }}</td>
                    <td>{{ $reg->registration_code }}</td>
                    <td>{{ $reg->biodata?->full_name ?? '-' }}</td>
                    <td>{{ $reg->biodata?->nik_number ?? '-' }} / {{ $reg->biodata?->kk_number ?? '-' }}</td>
                    <td>{{ $reg->biodata?->whatsapp_number ?? '-' }}<br>{{ $reg->biodata?->user?->email ?? '-' }}</td>
                    <td>{{ $reg->vaccines->pluck('vaccine_name')->implode(', ') }}</td>
                    <td>{{ $reg->payment_method }}</td>
                    <td>{{ $reg->estimated_arrival?->format('H:i') ?? '-' }}</td>
                    <td>{{ ucfirst($reg->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" style="text-align:center;">Tidak ada data pendaftaran pada tanggal ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
