@php
    $isAuth = auth()->check();
    $route = request()->route()?->getName() ?? '';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kolaboo')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
</head>
<body class="@yield('body_class')">
    <div class="bg" aria-hidden="true">
        <div class="dots"></div>
        <span class="d cloud" style="top:18%;left:0;--t:70s;--dl:-20s;transform:scale(1.05);opacity:0.55"></span>
        <span class="d cloud" style="top:66%;left:0;--t:62s;--dl:-35s;transform:scale(1.12);opacity:0.5"></span>
        <span class="d bub" style="left:92%;top:100%;width:42px;height:42px;--t:26s;--dl:-12s"></span>
        <span class="d bub" style="left:16%;top:100%;width:52px;height:52px;--t:31s;--dl:-4s"></span>
        <span class="d leaf" style="left:6%;bottom:2%;--t:4.6s;--dl:-1.2s"><svg viewBox="0 0 24 24"><path d="M12 22V10"/><path d="M12 12C7 12 5 9 5 5c5 0 7 3 7 7zM12 14c4 0 7-2 7-6-5 0-7 2-7 6z"/></svg></span>
        <span class="d heart" style="left:94%;top:28%;width:14px;height:14px;--t:5.2s;--dl:-1.4s"><svg viewBox="0 0 24 24"><path d="M12 21s-8-5.500-8-11.500A4.500 4.500 0 0 1 12 7a4.500 4.500 0 0 1 8 2.500C20 15.500 12 21 12 21z"/></svg></span>
    </div>

    <div class="stage">
        <div class="win">
            <div class="win-tabs">
                @auth
                    <a class="tab {{ $route === 'dashboard' ? 'on' : '' }}" href="{{ route('dashboard') }}">Beranda</a>
                    <a class="tab {{ str_starts_with($route, 'profile.') ? 'on' : '' }}" href="{{ route('profile.show') }}">Profil</a>
                    <a class="tab {{ str_starts_with($route, 'projects.') ? 'on' : '' }}" href="{{ route('projects.index') }}">Proyek</a>
                    <a class="tab {{ str_starts_with($route, 'applications.') ? 'on' : '' }}" href="{{ route('applications.index') }}">Lamaran</a>
                    <a class="tab {{ str_starts_with($route, 'invitations.') ? 'on' : '' }}" href="{{ route('invitations.index') }}">Undangan</a>
                @else
                    <a class="tab {{ $route === 'login' ? 'on' : '' }}" href="{{ route('login') }}">Masuk</a>
                    <a class="tab {{ $route === 'register' ? 'on' : '' }}" href="{{ route('register') }}">Daftar</a>
                @endauth
                <div class="dots3"><i></i><i></i><i></i></div>
            </div>

            <div class="toolbar">
                <button class="nbtn" onclick="history.back()" type="button" aria-label="Kembali">
                    <svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
                </button>
                <button class="nbtn" onclick="location.reload()" type="button" aria-label="Muat ulang">
                    <svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12a9 9 0 1 1-3-6.7"/><path d="M21 4v5h-5"/></svg>
                </button>
                <div class="urlbar">
                    <svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/></svg>
                    <span>kolaboo.id</span>
                    <span class="end">
                        <svg class="i" viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                    </span>
                </div>
                <div class="right">
                    @auth
                        <a class="heartbtn" href="{{ route('projects.favorites') }}" title="Favorit">
                            <svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.8 5.6a5 5 0 0 0-7.1 0L12 7.3l-1.7-1.7a5 5 0 0 0-7.1 7.1l1.7 1.7L12 21.5l7.1-7.1 1.7-1.7a5 5 0 0 0 0-7.1z"/></svg>
                        </a>
                        <a class="avatar-btn" href="{{ route('profile.show') }}" title="{{ auth()->user()->displayName() }}">{{ auth()->user()->initials() }}</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="nbtn" type="submit" title="Keluar">
                                <svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/></svg>
                            </button>
                        </form>
                    @else
                        <a class="btn sm auth-cta" href="{{ route('register') }}">Daftar</a>
                        <a class="btn sm primary auth-cta" href="{{ route('login') }}">Masuk</a>
                    @endauth
                </div>
            </div>

            <div class="stripe"></div>

            <main class="scroll" id="scroll">
                <div class="page">
                    @if (session('status'))
                        <div class="toast show" data-flash>{{ session('status') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="toast show error" data-flash>{{ session('error') }}</div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script src="{{ asset('assets/js/api.js') }}" defer></script>
    <script src="{{ asset('assets/js/app.js') }}" defer></script>
</body>
</html>
