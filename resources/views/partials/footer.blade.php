<!-- Footer Start -->
<div class="container-fluid bg-success text-light footer mt-5 pt-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-3 col-md-6">
                <h5 class="text-light mb-4">Alamat</h5>
                <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>{{ $sites->address }}</p>
                <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>{{ $sites->phone_number }}</p>
                <p class="mb-2"><i class="fa fa-envelope me-3"></i>{{ $sites->email }}</p>
                <div class="d-flex pt-2">
                    <a class="btn btn-outline-light btn-social rounded-circle"
                        href="https://www.instagram.com/rumahvaksinasi/"><i class="fab fa-instagram"></i></a>
                    <a class="btn btn-outline-light btn-social rounded-circle"
                        href="https://www.facebook.com/groups/785473961517260/"><i class="fab fa-facebook-f"></i></a>
                    {{-- <a class="btn btn-outline-light btn-social rounded-circle" href=""><i
                            class="fab fa-youtube"></i></a>
                    <a class="btn btn-outline-light btn-social rounded-circle" href=""><i
                            class="fab fa-linkedin-in"></i></a> --}}
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5 class="text-light mb-4">Layanan Vaksin</h5>
                <a class="btn btn-link" href="/vaksin">Pra Nikah</a>
                <a class="btn btn-link" href="/vaksin">Kehamilan</a>
                <a class="btn btn-link" href="/vaksin">Bayi & Balita</a>
                <a class="btn btn-link" href="/vaksin">Anak Sekolah</a>
                <a class="btn btn-link" href="/vaksin">Boarding School</a>
                <a class="btn btn-link" href="/vaksin">Dewasa</a>
                <a class="btn btn-link" href="/vaksin">Dan lain-lain</a>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5 class="text-light mb-4">Menu Cepat</h5>
                <a class="btn btn-link" href="/">Home</a>
                <a class="btn btn-link" href="/profil">Profil</a>
                <a class="btn btn-link" href="/vaksin">Vaksin</a>
                <a class="btn btn-link" href="/jadwal">Jadwal</a>
                <a class="btn btn-link" href="/login">Login</a>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5 class="text-light mb-4">Pendaftaran Online</h5>
                <p>Daftar online vaksinasi sekarang!</p>
                <a class="btn btn-sm btn-light py-3 px-5 mt-3" href="/pendaftaran-online">Pendaftaran Online</a>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="copyright">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    &copy; 2025 - <a class="border-bottom" href="/">Rumah Vaksinasi Tebet</a>, All Right Reserved.
                </div>
                <div class="col-md-6 text-center text-md-end">

                </div>
            </div>
        </div>
    </div>
</div>
<!-- Footer End -->
