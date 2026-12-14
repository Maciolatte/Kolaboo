@extends('layouts.app')

@section('title', 'Daftar - Kolaboo')

@section('content')
    <div class="auth">
        <div class="left">
            <h1>Kolaboo!</h1>
            <p class="tagline">Mulai kolaborasi pertamamu.</p>
            <p>Buat profil, tunjukkan skill dan minatmu, lalu temukan proyek yang paling pas.</p>
        </div>

        <form class="card" method="POST" action="{{ route('register') }}">
            @csrf
            <div class="head" style="margin-bottom:12px">
                <span class="tag"><span style="color:var(--coral)">✦</span> Daftar</span>
            </div>

            @include('partials.errors')

            <div class="stack">
                <div>
                    <p class="lbl">Nama lengkap</p>
                    <label class="field">
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap" required autofocus>
                    </label>
                </div>
                <div>
                    <p class="lbl">Email</p>
                    <label class="field">
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
                    </label>
                </div>
                <div>
                    <p class="lbl">Kata sandi</p>
                    <label class="field">
                        <input type="password" name="password" placeholder="Minimal 8 karakter" required>
                    </label>
                </div>
                <div>
                    <p class="lbl">Konfirmasi kata sandi</p>
                    <label class="field">
                        <input type="password" name="password_confirmation" placeholder="Ulangi kata sandi" required>
                    </label>
                </div>
                <button class="btn primary block" type="submit">Daftar</button>
            </div>

            <p class="small" style="text-align:center;margin:12px 0 0;color:var(--ink-soft)">
                Sudah punya akun? <a class="link-coral" href="{{ route('login') }}">Masuk</a>
            </p>
        </form>
    </div>
@endsection
