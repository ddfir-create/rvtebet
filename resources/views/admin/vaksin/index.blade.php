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
                        <h4>Data Vaksin</h4>
                        <a href="/admin/vaksin/create" class="btn icon icon-left btn-primary">
                            <i data-feather="plus-square"></i> Data
                        </a>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="table_id" class="table table-bordered table-hover table-striped table-condensed">
                                <thead>
                                    <tr>
                                        <th style="text-align: left;">No</th>
                                        <th style="text-align: left;">Kode Vaksin</th>
                                        <th style="text-align: left;">Nama Vaksin</th>
                                        <th style="text-align: left;">Stock</th>
                                        <th style="text-align: left;">Harga</th>
                                        <th style="text-align: left;">Hari ketersdiaan</th>
                                        <th style="text-align: left;">Deskripsi</th>
                                        <th style="text-align: left;">Opsi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($vaccines as $vaccine)
                                        <tr>
                                            <td style="text-align: left;">{{ $loop->iteration }}</td>
                                            <td style="text-align: left;">{{ $vaccine->vaccine_code }}</td>
                                            <td style="text-align: left;">{{ $vaccine->vaccine_name }}</td>
                                            <td style="text-align: left;">
                                                @if ($vaccine->stock == 'ada')
                                                    <div class="badge bg-success">{{ $vaccine->stock }}</div>
                                                @else
                                                    <div class="badge bg-danger">{{ $vaccine->stock }}</div>
                                                @endif
                                            </td>
                                            <td style="text-align: left;">Rp. {{ number_format($vaccine->price) }}</td>
                                            <td style="text-align: left;">
                                                {{ $vaccine->availabilities->pluck('day')->implode(', ') }}
                                            </td>

                                            <td style="text-align: left;">{!! $vaccine->description !!}</td>
                                            <td style="text-align: left;">
                                                <a href="/admin/vaksin/{{ $vaccine->id }}/edit"
                                                    class="btn icon btn-warning"><i class="bi bi-pencil"></i></a>
                                                <form id="{{ $vaccine->id }}" action="/admin/vaksin/{{ $vaccine->id }}"
                                                    method="POST" class="d-inline">
                                                    @method('delete')
                                                    @csrf
                                                    <button type="button" class="btn icon btn-danger swal-confirm"
                                                        data-form="{{ $vaccine->id }}"><i class="bi bi-x"></i></button>
                                                </form>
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
