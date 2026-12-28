@extends('layouts.main')

@section('content')
    <!-- Appointment Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                <h1>Pendaftaran Online <br> Rumah Vaksinasi Tebet</h1>
            </div>

            <div class="alert alert-warning">
                Pemberitahuan! Untuk kedatangan WEEKDAY (Hari Kerja) disarankan mendaftar pada hari H kedatangan. Sedangkan
                untuk WEEKEND
                (Hari Libur) bisa mendaftar 3 hari sebelum kedatangan
                Untuk e-ICV Wajib mengunduh Aplikasi SATU SEHAT sebelum sampai Klinik kami
            </div>

            <form action="/pendaftaran-online" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-5">
                    <!-- Kalender -->
                    <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="bg-light rounded h-auto d-flex p-4">
                            <div class="w-100">
                                <div class="row mb-2">
                                    <div class="col-6">
                                        <p>Pilih hari & tangggal</p>
                                    </div>
                                    <div class="col-6">
                                        <a href="/jadwal">Cek Hari Ketersediaan Vaksin</a>
                                    </div>
                                </div>
                                <div id='calendar'></div>
                                <div class="row g-3 mt-4">
                                    <div class="col-12 col-sm-6">
                                        <label for="day">Hari dipilih</label>
                                        <input type="text" class="form-control border-0" id="day" name="day"
                                            value="{{ auth()->check() ? old('day', optional(auth()->user()->biodata)->day) : '' }}"
                                            style="height: 45px;" readonly>
                                        @error('day')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-12 col-sm-6">
                                        <label for="arrival_date">Tanggal dipilih</label>
                                        <input type="date" class="form-control border-0" id="date"
                                            name="arrival_date"
                                            value="{{ auth()->check() ? old('arrival_date', optional(auth()->user()->biodata)->arrival_date) : '' }}"
                                            style="height: 45px;" readonly>
                                        @error('arrival_date')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form -->
                    <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                        <div class="bg-light rounded h-100 p-4">
                            <p> <span style="color: red">*</span> Artinya form input wajib diisi!</p>
                            <div class="row g-3">
                                <div class="col-12 col-sm-6">
                                    <label for="full_name">Nama Lengkap<span style="color: red">*</span></label>
                                    <input type="text" class="form-control border-0" name="full_name"
                                        value="{{ auth()->check() ? old('full_name', optional(auth()->user()->biodata)->full_name) : '' }}"
                                        style="height: 45px;">
                                    @error('full_name')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label for="patient_type">Jenis pasien<span style="color: red">*</span></label>
                                    <select class="form-select border-0" name="patient_type" style="height: 45px;">
                                        <option value="">-- Pilih jenis pasien --</option>
                                        <option value="pasien baru">
                                            Pasien baru</option>
                                        <option value="pasien lama">
                                            Pasien lama</option>
                                    </select>
                                    @error('patient_type')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label for="date_of_birth">Tanggal lahir<span style="color: red">*</span></label>
                                    <input type="date" class="form-control border-0" name="date_of_birth"
                                        placeholder="Tanggal Lahir*"
                                        value="{{ auth()->check() ? old('date_of_birth', optional(auth()->user()->biodata)->date_of_birth) : '' }}"
                                        style="height: 45px;">
                                    @error('date_of_birth')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label for="assurance_name">Nama Asuransi</label>
                                    <input type="text" class="form-control border-0" name="assurance_name"
                                        value="{{ auth()->check() ? old('assurance_name', optional(auth()->user()->biodata)->assurance_name) : '' }}"
                                        style="height: 45px;">
                                    @error('assurance_name')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label for="whatsapp_number">No. Whatsapp <span style="color: red">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">+</span>
                                        <input type="number" class="form-control border-0" name="whatsapp_number"
                                            placeholder="contoh:6281929100212"
                                            value="{{ auth()->check() ? old('whatsapp_number', optional(auth()->user()->biodata)->whatsapp_number) : '62' }}"
                                            style="height: 45px;">
                                    </div>
                                    @error('whatsapp_number')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label for="email">Email <span style="color: red">*</span>
                                    </label>
                                    <input type="email" class="form-control border-0" name="email" id="email"
                                        value="{{ old('email', auth()->user()->email ?? '') }}" style="height: 45px;"
                                        readonly>
                                    @error('email')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>


                                <div class="col-12 col-sm-6">
                                    <label for="nik_number">NIK</label>
                                    <input type="number" class="form-control border-0" name="nik_number"
                                        id="nik_number"
                                        value="{{ auth()->check() ? old('nik_number', optional(auth()->user()->biodata)->nik) : '' }}"
                                        style="height: 45px;">
                                    @error('nik_number')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label for="kk_number">No. KK</label>
                                    <input type="number" class="form-control border-0" name="kk_number" id="kk_number"
                                        value="{{ auth()->check() ? old('kk_number', optional(auth()->user()->biodata)->kk_number) : '' }}"
                                        style="height: 45px;">
                                    @error('kk_number')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label for="parent_name">Nama orang tua</label>
                                    <input type="text" class="form-control border-0" name="parent_name"
                                        value="{{ auth()->check() ? old('parent_name', optional(auth()->user()->biodata)->parent_name) : '' }}"
                                        style="height: 45px;">
                                    @error('parent_name')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label for="parent_nik_number">NIK orang tua</label>
                                    <input type="number" class="form-control border-0" name="parent_nik_number"
                                        id="parent_nik_number"
                                        value="{{ auth()->check() ? old('parent_nik_number', optional(auth()->user()->biodata)->parent_nik) : '' }}"
                                        style="height: 45px;">
                                    @error('parent_nik_number')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 col-sm-6">
                                    <label for="payment_method">Metode Pembayaran<span style="color: red">*</span></label>
                                    <select class="form-select border-0" name="payment_method" style="height: 45px;">
                                        <option value=""> Jenis Pembayaran </option>
                                        <option value="Tunai">
                                            Tunai</option>
                                        <option value="Transfer Bank">
                                            Transfer Bank</option>
                                        <option value="QRIS">
                                            QRIS</option>
                                        <option value="Mobile Banking">
                                            Mobile Banking</option>
                                    </select>
                                    @error('payment_method')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="container">
                                    <div class="col-12">
                                        <label for="vaccines">Jenis Vaksin<span style="color: red">*</span></label>
                                        <div id="vaccineFormContainer">
                                            <div class="d-flex align-items-center mb-2 vaccine-form">
                                                <select class="form-select js-example-basic-single" id="vaccineSelect"
                                                    name="vaccines[]" style="height: 100%;">
                                                    <option value="">-- Pilih Vaksin --</option>
                                                    @foreach ($vaccines as $vaccine)
                                                        <option value="{{ $vaccine->id }}">{{ $vaccine->vaccine_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <button type="button" class="btn btn-success ms-2 addVaccine">+</button>
                                            </div>
                                            @error('vaccines')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="alert alert-warning d-none" id="vaccineAlert">
                                        <p>Wajib mengunduh Aplikasi SATU SEHAT sebelum sampai klinik kami, Wajib membawa
                                            fotocopy KTP dan fotocopy paspor (apabila ada).</p>
                                    </div>
                                </div>


                                <div class="col-12">
                                    <label for="notes">Catatan (opsional)</label>
                                    <textarea class="form-control border-0" rows="5" name="notes">{{ old('notes') }}</textarea>
                                    @error('notes')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    @auth
                                        <button class="btn btn-success w-100 py-3" type="submit">Daftar</button>
                                    @else
                                        <a href="/login" class="btn btn-warning w-100 py-3">Login/Register sebelum
                                            mendaftar!</a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>

    <!-- Appointment End -->

    <!-- if login success -->
    @if (session('success'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            const Toast = Swal.mixin({
                toast: true,
                position: "top-end",
                showConfirmButton: false,
                timer: null,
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

    <!-- Full Calendar -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // get data holiday
            fetch('https://dayoffapi.vercel.app/api')
                .then(response => response.json())
                .then(holidays => {
                    const holidaysArray = holidays.map(holiday => holiday.tanggal);

                    let calendarEl = document.getElementById('calendar');
                    let calendar = new FullCalendar.Calendar(calendarEl, {
                        initialView: 'dayGridMonth',
                        selectable: true,
                        validRange: {
                            start: moment().format('YYYY-MM-DD')
                        },
                        locale: 'id',
                        dateClick: function(info) {
                            const selectedDate = info.dateStr;
                            const isHoliday = holidaysArray.includes(selectedDate)
                            if (isHoliday) {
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
                                    icon: "warning",
                                    title: "Tanggal tidak dapat dipilih karena bertepatan hari Minggu atau libur nasional"
                                });
                                return;
                            }

                            $("#date").val(info.dateStr);
                            const dayOfWeek = moment(info.date).format(
                                'dddd');
                            const daysInIndonesian = {
                                "Sunday": "Minggu",
                                "Monday": "Senin",
                                "Tuesday": "Selasa",
                                "Wednesday": "Rabu",
                                "Thursday": "Kamis",
                                "Friday": "Jumat",
                                "Saturday": "Sabtu"
                            };
                            const selectedDay = daysInIndonesian[dayOfWeek];
                            $("#day").val(selectedDay);

                            $.ajax({
                                url: "/pendaftaran-online",
                                method: "GET",
                                data: {
                                    day: selectedDay
                                },
                                success: function(response) {
                                    console.log(response);
                                    $("#vaccineSelect").html(response.vaccinesHtml);
                                },
                                error: function(xhr) {
                                    console.error(xhr.responseText);
                                }
                            });
                        },
                        selectAllow: function(selectInfo) {
                            return !holidaysArray.includes(moment(selectInfo.start).format(
                                'YYYY-MM-DD'));
                        },
                        dayCellDidMount: function(info) {
                            let currentDate = moment(info.date).format('YYYY-MM-DD');

                            // holiday
                            if (holidaysArray.includes(currentDate)) {
                                info.el.style.backgroundColor = '#ff8686';
                                info.el.classList.add('holiday');
                            }



                        }
                    });

                    calendar.render();


                })
                .catch(error => {
                    console.error('Error fetching holiday data:', error);
                });
        });
    </script>

    <!-- Select2 Jquery -->
    <script>
        $(document).ready(function() {
            $('.js-example-basic-single').select2();
        });
    </script>

    <!-- Dynamic form select vaccine -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let vaccineContainer = document.getElementById("vaccineFormContainer");
            let vaccineAlert = document.getElementById("vaccineAlert");

            function checkVaccineSelection() {
                let selectedValues = Array.from(document.querySelectorAll('.vaccineSelect')).map(select => select
                    .value);
                if (selectedValues.some(value => value !== "")) {
                    vaccineAlert.classList.remove("d-none");
                } else {
                    vaccineAlert.classList.add("d-none");
                }
            }

            vaccineContainer.addEventListener("click", function(event) {
                if (event.target.classList.contains("addVaccine")) {
                    let newVaccineForm = document.createElement("div");
                    newVaccineForm.classList.add("d-flex", "align-items-center", "mb-2", "vaccine-form");
                    newVaccineForm.innerHTML = `
                    <select class="form-select vaccineSelect" name="vaccines[]" style="height: 100%;">
                        <option value="">-- Pilih Vaksin --</option>
                        @foreach ($vaccines as $vaccine)
                            <option value="{{ $vaccine->id }}">{{ $vaccine->vaccine_name }}</option>
                        @endforeach
                    </select>
                    <button type="button" class="btn btn-danger ms-2 removeVaccine">X</button>
                `;
                    vaccineContainer.appendChild(newVaccineForm);
                }
            });

            vaccineContainer.addEventListener("click", function(event) {
                if (event.target.classList.contains("removeVaccine")) {
                    event.target.parentElement.remove();
                    checkVaccineSelection();
                }
            });

            vaccineContainer.addEventListener("change", function(event) {
                if (event.target.classList.contains("vaccineSelect")) {
                    checkVaccineSelection();
                }
            });
        });
    </script>

    <!-- NIK vaklidation length number -->
    <script>
        document.getElementById('nik_number').addEventListener('input', function(e) {
            if (this.value.length > 16) {
                this.value = this.value.slice(0, 16);
            }
        });

        document.getElementById('kk_number').addEventListener('input', function(e) {
            if (this.value.length > 16) {
                this.value = this.value.slice(0, 16);
            }
        });

        document.getElementById('parent_nik_number').addEventListener('input', function(e) {
            if (this.value.length > 16) {
                this.value = this.value.slice(0, 16);
            }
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
    @if (session('estimated_arrival'))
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
                title: "{{ session('estimated_arrival') }}"
            });
        </script>
    @endif

    <!-- Alert show -->
    <script>
        $(document).ready(function() {
            $('#vaccineSelect').select2();

            $('#vaccineSelect').on('select2:select', function() {
                let alertBox = document.getElementById("vaccineAlert");
                alertBox.classList.remove("d-none");
            });

            $('#vaccineSelect').on('select2:unselect', function() {
                let alertBox = document.getElementById("vaccineAlert");
                alertBox.classList.add("d-none");
            });
        });
    </script>

    <!-- Detail registration modal alert -->
    @if (session('registration'))
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    title: "Pendaftaran Berhasil!",
                    html: `
                        <div style="text-align: left; font-size: 16px;">
                            <table style="width: 100%; border-collapse: collapse;">
                                <tr>
                                    <td style="padding: 8px;"><strong>Kode Pendaftaran</strong></td>
                                    <td style="padding: 8px;">: {{ session('registration')->registration_code }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px;"><strong>Hari</strong></td>
                                    <td style="padding: 8px;">: {{ session('registration')->day }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px;"><strong>Tanggal Kedatangan</strong></td>
                                    <td style="padding: 8px;">: {{ session('registration')->arrival_date }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px;"><strong>Jenis Pasien</strong></td>
                                    <td style="padding: 8px;">: {{ session('registration')->patient_type }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px;"><strong>Metode Pembayaran</strong></td>
                                    <td style="padding: 8px;">: {{ session('registration')->payment_method }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px;"><strong>No. Antrian</strong></td>
                                    <td style="padding: 8px;">: {{ session('registration')->queue_number }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px;"><strong>Estimasi Kedatangan</strong></td>
                                    <td style="padding: 8px;">: {{ session('registration')->estimated_arrival }}</td>
                                </tr>
                            </table>
                        </div>
                    `,
                    icon: "success",
                    confirmButtonText: "OK",
                    backdrop: true,
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    customClass: {
                        popup: 'swal2-popup-custom'
                    },
                    timer: null,
                });
            });
        </script>
    @endif
@endsection
