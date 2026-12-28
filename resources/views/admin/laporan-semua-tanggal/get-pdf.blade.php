<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Laporan Semua Tanggal</title>
    <style>
        .heading {
            text-align: center;
        }

        .heading p,
        .heading h1 {
            margin: 0;
            padding: 0;
        }

        .container {
            text-align: center;
            margin: auto;
            position: relative;
        }

        .table-container {
            position: relative;
        }


        .column {
            text-align: center;
        }

        .row:after {
            content: "";
            display: table;
            clear: both;
        }

        table {
            margin: auto;
            width: 100%;
            margin-bottom: 20px;
        }

        tr {
            text-align: left;
        }

        table,
        th,
        td {
            border-collapse: collapse;
            border: 1px solid black;
        }

        th,
        td {
            padding: 2px;
        }

        th {
            background-color: gainsboro;
        }

        .coll {
            margin-bottom: 15%;
        }
    </style>
</head>

<body>
    <div class="heading">
        <table style="width: 100%; margin-top: 50px; border:none">
            <tr style="border:none">
                <td style="width: 20%; text-align: center; border:none">
                    <img src="data:image/png;base64,{{ $logo }}" alt="Logo"
                        style="width:120px; height:120px;">
                </td>
                <td style="width: 80%; text-align: center; border:none">
                    <h1 class="mb-0">RUMAH VAKSINASI KLINIK UTAMA</h1>
                    <p class="mb-0">{{ $sites->address }}</p>
                    <p class="mb-0">HP: {{ $sites->phone_number }}, Email: {{ $sites->email }}</p>
                </td>
            </tr>
        </table>
    </div>

    <div class="container">
        <div class="row">
            <div class="col">
                <hr style="width: 100%; height:2px; text-align: center; background-color:black;">

                <h3>Laporan Semua Tanggal Pendaftaran Vaksinasi</h3>
                <ul style="text-align:left">
                    <li>Filter Tanggal Mulai
                        : {{ \Carbon\Carbon::parse($start_date)->format('d-m-Y') }}</li>
                    <li>
                        Filter Tanggal Selesai
                        : {{ \Carbon\Carbon::parse($end_date)->format('d-m-Y') }}</li>
                    </li>
                </ul>
            </div>
            <div class="col">
                <table id="table_id" class="table table-bordered table-hover table-striped table-condensed">
                    <thead>
                        <tr>
                            <th style="text-align: center;">No</th>
                            <th style="text-align: center;">Nama</th>
                            <th style="text-align: left;">Nama</th>
                            <th style="text-align: center;">NIK/NO KK</th>
                            <th style="text-align: center;">Kode Registrasi</th>
                            <th style="text-align: center;">Jenis Pasien</th>
                            <th style="text-align: center;">Metode Pembayaran</th>
                            <th style="text-align: center;">Status</th>
                            <th style="text-align: center;">Jenis Vaksin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reportAllDate as $report)
                            <tr>
                                <td style="text-align: center;">{{ $loop->iteration }}</td>
                                <td style="text-align: center;">{{ $report->biodata->full_name }}</td>
                                <td style="text-align: left;">{{ $report->biodata->user->email }}</td>
                                <td style="text-align: center;">
                                    {{ $report->nik_number ?? ' - ' }}/{{ $report->kk_number ?? ' - ' }}
                                </td>
                                <td style="text-align: center;">{{ $report->registration_code }} / Urutan:
                                    {{ $report->queue_number }}</td>
                                <td style="text-align: center;">{{ $report->patient_type }}</td>
                                <td style="text-align: center;">{{ $report->payment_method }}</td>
                                <td style="text-align: center;">
                                    @if ($report->status == 'belum datang')
                                        <div class="badge bg-warning">
                                            {{ $report->status }}
                                        </div>
                                    @elseif ($report->status == 'sudah datang')
                                        <div class="badge bg-success">
                                            {{ $report->status }}
                                        </div>
                                    @else
                                        <div class="badge bg-danger">
                                            {{ $report->status }}
                                        </div>
                                    @endif
                                </td>

                                <td style="text-align: left;">
                                    @foreach ($report->vaccines as $vaccine)
                                        <ul>
                                            <li>{{ $vaccine->vaccine_name }}</li>
                                        </ul>
                                    @endforeach
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>
