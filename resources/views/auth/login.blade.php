@extends('layouts.app')

@section('content')
    <div class="card mb-0">
        <div class="card-body">
            <a href="/" class="text-nowrap logo-img text-center d-block py-3 mb-4 w-100" style="max-height: 150px;">
                <img src="{{ asset('storage/' . $sites->logo) }}"" alt="Iuran Kita Logo" class="img-fluid"
                    style="max-height: 150px;">
            </a>
            <div class="my-4">
                <h4 class="text-center">Login Account</h4>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email / Username</label>
                    <input type="text" id="login" class="form-control" name="login" aria-describedby="emailHelp"
                        value="admin" required>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" class="form-control" name="password" value="password" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fs-4 mb-1">Login</button>
                <a href="{{ url('auth/google') }}" class="btn btn-danger w-100 py-2 fs-4 mb-4"><i class="bi bi-google"></i>
                    Login With Google</a>
                <p class="float-start"><a href="/register">Register akun</a></p>
                <p class="float-end"><a href="/password/reset">Forgot Password</a></p>
            </form>
        </div>
    </div>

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

    <!-- if login error -->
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
