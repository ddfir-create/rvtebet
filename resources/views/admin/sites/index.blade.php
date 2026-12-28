@extends('admin.layouts.main')

@section('content')
    <div class="page-heading d-flex justify-content-between align-items-center">
        <h3>Settings</h3>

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
                        <h4>Profil Situs</h4>
                    </div>

                    <div class="card-body">
                        <form action="/admin/sites/{{ $sites->id }}" method="POST" enctype="multipart/form-data">
                            @method('put')
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="logo">Logo Situs <span style="color: red">*</span></label><br>
                                        <img src="{{ asset('storage/' . $sites->logo) }}" alt="Logo"
                                            class="img-preview img-fluid mb-3 mt-2" id="preview"
                                            style="border-radius: 3px; max-height:200px; max-width:200px; overflow:hidden;">
                                        <input type="file" class="form-control" name="logo" id="logo"
                                            onchange="previewImage()">
                                        @error('logo')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="phone_number">Nomor HP <span style="color: red">*</span></label>
                                        <input type="number" class="form-control" name="phone_number"
                                            value="{{ $sites->phone_number }}">
                                        @error('phone_number')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="email">Email <span style="color: red">*</span></label>
                                        <input type="email" class="form-control" name="email"
                                            value="{{ $sites->email }}">
                                        @error('email')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="address">Alamat</label>
                                        <textarea class="form-control" name="address" id="address" cols="30" rows="5">
                                            {!! $sites->address !!}
                                        </textarea>
                                        @error('address')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary float-end">Update</button>
                        </form>
                    </div>

                </div>
        </section>
    </div>

    <!-- Preview Image -->
    <script>
        function previewImage() {
            preview.src = URL.createObjectURL(event.target.files[0]);
        }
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
    <!-- data saved failed / error  -->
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
