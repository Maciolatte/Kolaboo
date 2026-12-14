@extends('layouts.app')

@section('title', 'Masuk - Kolaboo')

@section('content')
    <div class="auth">
        <div class="left">
            <h1>Kolaboo!</h1>
            <p class="tagline">Cari tim yang pas, yuk!</p>
            <p>Kolaborasi proyek kampus jadi lebih gampang. Temukan peran yang cocok dengan skill dan minatmu.</p>
        </div>

        <form class="card" method="POST" action="{{ route('login') }}">
            @csrf
            <div class="head" style="margin-bottom:12px">
                <span class="tag"><span style="color:var(--coral)">✦</span> Masuk</span>
            </div>

            @include('partials.errors')

            <div class="stack">
                <div>
                    <p class="lbl">Email</p>
                    <label class="field">
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                        <svg class="i" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
                    </label>
                </div>
                <div>
                    <p class="lbl">Kata sandi</p>
                    <label class="field">
                        <input type="password" name="password" placeholder="Kata sandi" required>
                    </label>
                </div>
                <label class="check">
                    <input type="checkbox" name="remember" value="1">
                    Ingat saya di perangkat ini
                </label>
                <button class="btn primary block" type="submit">Masuk</button>
            </div>

            <p class="small" style="text-align:center;margin:12px 0 0;color:var(--ink-soft)">
                Belum punya akun? <a class="link-coral" href="{{ route('register') }}">Daftar</a>
            </p>
        </form>
    </div>
@endsection
