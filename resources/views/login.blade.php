@extends('layouts.app')
@section('content')

    <section class="login">
        <div class="login-box">
            <h1>Login Admin</h1>
            <p>Silakan masuk ke akun Admin Skincare Korea.</p>

            @if (request()->query('required') == 1)
                <div class="login-error">
                    Silakan login terlebih dahulu!
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email" required>
                    @error('email')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                    @error('password')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn-login">Login</button>
            </form>

            <a href="{{ route('home') }}" class="back-home">Kembali ke Home</a>
        </div>
    </section>
@endsection