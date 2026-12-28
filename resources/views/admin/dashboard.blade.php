@extends('admin.layouts.main')

@section('content')
    <div class="page-heading d-flex justify-content-between align-items-center">
        <h3>Admin Dashboard</h3>

        <div class="clock">
            <button type="button" class="btn btn-outline-primary">
                {{ Carbon\Carbon::now()->translatedFormat('H:i  |  l, d F Y') }}
            </button>
        </div>
    </div>

    <div class="page-content">
        <div class="alert alert-light-success color-success"><i class="bi bi-check-circle"></i> Selamat datang
            {{ auth()->user()->name }}, di dashboard
            website</div>
        <section class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-4">
                        <a href="/admin/vaksin">
                            <div class="card">
                                <div class="card-body px-4 py-4-5">
                                    <div class="row">
                                        <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                            <div class="stats-icon purple mb-2">
                                                <i class="fa fa-kit-medical"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                            <h6 class="text-muted font-semibold">Data Vaksin</h6>
                                            <h6 class="font-extrabold mb-0">{{ $vaccineCount }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="/admin/blacklist-pasien">
                            <div class="card">
                                <div class="card-body px-4 py-4-5">
                                    <div class="row">
                                        <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                            <div class="stats-icon green mb-2">
                                                <i class="fa fa-user-xmark"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                            <h6 class="text-muted font-semibold">Data Blacklist</h6>
                                            <h6 class="font-extrabold mb-0">
                                                {{ $blackListCount }}<h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="/admin/pendaftaran">
                            <div class="card">
                                <div class="card-body px-4 py-4-5">
                                    <div class="row">
                                        <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                            <div class="stats-icon blue mb-2">
                                                <i class="fa fa-solid fa-users-between-lines"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                            <h6 class="text-muted font-semibold">Pendaftar Hari Ini</h6>
                                            <h6 class="font-extrabold mb-0">{{ $registrationNow }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                Grafik Jumlah Pasien Setiap Bulan
                            </div>
                            <div class="card-body px-4 py-4-5">
                                <canvas id="chart"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                Grafik Kehadiran Pasien Hari Ini
                            </div>
                            <div class="card-body px-4 py-4-5">
                                <canvas id="chart1"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </section>
    </div>

    <!-- Chart JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- chart patients count at monthly -->
    <script>
        const dataMonthly = {
            labels: @json($months),
            datasets: [{
                    label: 'Jumlah Pasien',
                    type: 'bar',
                    data: @json($visits),
                    backgroundColor: 'rgba(255, 99, 132, 0.5)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1,
                    yAxisID: 'y',
                },
                {
                    label: 'Tren Pasien',
                    type: 'line',
                    data: @json($visits),
                    borderColor: 'rgb(54, 162, 235)',
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    fill: false,
                    tension: 0.4,
                    pointRadius: 5,
                    pointBackgroundColor: 'rgb(54, 162, 235)',
                    yAxisID: 'y',
                }
            ]
        };
        const configMonthly = {
            type: 'bar',
            data: dataMonthly,
            options: {
                responsive: true,
                plugins: {
                    title: {
                        display: true,
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        precision: 0,
                        stepSize: 1,
                        ticks: {
                            callback: function(value) {
                                if (value % 1 === 0) {
                                    return value;
                                }
                            }
                        },
                        stacked: true
                    }
                }
            }
        };

        const ctx = document.getElementById('chart').getContext('2d');
        const chart = new Chart(ctx, configMonthly);
    </script>

    <!-- Chart status patients on this day -->
    <script>
        const dataStatus = {
            labels: @json($arrivalStatus),
            datasets: [{
                label: 'Jumlah  ',
                data: @json($statusCount),
                backgroundColor: [
                    'rgb(255, 99, 132)',
                    'rgb(54, 162, 235)',
                    'rgb(255, 205, 86)'
                ],
                hoverOffset: 4
            }]
        };
        const configStatus = {
            type: 'doughnut',
            data: dataStatus,
        };
        const ctx1 = document.getElementById('chart1').getContext('2d');
        const chart1 = new Chart(ctx1, configStatus);
    </script>


    <!-- if login success -->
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
