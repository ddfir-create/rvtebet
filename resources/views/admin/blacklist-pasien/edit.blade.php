@extends('admin.layouts.main')

@section('content')
    <div class="page-heading d-flex justify-content-between align-items-center">
        <h3>Manajemen Datat</h3>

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
                        <h4>Edit Data Blacklist</h4>
                        <a href="/admin/blacklist-pasien" class="btn icon icon-left btn-secondary">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                    </div>

                    <div class="card-body">
                        <form action="/admin/blacklist-pasien/{{ $blacklistPatient->id }}" method="POST"
                            enctype="multipart/form-data">
                            @method('put')
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="number" class="form-label">Numor<span
                                                style="color: red">*</span></label>
                                        <input type="text" id="number" name="number" class="form-control"
                                            value="{{ old('number', $blacklistPatient->number) }}">
                                        @error('number')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="patient_name" class="form-label">Nama Pasien<span
                                                style="color: red">*</span></label>
                                        <input type="text" id="patient_name" name="patient_name" class="form-control"
                                            value="{{ old('patient_name', $blacklistPatient->patient_name) }}">
                                        @error('patient_name')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="information">Alasan Blacklist<span style="color: red">*</span></label>
                                    <textarea class="form-control" name="information" id="information" cols="30" rows="10">
                                        {!! $blacklistPatient->information !!}
                                    </textarea>
                                    @error('information')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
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

    <!-- Summernote Text Editor -->
    <script>
        $(document).ready(function() {
            $('#information').summernote({
                height: 300,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['fontsize', ['fontsize']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                ]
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
