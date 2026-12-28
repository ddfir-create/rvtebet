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
                        <h4>Edit Vaksin</h4>
                        <a href="/admin/vaksin" class="btn icon icon-left btn-secondary">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                    </div>

                    <div class="card-body">
                        <form action="/admin/vaksin/{{ $vaccine->id }}" method="POST" enctype="multipart/form-data">
                            @method('put')
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="vaccine_code" class="form-label">Kode Vaksin<span
                                                style="color: red">*</span></label>
                                        <input type="text" id="vaccine_code" name="vaccine_code" class="form-control"
                                            value="{{ old('vaccine_code', $vaccine->vaccine_code) }}">
                                        @error('vaccine_code')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="vaccine_name" class="form-label">Nama Vaksin<span
                                                style="color: red">*</span></label>
                                        <input type="text" id="vaccine_name" name="vaccine_name" class="form-control"
                                            value="{{ old('vaccine_name', $vaccine->vaccine_name) }}">
                                        @error('vaccine_name')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="price" class="form-label">Harga<span style="color: red">*</span></label>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text" id="basic-addon1">Rp.</span>
                                        <input type="text" id="price" name="price" class="form-control"
                                            value="{{ old('price', $vaccine->price) }}">
                                        @error('price')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="stock" class="form-label">Stock <span
                                                style="color: red">*</span></label>
                                        <select name="stock" id="stock" class="form-control">
                                            <option value="">-- Tentukan Stock --</option>
                                            <option value="ada"
                                                {{ old('stock', $vaccine->stock) == 'ada' ? 'selected' : '' }}>Ada</option>
                                            <option value="kosong"
                                                {{ old('stock', $vaccine->stock) == 'kosong' ? 'selected' : '' }}>Kosong
                                            </option>
                                        </select>
                                        @error('stock')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="day">Hari ketersediaan <span style="color: red">*</span></label>
                                    <select class="form-control js-example-basic-multiple" style="width: 100%"
                                        name="day[]" multiple="multiple">
                                        @foreach ($vaccineAvailabilities as $dayAvailability)
                                            <option value="{{ $dayAvailability->day }}"
                                                {{ in_array($dayAvailability->day, old('day', $vaccine->availabilities->pluck('day')->toArray())) ? 'selected' : '' }}>
                                                {{ $dayAvailability->day }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="description">Deskripsi<span style="color: red">*</span></label>
                                    <textarea class="form-control" name="description" id="description" cols="30" rows="10">{!! $vaccine->description !!}</textarea>
                                    @error('description')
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

    <!-- Select2 -->
    <script>
        $(document).ready(function() {
            $('.js-example-basic-multiple').select2({
                placeholdder: "Pilih hari ketersediaan"
            });
        });
    </script>

    <!-- Summernote Text Editor -->
    <script>
        $(document).ready(function() {
            $('#description').summernote({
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
