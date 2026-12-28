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
                        <h4>Estimasi Pelayanan</h4>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="table_id" class="table table-bordered table-hover table-striped table-condensed">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;">Durasi Pelayanan (Menit)</th>
                                        <th style="text-align: center;">Opsi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($serviceDurations as $duration)
                                        <tr>
                                            <td style="text-align: center;">{{ $duration->duration }} Menit</td>
                                            <td style="text-align: center;"><a
                                                    href="/admin/estimasi-pelayanan/{{ $duration->id }}/edit"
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
