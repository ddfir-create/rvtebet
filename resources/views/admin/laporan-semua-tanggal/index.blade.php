@extends('admin.layouts.main')

@section('content')
    <div class="page-heading d-flex justify-content-between align-items-center">
        <h3>Laporan</h3>

        <div class="clock">
            <button type="button" class="btn btn-outline-primary">
                {{ Carbon\Carbon::now()->translatedFormat('H:i  |  l, d F Y') }}
            </button>
        </div>
    </div>

    <div class="page-content">
        <section class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>Laporan Semua Tanggal</h4>
                        <form id="pdfForm" action="{{ url('/admin/laporan-semua-tanggal/get-pdf') }}" method="GET"
                            target="_blank">
                            <input type="hidden" name="start_date" id="start_date" value="{{ $start_date ?? '' }}">
                            <input type="hidden" name="end_date" id="end_date" value="{{ $end_date ?? '' }}">

                            <button type="submit" class="btn icon icon-left btn-danger">
                                <i data-feather="printer"></i> Cetak PDF
                            </button>
                        </form>
                    </div>

                    <div class="card-body">

                        <form method="GET" action="{{ url('/admin/laporan-semua-tanggal') }}" class="mb-3">
                            <div class="row">
                                <!-- Filter Tanggal -->
                                <div class="col-md-4">
                                    <label for="date" class="form-label">Tanggal Mulai</label>
                                    <input type="date" id="start_date" name="start_date" class="form-control"
                                        value="{{ request('start_date', $start_date) }}">
                                </div>

                                <!-- Filter Status -->
                                <div class="col-md-4">
                                    <label for="date" class="form-label">Tanggal Selesai</label>
                                    <input type="date" id="end_date" name="end_date" class="form-control"
                                        value="{{ request('end_date', $end_date) }}">
                                </div>

                                <!-- Tombol Submit -->
                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary w-100 me-1">Filter</button>
                                    <a href="/admin/laporan-semua-tanggal" class="btn btn-success w-100">Refresh</a>
                                </div>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table id="table_id" class="table table-bordered table-hover table-striped table-condensed">
                                <thead>
                                    <tr>
                                        <th style="text-align: left;">No</th>
                                        <th style="text-align: left;">Nama</th>
                                        <th style="text-align: left;">Email</th>
                                        <th style="text-align: left;">NIK/NO KK</th>
                                        <th style="text-align: left;">Kode Registrasi</th>
                                        <th style="text-align: left;">Jenis Pasien</th>
                                        <th style="text-align: left;">Metode Pembayaran</th>
                                        <th style="text-align: left;">Status</th>
                                        <th style="text-align: left;">Jenis Vaksin</th>
                                        <th style="text-align: left;">Opsi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($reportAllDate as $report)
                                        <tr>
                                            <td style="text-align: left;">{{ $loop->iteration }}</td>
                                            <td style="text-align: left;">{{ $report->biodata->full_name }}</td>
                                            <td style="text-align: left;">{{ $report->biodata->user->email }}</td>
                                            <td style="text-align: left;">
                                                {{ $report->nik_number ?? ' - ' }}/{{ $report->kk_number ?? ' - ' }}
                                            </td>
                                            <td style="text-align: left;">{{ $report->registration_code }} / Urutan:
                                                {{ $report->queue_number }}</td>
                                            <td style="text-align: left;">{{ $report->patient_type }}</td>
                                            <td style="text-align: left;">{{ $report->payment_method }}</td>
                                            <td style="text-align: left;">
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
                                            <td style="text-align: left;">
                                                <button
                                                    onclick="confirmAction('/admin/laporan-harian/{{ $report->id }}/sudah-datang', 'Konfirmasi', 'Apakah Anda yakin peserta sudah datang?', 'success')"
                                                    class="btn icon btn-success mb-1">
                                                    <i class="bi bi-check-all"></i>
                                                </button>

                                                <button
                                                    onclick="confirmAction('/admin/laporan-harian/{{ $report->id }}/tidak-datang', 'Konfirmasi', 'Apakah Anda yakin peserta tidak datang?', 'error')"
                                                    class="btn icon btn-danger mb-1">
                                                    <i class="bi bi-x-square"></i>
                                                </button>

                                                <button
                                                    onclick="confirmAction('/admin/laporan-harian/{{ $report->id }}/whatsapp', 'Kirim Pesan', 'Apakah Anda ingin menghubungi peserta via WhatsApp?', 'warning')"
                                                    class="btn icon btn-warning mb-1">
                                                    <i class="bi bi-whatsapp"></i>
                                                </button>
                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
        </section>
    </div>

    <!-- Datatabale -->
    <script>
        $(document).ready(function() {
            $('#table_id').DataTable();
        });
    </script>


    <!-- Confirmation -->
    <script>
        function confirmAction(url, title, text, icon) {
            Swal.fire({
                title: title,
                text: text,
                icon: icon,
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Lanjutkan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        }
    </script>


    <!-- filter start date & end date   -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.getElementById("pdfForm").onsubmit = function(event) {
            var startDate = document.getElementById("start_date").value;
            var endDate = document.getElementById("end_date").value;

            if (!startDate || !endDate) {
                event.preventDefault(); // Mencegah form dikirim
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Harap pilih rentang tanggal sebelum mencetak PDF!',
                });
                return false; // Pastikan form tidak dikirim
            }
        };
    </script>
@endsection
