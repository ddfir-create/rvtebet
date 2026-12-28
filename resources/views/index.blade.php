@extends('layouts.main')

@section('content')
    <!-- Header Start -->
    <div class="container header bg-white mb-5">
        <div class="row g-0 align-items-center wow animate__fadeIn" data-wow-delay="0.5s">

            <!-- Bagian Teks -->
            <div class="col-lg-6 p-1">
                <h1 class="display-4 mb-4">Rumah Vaksinasi Tebet</h1>
                <p class="mb-4">
                    Daftarkan diri Anda untuk layanan imunisasi lengkap bagi anak dan dewasa dengan harga terjangkau, kini
                    lebih mudah dan praktis melalui sistem pendaftaran online kami!
                </p>
                <a href="/pendaftaran-online" class="btn btn-success mb-4">Daftar Online</a>
                <div class="row mt-5">
                    <div class="col-sm-4 text-center">
                        <i class="fa fa-mobile fa-2x text-success"></i>
                        <p class="mt-2">Kemudahan Akses</p>
                    </div>
                    <div class="col-sm-4 text-center">
                        <i class="fa fa-business-time fa-2x text-success"></i>
                        <p class="mt-2">Hemat Waktu</p>
                    </div>
                    <div class="col-sm-4 text-center">
                        <i class="fa fa-info fa-2x text-success"></i>
                        <p class="mt-2">Informasi Lengkap</p>
                    </div>
                </div>
            </div>
            <!-- Bagian Gambar -->
            <div class="col-lg-6 text-center">
                <img class="img-fluid" src="/assets/img/bg.png" alt="Healthcare Illustration">
            </div>
        </div>
    </div>

    <!-- About Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                    <div class="d-flex flex-column">
                        <img class="img-fluid rounded align-self-end" src="/assets/img/how-to.jpg" alt="">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                    <p class="d-inline-block border rounded-pill py-1 px-4">Pendaftaran Online</p>
                    <h1 class="mb-4">Tata Cara Pendaftaran Online</h1>
                    <p>Pendaftaran online vaksinasi memberikan kemudahan bagi masyarakat untuk mendaftar vaksinasi kapan
                        saja & dimana saja tanpa
                        harus antri.</p>
                    <ol>
                        <li>Masuk ke akun anda atau buat akun baru jika belum terdaftar.</li>
                        <li>Pilih menu pendaftaran online.</li>
                        <li>Pilih tanggal yang sesuai dengan jadwal yang tersedia untuk vaksinasi.</li>
                        <li>Tentukan jenis vaksin yang ingin anda terima sesuai kebutuhan</li>
                        <li>Masukkan data diri anda.</li>
                        <li>Periksa ringkasan pendaftaran kemudian konfirmasi pendaftaran.</li>
                        <li>Pastikan anda datang tepat waktu pada jam & tanggal yang telah dipilih untuk vaksinasi.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    <!-- Service Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                <p class="d-inline-block border rounded-pill py-1 px-4">Layanan</p>
                <h1>Vaksinasi</h1>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item bg-light rounded h-auto p-5" onclick="toggleDetails('vaksinasi-pranikah')"
                        style="cursor: pointer;">
                        <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle mb-4"
                            style="width: 65px; height: 65px;">
                            <i class="fa fa-hand-holding-heart text-success fs-4"></i>
                        </div>
                        <h4 class="mb-3">Vaksinasi Pra Nikah</h4>
                        <p class="mb-4">Pencegahan terjadinya penyakit pada ibu hamil dan calon bayi yang akan
                            dikandungnya nanti....</p>
                        <div id="vaksinasi-pranikah" class="details" style="display: none;">
                            <p style="text-align:justify;">
                                Beberapa vaksin ini diberikan sebelum sang calon ibu hamil, yang berguna untuk mencegah
                                cacat janin atau kelainan kongenital yang mungkin terjadi jika si ibu menderita penyakit
                                tersebut ketika masa kehamilan. Berikut adalah vaksinasi yang dimaksud :
                            <ul>
                                <li>MMR/MR</li>
                                <li>Varicella (cacar air)</li>
                                <li>HPV</li>
                                <li>Hepatitis B</li>
                                <li>Tetanus Toksoid</li>
                            </ul>
                            </p>
                        </div>

                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item bg-light rounded h-100 p-5" onclick="toggleDetails('vaksinasi-kehamilan')"
                        style="cursor: pointer;">
                        <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle mb-4"
                            style="width: 65px; height: 65px;">
                            <i class="fa fa-person-pregnant text-success fs-4"></i>
                        </div>
                        <h4 class="mb-3">Vaksinasi Kehamilan</h4>
                        <p class="mb-4">Vaksinasi pada kehamilan dapat mencegah resiko yang diperoleh terhadap ibu dan
                            janin...</p>
                        <div id="vaksinasi-kehamilan" class="details" style="display: none;">
                            <p style="text-align:justify;">
                                Manfaat dari vaksinasi pada wanita hamil lebih besar daripada risiko potensial ketika
                                kecenderungan penyakit yang terpapar lebih besar, ketika infeksi yang menimbulkan risiko
                                bagi ibu atau janin, dan ketika vaksin yang akan diberikan cukup aman.

                                Vaksin virus inaktif, vaksin bakteri inaktif atau toxoid dapat diberikan pada kehamilan.
                                Yang tidak boleh diberikan ssat hamil adalah vaksin yang kompnennya merupakan virus hidup.

                                Pemberian vaksin rutin umumnya aman diberikan pada saat kehamilan karena dapat juga
                                melindungi bayi yang sedang dikandung dari penyakit, terutama pada bulan-bulan pertama
                                kehamilan sampai bayi tersebut lahir dan mendapat vaksinasi sendiri..</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item bg-light rounded h-auto p-5" onclick="toggleDetails('vaksinasi-bayi')"
                        style="cursor: pointer;">
                        <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle mb-4"
                            style="width: 65px; height: 65px;">
                            <i class="fa fa-child-reaching text-success fs-4"></i>
                        </div>
                        <h4 class="mb-3">Vaksinasi Bayi & Balita</h4>
                        <p class="mb-4">Berikut adalah vaksin yang tersedia di Rumah Vaksinasi untuk imunisasi anak dan
                            balita...</p>
                        <div id="vaksinasi-bayi" class="details" style="display: none;">
                            <p>
                            <table class="table-responsive" style="border: 1px solid gray">
                                <tr style="border: 1px solid gray">
                                    <th style="border: 1px solid gray">NO</th>
                                    <th style="border: 1px solid gray">VAKSIN</th>
                                    <th style="border: 1px solid gray">SEDIAAN</th>
                                </tr>
                                <tr style="border: 1px solid gray">
                                    <td style="border: 1px solid gray">1</td>
                                    <td style="border: 1px solid gray">BCG</td>
                                    <td style="border: 1px solid gray">BCG (Biofarma)</td>
                                </tr>
                                <tr style="border: 1px solid gray">
                                    <td style="border: 1px solid gray">2</td>
                                    <td style="border: 1px solid gray">Polio</td>
                                    <td style="border: 1px solid gray">Polio (Biofarma)</td>
                                </tr>
                                <tr style="border: 1px solid gray">
                                    <td style="border: 1px solid gray">3</td>
                                    <td style="border: 1px solid gray">Campak</td>
                                    <td style="border: 1px solid gray">Campak (Biofarma)</td>
                                </tr>
                                <tr style="border: 1px solid gray">
                                    <td style="border: 1px solid gray">4</td>
                                    <td style="border: 1px solid gray">DPaT</td>
                                    <td style="border: 1px solid gray">Infanrix
                                    </td>
                                </tr>
                                <tr style="border: 1px solid gray">
                                    <td style="border: 1px solid gray">5</td>
                                    <td style="border: 1px solid gray">Hib</td>
                                    <td style="border: 1px solid gray">Hiberix, Act-Hib</td>
                                </tr>
                                <tr style="border: 1px solid gray">
                                    <td style="border: 1px solid gray">6</td>
                                    <td style="border: 1px solid gray">Polio suntik</td>
                                    <td style="border: 1px solid gray">Imovax</td>
                                </tr>
                                <tr style="border: 1px solid gray">
                                    <td style="border: 1px solid gray">7</td>
                                    <td style="border: 1px solid gray">DPaT-Hib</td>
                                    <td style="border: 1px solid gray">Infanrix-Hib</td>
                                </tr>
                                <tr style="border: 1px solid gray">
                                    <td style="border: 1px solid gray">8</td>
                                    <td style="border: 1px solid gray">DPT-Hib</td>
                                    <td style="border: 1px solid gray">Tetrac-Hib</td>
                                </tr>
                                <tr style="border: 1px solid gray">
                                    <td style="border: 1px solid gray">9</td>
                                    <td style="border: 1px solid gray">DPaT-Hib-Polio</td>
                                    <td style="border: 1px solid gray">Pediacel, Infanrix-Hib-IPV</td>
                                </tr>
                            </table>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item bg-light rounded h-auto p-5"
                        onclick="toggleDetails('vaksinasi-anak-sekolah')" style="cursor: pointer;">
                        <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle mb-4"
                            style="width: 65px; height: 65px;">
                            <i class="fa fa-graduation-cap text-success fs-4"></i>
                        </div>
                        <h4 class="mb-3">Vaksinasi Anak Sekolah</h4>
                        <p class="mb-4">Berikut adalah vaksin-vaksin yang tersedia untuk Vaksinasi Anak Usia Sekolah...
                        </p>
                        <div id="vaksinasi-anak-sekolah" class="details" style="display: none;">
                            <p style="text-align:justify;">
                            <table class="table-responsive" style="border: 1px solid gray">
                                <tr style="border: 1px solid gray">
                                    <th style="border: 1px solid gray">NO</th>
                                    <th style="border: 1px solid gray">VAKSIN</th>
                                    <th style="border: 1px solid gray">SEDIAAN</th>
                                </tr>
                                <tr style="border: 1px solid gray">
                                    <td style="border: 1px solid gray">1</td>
                                    <td style="border: 1px solid gray">DPaT</td>
                                    <td style="border: 1px solid gray">Infanrix</td>
                                </tr>
                                <tr style="border: 1px solid gray">
                                    <td style="border: 1px solid gray">2</td>
                                    <td style="border: 1px solid gray">MMR</td>
                                    <td style="border: 1px solid gray">Trimovax</td>
                                </tr>
                                <tr style="border: 1px solid gray">
                                    <td style="border: 1px solid gray">3</td>
                                    <td style="border: 1px solid gray">Varicella</td>
                                    <td style="border: 1px solid gray">Valirix</td>
                                </tr>
                                <tr style="border: 1px solid gray">
                                    <td style="border: 1px solid gray">4</td>
                                    <td style="border: 1px solid gray">Polio</td>
                                    <td style="border: 1px solid gray">Polio
                                    </td>
                                </tr>
                                <tr style="border: 1px solid gray">
                                    <td style="border: 1px solid gray">5</td>
                                    <td style="border: 1px solid gray">Tifoid</td>
                                    <td style="border: 1px solid gray">Typhim vi</td>
                                </tr>
                                <tr style="border: 1px solid gray">
                                    <td style="border: 1px solid gray">6</td>
                                    <td style="border: 1px solid gray">HPV</td>
                                    <td style="border: 1px solid gray">Gardasil</td>
                                </tr>
                                <tr style="border: 1px solid gray">
                                    <td style="border: 1px solid gray">7</td>
                                    <td style="border: 1px solid gray">HPV</td>
                                    <td style="border: 1px solid gray">Cervarix</td>
                                </tr>
                                <tr style="border: 1px solid gray">
                                    <td style="border: 1px solid gray">8</td>
                                    <td style="border: 1px solid gray">Hepatitis B</td>
                                    <td style="border: 1px solid gray">Euvax Ped, Engerix 0,5</td>
                                </tr>
                                <tr style="border: 1px solid gray">
                                    <td style="border: 1px solid gray">9</td>
                                    <td style="border: 1px solid gray">Hepatitis A</td>
                                    <td style="border: 1px solid gray">Avaxim Ped, HAVrix Junior</td>
                                </tr>
                            </table>
                            </p>
                        </div>

                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item bg-light rounded h-auto p-5"
                        onclick="toggleDetails('vaksinasi-boarding-school')" style="cursor: pointer;">
                        <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle mb-4"
                            style="width: 65px; height: 65px;">
                            <i class="fa fa-school text-success fs-4"></i>
                        </div>
                        <h4 class="mb-3">Vaksinasi Boarding School</h4>
                        <p class="mb-4">Berikut adalah vaksin yang tersedia untuk Vaksinasi Boarding School diantaranya
                            adalah
                            ...</p>
                        <div id="vaksinasi-boarding-school" class="details" style="display: none;">
                            <p style="text-align:justify;">
                            <table class="table-responsive" style="border: 1px solid gray">
                                <tr style="border: 1px solid gray">
                                    <th style="border: 1px solid gray">NO</th>
                                    <th style="border: 1px solid gray">VAKSIN</th>
                                    <th style="border: 1px solid gray">SEDIAAN</th>
                                </tr>
                                <tr style="border: 1px solid gray">
                                    <td style="border: 1px solid gray">1</td>
                                    <td style="border: 1px solid gray">MMR</td>
                                    <td style="border: 1px solid gray">Trimovax</td>
                                </tr>
                                <tr style="border: 1px solid gray">
                                    <td style="border: 1px solid gray">2</td>
                                    <td style="border: 1px solid gray">Varicella</td>
                                    <td style="border: 1px solid gray">Valirix</td>
                                </tr>
                                <tr style="border: 1px solid gray">
                                    <td style="border: 1px solid gray">3</td>
                                    <td style="border: 1px solid gray">Hepatitis A</td>
                                    <td style="border: 1px solid gray">Avaxim Ped / Adult, HAVrix</td>
                                </tr>
                                <tr style="border: 1px solid gray">
                                    <td style="border: 1px solid gray">4</td>
                                    <td style="border: 1px solid gray">Hepatitis B</td>
                                    <td style="border: 1px solid gray">Engerix 0,5 / Engerix 1, Euvax Ped / Euvax Adult
                                    </td>
                                </tr>
                                <tr style="border: 1px solid gray">
                                    <td style="border: 1px solid gray">5</td>
                                    <td style="border: 1px solid gray">Tetanus toksoid</td>
                                    <td style="border: 1px solid gray">Tetanus toksoid</td>
                                </tr>
                                <tr style="border: 1px solid gray">
                                    <td style="border: 1px solid gray">6</td>
                                    <td style="border: 1px solid gray">Tifoid</td>
                                    <td style="border: 1px solid gray">Typhim vi</td>
                                </tr>
                            </table>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item bg-light rounded h-auto p-5" onclick="toggleDetails('vaksinasi-dewasa')"
                        style="cursor: pointer;">
                        <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle mb-4"
                            style="width: 65px; height: 65px;">
                            <i class="fa fa-people-arrows text-success fs-4"></i>
                        </div>
                        <h4 class="mb-3">Vaksinasi Dewasa</h4>
                        <p class="mb-4">Jenis vaksin yang direkomendasikan pada orang dewasa (berdasarkan Jadwal
                            Imunisasi Dewasa 2013) adalah : ...</p>
                        <div id="vaksinasi-dewasa" class="details" style="display: none;">
                            <p>
                            <ul>
                                <li>Vaksin Influenza</li>
                                <li>Vaksin Tetanus, Difteri, Pertusis (Td/Tdap)</li>
                                <li>Vaksin Varicella (cacar air)</li>
                                <li>Vaksin Human Papillomavirus (HPV)</li>
                                <li>Vaksin Zoster</li>
                                <li>Vaksin Measles/Campak, Mumps/Gondongan, Rubella/Campak Jerman (MMR)</li>
                                <li>Vaksin Hepatitis A</li>
                                <li>Vaksin Hepatitis B</li>
                                <li>Vaksin Typhoid</li>
                                <li>Vaksin Pneumonia (Pneumokokal Polisakarida (PPSV23), Pneumokokal
                                </li>
                                <li>Konjugat 13-valent (PCV13)</li>
                                <li>Vaksin Meningokokal</li>
                                <li>Vaksin Yellow Fever</li>
                            </ul>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item bg-light rounded h-auto p-5" onclick="toggleDetails('vaksinasi-lansia')"
                        style="cursor: pointer;">
                        <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle mb-4"
                            style="width: 65px; height: 65px;">
                            <i class="fa fa-person-cane text-success fs-4"></i>
                        </div>
                        <h4 class="mb-3">Vaksinasi Lansia</h4>
                        <p class="mb-4">Orang yang berusia di atas 60 tahun (lanjut usia) memiliki kekebalan tubuh yang
                            menurun....</p>
                        <div id="vaksinasi-lansia" class="details" style="display: none;">
                            <p style="text-align:justify;">
                                Penipisan kulit, berkurangnya refleks batuk, dan perubahan yang terjadi akibat penuaan
                                menyebabkan lansia semakin rentan.

                                Penyakit kronik seperti keganasan, penyempitan pembuluh darah, diabetes melitus, dan
                                demensia, turut menjadi pendukung terhadap infeksi tertentu.

                                Tak hanya itu, pengobatan yang dikonsumsi para lansia juga dapat menekan sistem imun lebih
                                lanjut. Malnutrisi yang sering terjadi pada panti jompo juga dapat mengurangi sistem imun.
                                untuk lansia agar melindunginya dari penyakit tertentu yang banyak menyerang kelompok usia
                                tertentu. Antara lain vaksinasi :
                            <ul>
                                <li> Influenza</li>
                                <li>Pneumokokus</li>
                                <li>Herpes Zooster</li>
                            </ul>
                            </p>
                        </div>

                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item bg-light rounded h-auto p-5"
                        onclick="toggleDetails('vaksinasi-tenaga-kesehatan')" style="cursor: pointer;">
                        <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle mb-4"
                            style="width: 65px; height: 65px;">
                            <i class="fa fa-user-nurse text-success fs-4"></i>
                        </div>
                        <h4 class="mb-3">Vaksinasi Tenaga Kesehatan</h4>
                        <p class="mb-4">Tenaga kesehatan berpotensi tinggi terpajan oleh
                            pasien ataupun material
                            infeksius...</p>
                        <div id="vaksinasi-tenaga-kesehatan" class="details" style="display: none;">
                            <p style="text-align:justify;">
                                diantaranya material dari tubuh (body substance) berupa darah, cairan tubuh, sampel untuk
                                laboratorium; selain itu dari peralatan medis yang terkontaminasi, lingkungan yang
                                terkontaminasi, udara yang terkontaminasi.

                                Ada banyak cara untuk mencegah terjadinya “penyakit akibat kerja” pada kalangan tenaga
                                medis, misalnya : selalu menjaga kebersihan, memakai alat pelindung diri (APD) sesuai
                                standart, dan vaksinasi. Jika memang terjadi kecelakaan diperlukan adanya post-exposure
                                prophylaxis.

                                ACIP dan HICPAC di Amerika Serikat mengkategorikan beberapa vaksin yang direkomendasikan
                                untuk tenaga kesehatan, antara lain :

                            <ul>
                                <li>Hepatitis B</li>
                                <li>Influenza</li>
                                <li>MMR (Measles. Mumps, Rubella)</li>
                                <li>Varicela</li>
                            </ul>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item bg-light rounded h-auto p-5" onclick="toggleDetails('vaksinasi-perusahaan')"
                        style="cursor: pointer;">
                        <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle mb-4"
                            style="width: 65px; height: 65px;">
                            <i class="fa fa-address-card text-success fs-4"></i>
                        </div>
                        <h4 class="mb-3">Vaksinasi Perusahaan</h4>
                        <p class="mb-4">Vaksinasi ini diberikan pada karyawan sebagai usaha preventif untuk mencegah
                            penyakit...</p>
                        <div id="vaksinasi-perusahaan" class="details" style="display: none;">
                            <p>
                                Jika hal ini dilakukan maka akan menurunkan angka absen karyawan terhadap penyakit tertentu.
                                Beberapa vaksin yang dapat diberikan :
                            <ul>
                                <li>Influenza</li>
                                <li>Hepatitis B</li>
                                <li>Hepatitis A</li>
                                <li>HPV</li>
                                <li>Tifoid</li>
                            </ul>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item bg-light rounded h-auto p-5"
                        onclick="toggleDetails('vaksinasi-csr-perusahaan')" style="cursor: pointer;">
                        <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle mb-4"
                            style="width: 65px; height: 65px;">
                            <i class="fa fa-building text-success fs-4"></i>
                        </div>
                        <h4 class="mb-3">Vaksinasi CSR Perusahaan</h4>
                        <p class="mb-4">Perusahaan yang ingin mengadakan vaksinasi massal untuk karyawannya, dapat
                            menghubungi kami untuk detail lebih lanjut.</p>

                    </div>
                </div>
                <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item bg-light rounded h-auto p-5" onclick="toggleDetails('vaksinasi-perjalanan')"
                        style="cursor: pointer;">
                        <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle mb-4"
                            style="width: 65px; height: 65px;">
                            <i class="fa fa-road-circle-check text-success fs-4"></i>
                        </div>
                        <h4 class="mb-3">Vaksinasi Perjalanan</h4>
                        <p class="mb-4">Vaksinasi perjalanan adalah vaksin yang dibutuhkan, baik yang sifatnya diwajibkan
                            ataupun direkomendasikan...</p>
                        <div id="vaksinasi-perjalanan" class="details" style="display: none;">
                            <p>
                                untuk sesorang yang akan melakukan perjalanan ke suatu tempat khususnya ke wilayah endemis.
                                Vaksinasi perjalanan dapat mencegah seseorang terjangkit penyakit tertentu dan juga dapat
                                mencegah transmisi penyakit antar negara. Berbagai vaksin perjalanan diantaranya adalah :
                            <ul>
                                <li>Meningitis</li>
                                <li>Yellow Fever</li>
                                <li>Japanese Enchepalitis</li>
                                <li>Hepatitis A</li>
                                <li>Hepatitis B</li>
                                <li>Demam Tifoid</li>
                                <li>Influenza</li>
                            </ul>
                            Seluruh vaksin diatas tersedia di Rumah Vaksinasi
                            </p>
                        </div>
                    </div>
                </div>
            </div>


            <div class="text-center">
                <a class="btn btn-sm btn-success py-3 px-4 mt-3" href="/vaksin">Lihat Semua</a>
            </div>
        </div>
    </div>
    <!-- Service End -->


    <!-- Feature Start -->
    <div class="container-fluid bg-success overflow-hidden my-5 px-lg-0">
        <div class="container feature px-lg-0">
            <div class="row g-0 mx-lg-0">
                <div class="col-lg-6 feature-text py-5 wow fadeIn" data-wow-delay="0.1s">
                    <div class="p-lg-5 ps-lg-0">
                        <h1 class="text-white mb-4">Mengapa Anda Harus Percaya pada Kami?</h1>
                        <p class="text-white mb-4 pb-2">Rumah Vaksinasi berkomitmen untuk memberikan pelayanan terbaik
                            dengan standar profesionalisme yang tinggi, didukung oleh tenaga medis berpengalaman dan
                            fasilitas yang modern. </p>
                        <div class="row g-4">
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <div class="d-flex flex-shrink-0 align-items-center justify-content-center rounded-circle bg-light"
                                        style="width: 55px; height: 55px;">
                                        <i class="fa fa-user-md text-success"></i>
                                    </div>
                                    <div class="ms-4">
                                        <p class="text-white mb-2">Dokter</p>
                                        <h5 class="text-white mb-0">Berpengalaman</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <div class="d-flex flex-shrink-0 align-items-center justify-content-center rounded-circle bg-light"
                                        style="width: 55px; height: 55px;">
                                        <i class="fa fa-user-tag text-success"></i>
                                    </div>
                                    <div class="ms-4">
                                        <p class="text-white mb-2">Layanan </p>
                                        <h5 class="text-white mb-0">Berbasis Digital</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <div class="d-flex flex-shrink-0 align-items-center justify-content-center rounded-circle bg-light"
                                        style="width: 55px; height: 55px;">
                                        <i class="fa fa-syringe text-success"></i>
                                    </div>
                                    <div class="ms-4">
                                        <p class="text-white mb-2">Vaksin</p>
                                        <h5 class="text-white mb-0">Lengkap</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <div class="d-flex flex-shrink-0 align-items-center justify-content-center rounded-circle bg-light"
                                        style="width: 55px; height: 55px;">
                                        <i class="fa fa-hospital text-success"></i>
                                    </div>
                                    <div class="ms-4">
                                        <p class="text-white mb-2">Fasilitas</p>
                                        <h5 class="text-white mb-0">Lengkap</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 pe-lg-0 wow fadeIn" data-wow-delay="0.5s" style="min-height: 400px;">
                    <div class="position-relative h-100">
                        <img class="position-absolute img-fluid w-100 h-100" src="/assets/img/feature.jpeg"
                            style="object-fit: cover;" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleDetails(id) {
            var element = document.getElementById(id);
            if (element.style.display === "none" || element.style.display === "") {
                element.style.display = "block";
            } else {
                element.style.display = "none";
            }
        }
    </script>
@endsection
