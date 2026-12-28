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
                        <h4>Edit Estimasi Pelayanan</h4>
                        <a href="/admin/estimasi-pelayanan" class="btn icon icon-left btn-secondary">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                    </div>

                    <div class="card-body">
                        <form action="/admin/estimasi-pelayanan/{{ $serviceDuration->id }}" method="POST"
                            enctype="multipart/form-data">
                            @method('put')
                            @csrf

                            <div class="mb-3">
                                <label for="duration" class="form-label">Estimasi Pelayanan</label>
                                <div class="input-group">
                                    <input type="number" id="duration" name="duration" class="form-control"
                                        value="{{ old('duration', $serviceDuration->duration) }}">
                                    <span class="input-group-text">Menit</span>
                                </div>
                                @error('duration')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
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
