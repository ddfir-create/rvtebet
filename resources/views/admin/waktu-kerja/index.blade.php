@extends('admin.layouts.main')

@section('content')
    <div class="page-heading d-flex justify-content-between align-items-center">
        <h3>Manajemen Data</h3>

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
                        <h4>Data Waktu Kerja</h4>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="table_id" class="table table-bordered table-hover table-striped table-condensed">
                                <thead>
                                    <tr>
                                        <th style="text-align: left;">No</th>
                                        <th style="text-align: left;">Hari</th>
                                        <th style="text-align: left;">Jam Buka</th>
                                        <th style="text-align: left;">Jam Tutup</th>
                                        <th style="text-align: left;">Jam Istirahat</th>
                                        <th style="text-align: left;">Durasi Istirahat</th>
                                        <th style="text-align: left;">Durasi Pelayanan Sehari</th>
                                        <th style="text-align: left;">Opsi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($workingTimes as $time)
                                        @php
                                            $breakDuration = \Carbon\Carbon::parse($time->break_start)->diffInMinutes(
                                                \Carbon\Carbon::parse($time->break_finish),
                                            );
                                            $serviceDuration =
                                                \Carbon\Carbon::parse($time->open)->diffInMinutes(
                                                    \Carbon\Carbon::parse($time->closed),
                                                ) - $breakDuration;
                                        @endphp
                                        <tr>
                                            <td style="text-align: left;">{{ $loop->iteration }}</td>
                                            <td style="text-align: left;">{{ $time->day }}</td>
                                            <td style="text-align: left;">{{ $time->open }}</td>
                                            <td style="text-align: left;">{{ $time->closed }}</td>
                                            <td style="text-align: left;">{{ $time->break_start }} -
                                                {{ $time->break_finish }}</td>
                                            <td style="text-align: left;">
                                                {{ floor($breakDuration / 60) }} jam {{ $breakDuration % 60 }} menit
                                            </td>
                                            <td style="text-align: left;">
                                                {{ floor($serviceDuration / 60) }} jam {{ $serviceDuration % 60 }} menit
                                            </td>
                                            <td style="text-align: left;">
                                                <a href="/admin/waktu-kerja/{{ $time->id }}/edit"
                                                    class="btn icon btn-warning">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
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
@endsection
