@extends('layouts.app')

@section('content')

    <div class="card mb-0">
        <div class="card-body">
            <a href="/" class="text-nowrap logo-img text-center d-block py-3 mb-4 w-100" style="max-height: 150px;">
                <img src="{{ asset('storage/' . $sites->logo) }}"" alt="Logo" class="img-fluid" style="max-height: 150px;">
            </a>
            <div class="my-4">
                <h4 class="text-center">Register Account</h4>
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

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label for="name" class="col-form-label">{{ __('Name') }}</label>
                    <input id="name" type="text" class="form-control" name="name" value="{{ old('name') }}"
                        required autocomplete="name" autofocus>
                </div>
                <div class="mb-3">
                    <label for="username" class="col-form-label">{{ __('Username') }}</label>
                    <input id="username" type="text" class="form-control" name="username" value="{{ old('username') }}"
                        required autocomplete="username" autofocus>
                </div>
                <div class="mb-3">
                    <label for="email" class="col-form-label">{{ __('Email Address') }}</label>
                    <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}"
                        required autocomplete="email">
                </div>


                <div class="mb-3">
                    <label for="password" class="col-form-label">{{ __('Password') }}</label>
                    <input id="password" type="password" class="form-control" name="password" required
                        autocomplete="new-password">
                </div>

                <div class="mb-3">
                    <label for="password-confirm" class="col-form-label">{{ __('Confirm Password') }}</label>
                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required
                        autocomplete="new-password">
                </div>
                <input type="hidden" value="pasien" name="role">

                <button type="submit" class="btn btn-primary w-100 py-2 fs-4 mb-1">Register</button>
                <a href="{{ url('auth/google') }}" class="btn btn-danger w-100 py-2 fs-4 mb-4"><i class="bi bi-google"></i>
                    Register With Google</a>

            </form>
        </div>
    </div>

@endsection
