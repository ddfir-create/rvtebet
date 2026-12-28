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
                        <h4>Edit Data Waktu kerja</h4>
                        <a href="/admin/waktu-kerja" class="btn icon icon-left btn-secondary">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                    </div>

                    <div class="card-body">
                        <form action="/admin/waktu-kerja/{{ $workingTime->id }}" method="POST"
                            enctype="multipart/form-data">
                            @method('put')
                            @csrf

                            <div class="mb-3">
                                <label for="day" class="form-label">Hari</label>
                                <input type="text" id="day" name="day" class="form-control"
                                    value="{{ old('day', $workingTime->day) }}" disabled>
                                @error('day')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="open" class="form-label">Jam Buka <span
                                                style="color: red">*</span></label>
                                        <input type="text" id="open" name="open" class="form-control timepicker"
                                            value="{{ old('open', $workingTime->open) }}">
                                        @error('open')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="closed" class="form-label">Jam Tutup <span
                                                style="color: red">*</span></label>
                                        <input type="text" id="closed" name="closed" class="form-control timepicker"
                                            value="{{ old('closed', $workingTime->closed) }}">
                                        @error('closed')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="break_start" class="form-label">Jam Mulai Istirahat <span
                                                style="color: red">*</span></label>
                                        <input type="text" id="break_start" name="break_start"
                                            class="form-control timepicker"
                                            value="{{ old('break_start', $workingTime->break_start) }}">
                                        @error('break_start')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="break_finish" class="form-label">Jam Selesai Istirahat <span
                                                style="color: red">*</span></label>
                                        <input type="text" id="break_finish" name="break_finish"
                                            class="form-control timepicker"
                                            value="{{ old('break_finish', $workingTime->break_finish) }}">
                                        @error('break_finish')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>


                            <button type="submit" class="btn icon icon-left btn-primary float-end">
                                <i data-feather="save"></i>Update
                            </button>
                        </form>
                    </div>
                </div>
        </section>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            flatpickr(".timepicker", {
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i",
                time_24hr: true
            });
        });
    </script>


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
    @endif
@endsection
