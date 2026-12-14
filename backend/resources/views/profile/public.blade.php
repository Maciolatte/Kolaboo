@extends('layouts.app')

@section('title', $profile->display_name.' - Kolaboo')

@section('content')
    <section>
        @if ($profile->avatarUrl())
            <img src="{{ $profile->avatarUrl() }}" alt="Avatar {{ $profile->display_name }}" width="96" height="96">
        @endif
        <h1>{{ $profile->display_name }}</h1>
        <p>{{ $profile->headline ?: 'Belum ada headline.' }}</p>
        <p>{{ $profile->bio ?: 'Belum ada bio.' }}</p>
        <p>{{ $profile->location }}</p>
    </section>

    <section>
        <h2>Skill</h2>
        <ul>
            @forelse ($profile->skills as $skill)
                <li>{{ $skill->name }} ({{ $skill->pivot->level }}/5)</li>
            @empty
                <li>Belum ada skill.</li>
            @endforelse
        </ul>
    </section>

    <section>
        <h2>Minat</h2>
        <ul>
            @forelse ($profile->interests as $interest)
                <li>{{ $interest->name }}</li>
            @empty
                <li>Belum ada minat.</li>
            @endforelse
        </ul>
    </section>

    <section>
        <h2>Pengalaman</h2>
        @forelse ($profile->experiences as $experience)
            <article>
                <h3>{{ $experience->title }}</h3>
                <p>{{ $experience->role?->name }} {{ $experience->year ? '('.$experience->year.')' : '' }}</p>
                <p>{{ $experience->description }}</p>
            </article>
        @empty
            <p>Belum ada pengalaman.</p>
        @endforelse
    </section>

    <section>
        <h2>Portofolio</h2>
        @forelse ($profile->portfolios as $portfolio)
            <article>
                <h3>{{ $portfolio->title }}</h3>
                <p>{{ $portfolio->role?->name }}</p>
                <p>{{ $portfolio->description }}</p>
                @if ($portfolio->url)
                    <a href="{{ $portfolio->url }}" target="_blank" rel="noopener">Buka</a>
                @endif
            </article>
        @empty
            <p>Belum ada portofolio.</p>
        @endforelse
    </section>

    @auth
        @if (auth()->id() === $user->id)
            <a href="{{ route('profile.show') }}">Ubah profil</a>
        @endif
    @endauth
@endsection
