@extends('layouts.main')

@section('content')
    <!-- Service Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                <h1>Jadwal Vaksinasi</h1>
                <p>Berikut adalah jadwal layanan rumah vaksinasi.</p>
            </div>

            <!-- Service Table -->
            <div class="table-responsive wow fadeInUp" data-wow-delay="0.5s">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th class="text-center">Hari</th>
                            <th class="text-center">Jam Buka</th>
                            <th class="text-center">Jam Tutup</th>
                            <th class="text-center">Jam Istirahat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($workingTimes as $workingTime)
                            <tr>
                                <td class="text-center">{{ $workingTime->day }}</td>
                                <td class="text-center">{{ $workingTime->open }}</td>
                                <td class="text-center">{{ $workingTime->closed }}</td>
                                <td class="text-center">{{ $workingTime->break_start }} - {{ $workingTime->break_finish }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
    <!-- Service End -->
@endsection
