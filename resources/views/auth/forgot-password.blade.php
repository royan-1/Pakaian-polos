@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card shadow-sm" style="width: 100%; max-width: 420px;">
        <div class="card-header bg-primary text-white text-center">
            <h4><i class="bi bi-key"></i> Lupa Password</h4>
        </div>
        <div class="card-body">
            <p class="text-muted">Masukkan email Anda, kami akan mengirimkan link reset password.</p>

            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                {{-- Email --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}" required placeholder="Alamat Email">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-envelope"></i> Kirim Link Reset
                </button>
            </form>
        </div>
        <div class="card-footer text-center">
            <a href="{{ route('login') }}">Kembali ke Login</a>
        </div>
    </div>
</div>
@endsection
