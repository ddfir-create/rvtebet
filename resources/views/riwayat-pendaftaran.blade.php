@extends('layouts.main')

@section('content')
    <!-- Appointment Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                <h1>Riwayat Pendaftaran</h1>
            </div>

            <div class="row">
                <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="bg-light rounded h-auto p-4">
                        <h4 class="mb-4 text-primary"><i class="bi bi-person-circle"></i> Edit Biodata</h4>
                        <form action="/riwayat-pendaftaran/{{ optional($biodata)->id }}/edit" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-2">
                                <label for="full_name" class="form-label"><strong>Nama Lengkap <span
                                            style="color: red">*</span></strong></label>
                                <input type="text" class="form-control" id="full_name" name="full_name"
                                    value="{{ $biodata->full_name ?? 'Data belum ditambahkan' }} ">
                                @error('full_name')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-2">
                                <label for="date_of_birth" class="form-label"><strong>Tgl. Lahir <span
                                            style="color: red">*</span></strong></label>
                                <input type="date" class="form-control" id="date_of_birth" name="date_of_birth"
                                    value="{{ $biodata->date_of_birth ?? 'Data belum ditambahkan' }}">
                                @error('date_of_birth')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-2">
                                <label for="whatsapp_number" class="form-label"><strong>Nomor Whatsapp <span
                                            style="color: red">*</span></strong></label>
                                <input type="tel" class="form-control" id="whatsapp_number" name="whatsapp_number"
                                    value="{{ $biodata->whatsapp_number ?? 'Data belum ditambahkan' }}">
                                @error('whatsapp_number')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-2">
                                <label for="nik_number" class="form-label"><strong>NIK</strong></label>
                                <input type="text" class="form-control" id="nik_number" name="nik_number"
                                    value="{{ $biodata->nik_number ?? '' }}">
                                @error('nik_number')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-2">
                                <label for="kk_number" class="form-label"><strong>Nomor KK</strong></label>
                                <input type="text" class="form-control" id="kk_number" name="kk_number"
                                    value="{{ $biodata->kk_number ?? '' }}">
                                @error('kk_number')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-2">
                                <label for="parent_name" class="form-label"><strong>Nama Orang Tua</strong></label>
                                <input type="text" class="form-control" id="parent_name" name="parent_name"
                                    value="{{ $biodata->parent_name ?? '' }}">
                                @error('parent_name')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-2">
                                <label for="parent_nik_number" class="form-label"><strong>NIK Orang Tua</strong></label>
                                <input type="text" class="form-control" id="parent_nik_number" name="parent_nik_number"
                                    value="{{ $biodata->parent_nik_number ?? '' }}">
                                @error('parent_nik_number')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3" type="submit">Perbarui Data</button>
                            </div>
                        </form>
                    </div>
                </div>


                <div class="col-lg-8 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item bg-light rounded h-100 p-4 shadow">
                        <h4 class="mb-4 text-primary"><i class="bi bi-card-list"></i> Riwayat Pendaftaran</h4>

                        @forelse ($registrations as $registration)
                            <div class="card mb-2 border-0 shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title text-dark d-flex align-items-center">
                                        <h5 class="card-title text-dark d-flex justify-content-between align-items-center">
                                            <span><i class="bi bi-hash"></i> {{ $registration->registration_code }}</span>
                                            @if ($registration->status == 'sudah datang')
                                                <span class="badge bg-success float-end">Sudah Datang</span>
                                            @elseif ($registration->status == 'belum datang')
                                                <span class="badge bg-warning text-dark float-end">Belum Datang</span>
                                            @else
                                                <span class="badge bg-danger float-end">Tidak Datang</span>
                                            @endif
                                        </h5>

                                    </h5>

                                    <table class="table table-borderless">
                                        <tbody>
                                            <tr>
                                                <td><strong><i class="bi bi-file-medical"></i> Jenis Vaksin</strong>
                                                </td>
                                                <td>:</td>
                                                <td>
                                                    @foreach ($registration->vaccines as $vaccine)
                                                        <span class="badge bg-primary">{{ $vaccine->vaccine_name }}</span>
                                                    @endforeach
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong><i class="bi bi-calendar-event"></i> Tanggal Kedatangan</strong>
                                                </td>
                                                <td>:</td>
                                                <td>{{ $registration->day }},
                                                    {{ \Carbon\Carbon::parse($registration->arrival_date)->format('d M Y') }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong><i class="bi bi-alarm"></i> Estimasi
                                                        Waktu</strong>
                                                </td>
                                                <td>:</td>
                                                <td>{{ \Carbon\Carbon::parse($registration->estimated_arrival)->format('H:i') }}
                                                    WIB
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong><i class="bi bi-list-ol"></i> Urutan Antrian</strong>
                                                </td>
                                                <td>:</td>
                                                <td>{{ $registration->queue_number }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong><i class="bi bi-person-check"></i> Tipe Pasien</strong></td>
                                                <td>:</td>
                                                <td>{{ ucfirst($registration->patient_type) }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong><i class="bi bi-credit-card"></i> Metode Pembayaran</strong>
                                                </td>
                                                <td>:</td>
                                                <td>{{ $registration->payment_method }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong><i class="bi bi-credit-card-2-back"></i> Asuransi</strong>
                                                </td>
                                                <td>:</td>
                                                <td>{{ $registration->assurance_name ?? 'Tidak ada' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong><i class="bi bi-book"></i> Catatan</strong>
                                                </td>
                                                <td>:</td>
                                                <td>{{ $registration->notes ?? 'Tidak ada' }}</td>
                                            </tr>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted text-center">Belum ada riwayat pendaftaran.</p>
                        @endforelse
                    </div>

                    <div class="paginate mt-3">
                        {{ $registrations->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Appointment End -->

    <!-- Error validatiion input with toast alert -->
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
    @elseif (session('success'))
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
@endsection
