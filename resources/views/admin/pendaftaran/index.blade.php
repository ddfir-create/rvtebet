@extends('admin.layouts.main')

@section('content')
    <div class="page-heading d-flex justify-content-between align-items-center">
        <h3>Pendaftaran</h3>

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
                        <h4>Data Pendaftaran</h4>
                    </div>

                    <div class="card-body">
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
                                    @foreach ($registrations as $registration)
                                        <tr>
                                            <td style="text-align: left;">{{ $loop->iteration }}</td>
                                            <td style="text-align: left;">{{ $registration->biodata->full_name }}</td>
                                            <td style="text-align: left;">{{ $registration->biodata->user->email }}</td>
                                            <td style="text-align: left;">
                                                {{ $registration->nik_number ?? ' - ' }}/{{ $registration->kk_number ?? ' - ' }}
                                            </td>
                                            <td style="text-align: left;">{{ $registration->registration_code }} / Urutan:
                                                {{ $registration->queue_number }}</td>
                                            <td style="text-align: left;">{{ $registration->patient_type }}</td>
                                            <td style="text-align: left;">{{ $registration->payment_method }}</td>
                                            <td style="text-align: left;">
                                                @if ($registration->status == 'belum datang')
                                                    <div class="badge bg-warning">
                                                        {{ $registration->status }}
                                                    </div>
                                                @elseif ($registration->status == 'sudah datang')
                                                    <div class="badge bg-success">
                                                        {{ $registration->status }}
                                                    </div>
                                                @else
                                                    <div class="badge bg-danger">
                                                        {{ $registration->status }}
                                                    </div>
                                                @endif
                                            </td>

                                            <td style="text-align: left;">
                                                @foreach ($registration->vaccines as $vaccine)
                                                    <ul>
                                                        <li>{{ $vaccine->vaccine_name }}</li>
                                                    </ul>
                                                @endforeach
                                            </td>
                                            <td style="text-align: left;">
                                                <button
                                                    onclick="confirmAction('/admin/pendaftaran/{{ $registration->id }}/sudah-datang', 'Konfirmasi', 'Apakah Anda yakin peserta sudah datang?', 'success')"
                                                    class="btn icon btn-success mb-1">
                                                    <i class="bi bi-check-all"></i>
                                                </button>

                                                <button
                                                    onclick="confirmAction('/admin/pendaftaran/{{ $registration->id }}/tidak-datang', 'Konfirmasi', 'Apakah Anda yakin peserta tidak datang?', 'error')"
                                                    class="btn icon btn-danger mb-1">
                                                    <i class="bi bi-x-square"></i>
                                                </button>

                                                <button
                                                    onclick="confirmAction('/admin/pendaftaran/{{ $registration->id }}/whatsapp', 'Kirim Pesan', 'Apakah Anda ingin menghubungi peserta via WhatsApp?', 'warning')"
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
