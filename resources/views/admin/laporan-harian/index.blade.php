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
                        <h4>Laporan harian</h4>
                        <form action="{{ url('/admin/laporan-harian/get-pdf') }}" method="GET" target="_blank">
                            <input type="hidden" name="date" id="selectedDate"
                                value="{{ request('date', now()->format('Y-m-d')) }}">
                            <input type="hidden" name="status" id="selectedStatus" value="{{ request('status', '') }}">
                            <button type="submit" class="btn icon icon-left btn-danger">
                                <i data-feather="printer"></i> Cetak PDF
                            </button>
                        </form>

                    </div>

                    <div class="card-body">

                        <form method="GET" action="{{ url('/admin/laporan-harian') }}" class="mb-3">
                            <div class="row">
                                <!-- Filter Tanggal -->
                                <div class="col-md-4">
                                    <label for="date" class="form-label">Filter Tanggal</label>
                                    <input type="date" id="date" name="date" class="form-control"
                                        value="{{ request('date', $selectedDate) }}">
                                </div>

                                <!-- Filter Status -->
                                <div class="col-md-4">
                                    <label for="status" class="form-label">Filter Status</label>
                                    <select id="status" name="status" class="form-control">
                                        <option value="">Semua</option>
                                        <option value="belum datang"
                                            {{ request('status') == 'belum datang' ? 'selected' : '' }}>Belum Datang
                                        </option>
                                        <option value="sudah datang"
                                            {{ request('status') == 'sudah datang' ? 'selected' : '' }}>Sudah Datang
                                        </option>
                                        <option value="tidak datang"
                                            {{ request('status') == 'tidak datang' ? 'selected' : '' }}>Tidak Datang
                                        </option>
                                    </select>
                                </div>

                                <!-- Tombol Submit -->
                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary w-100 me-1">Filter</button>
                                    <a href="/admin/laporan-harian" class="btn btn-success w-100">Refresh</a>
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
                                    @foreach ($reportToday as $report)
                                        <tr>
                                            <td style="text-align: left;">{{ $loop->iteration }}</td>
                                            <td style="text-align: left;">{{ $report->biodata->full_name }}</td>
                                            <td style="text-align: left;">{{ $report->biodata->user->email }}</td>
                                            <td style="text-align: left;">
                                                {{ $report->nik_number ?? ' - ' }}/{{ $report->kk_number ?? ' - ' }}
                                            </td>
                                            <td style="text-align: left;">{{ $report->report_code }} / Urutan:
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


    <!-- data saved successfully  -->
    @if (session('success'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            const Toast = Swal.mixin({
                toast: true,
                position: "top-end",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });
            Toast.fire({
                icon: "success",
                title: "{{ session('success') }}"
            });
        </script>
    @endif
    @if (session('error'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            const Toast = Swal.mixin({
                toast: true,
                position: "top-end",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });
            Toast.fire({
                icon: "error",
                title: "{{ session('error') }}"
            });
        </script>
    @endif
@endsection
