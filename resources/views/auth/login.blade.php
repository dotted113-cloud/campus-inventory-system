@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">{{ __('messages.login') }}</div>
            <div class="card-body">
                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">{{ __('messages.email') }}</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('messages.password') }}</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label" for="remember">{{ __('messages.remember_me') }}</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">{{ __('messages.login') }}</button>
                </form>

                <hr>
                <div class="small text-muted">
                    <strong>Demo Admin:</strong> admin@campus.ac.id / password<br>
                    <strong>Demo Student:</strong> budi@student.campus.ac.id / password
                </div>
            </div>
        </div>
    </div>
</div>
@endsection