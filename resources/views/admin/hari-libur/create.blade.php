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
                        <h4>Tambah Data Hari Libur</h4>
                        <a href="/admin/hari-libur" class="btn icon icon-left btn-secondary">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                    </div>

                    <div class="card-body">
                        <form action="/admin/hari-libur" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="mb-3">
                                    <label for="holiday" class="form-label">Hari libur<span
                                            style="color: red">*</span></label>
                                    <input type="date" id="holiday" name="holiday" class="form-control"
                                        value="{{ old('holiday') }}">
                                    @error('holiday')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>


                                <div class="mb-3">
                                    <label for="information">Alasan Hari libur <i>(opsional)</i></label>
                                    <input type="text" name="information" class="form-control">
                                    @error('information')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <button type="submit" class="btn icon icon-left btn-primary float-end">
                                <i data-feather="save"></i>Simpan
                            </button>
                        </form>
                    </div>
                </div>
        </section>
    </div>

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
