@extends('layouts.main')

@section('content')
    <!-- Service Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                <h1>Data Vaksin</h1>
                <p>Berikut adalah data vaksin yang tersedia</p>
            </div>
            <div class="table-responsive wow fadeInUp" data-wow-delay="0.5s">
                <table id="table_id" class="table table-bordered table-striped table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>No</th>
                            <th>Kode Vaksin</th>
                            <th>Nama Vaksin</th>
                            <th>Deskripsi</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Hari Tersedia</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($vaccines as $key => $vaccine)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $vaccine->vaccine_code }}</td>
                                <td>{{ $vaccine->vaccine_name }}</td>
                                <td>{!! $vaccine->description !!}</td>
                                <td>Rp {{ number_format($vaccine->price, 0, ',', '.') }}</td>
                                <td>
                                    @if ($vaccine->stock === 'ada')
                                        <div class="badge bg-success">{{ ucfirst($vaccine->stock) }}</div>
                                    @else
                                        <div class="badge bg-danger">{{ ucfirst($vaccine->stock) }}</div>
                                    @endif
                                </td>

                                <td>
                                    @foreach ($vaccine->availabilities as $availability)
                                        <span class="badge bg-primary">{{ $availability->day }}</span>
                                    @endforeach
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Service End -->

    <!-- Initialize Datatable -->
    <script>
        $(document).ready(function() {
            $('#table_id').DataTable();
        });
    </script>
@endsection
