@extends('layouts.app')

@section('title', 'Profil - Kolaboo')

@section('content')
    <h1>Profil</h1>

    @include('partials.errors')

    <section>
        @if ($profile->avatarUrl())
            <img src="{{ $profile->avatarUrl() }}" alt="Avatar {{ $profile->display_name }}" width="96" height="96">
        @endif
        <h2>{{ $profile->display_name }}</h2>
        <p>{{ $profile->headline ?: 'Belum ada headline.' }}</p>
        <p>{{ $profile->bio ?: 'Belum ada bio.' }}</p>
        <p>{{ $profile->location }}</p>
        <p>Visibilitas: {{ $profile->visibility->value }}</p>
        <a href="{{ route('profile.public', auth()->user()->username) }}">Lihat profil publik</a>
    </section>

    <nav>
        <a href="{{ route('profile.skills.edit') }}">Atur skill</a>
        <a href="{{ route('profile.interests.edit') }}">Atur minat</a>
        <a href="{{ route('profile.experiences.edit') }}">Atur pengalaman</a>
        <a href="{{ route('profile.portfolios.edit') }}">Atur portofolio</a>
    </nav>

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

    <section>
        <h2>Ubah data profil</h2>

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <label>
                Nama tampilan
                <input type="text" name="display_name" value="{{ old('display_name', $profile->display_name) }}" required>
            </label>
            <label>
                Headline
                <input type="text" name="headline" value="{{ old('headline', $profile->headline) }}">
            </label>
            <label>
                Bio
                <textarea name="bio">{{ old('bio', $profile->bio) }}</textarea>
            </label>
            <label>
                Lokasi
                <input type="text" name="location" value="{{ old('location', $profile->location) }}">
            </label>
            <label>
                Avatar
                <input type="file" name="avatar" accept="image/*">
            </label>
            <label>
                Portfolio URL
                <input type="url" name="portfolio_url" value="{{ old('portfolio_url', $profile->portfolio_url) }}">
            </label>
            <label>
                LinkedIn
                <input type="url" name="linkedin_url" value="{{ old('linkedin_url', $profile->linkedin_url) }}">
            </label>
            <label>
                GitHub
                <input type="url" name="github_url" value="{{ old('github_url', $profile->github_url) }}">
            </label>
            <label>
                Figma
                <input type="url" name="figma_url" value="{{ old('figma_url', $profile->figma_url) }}">
            </label>
            <label>
                Website
                <input type="url" name="website_url" value="{{ old('website_url', $profile->website_url) }}">
            </label>
            <label>
                WhatsApp
                <input type="text" name="whatsapp" value="{{ old('whatsapp', $profile->whatsapp) }}">
            </label>
            <label>
                Instagram
                <input type="text" name="instagram" value="{{ old('instagram', $profile->instagram) }}">
            </label>
            <label>
                Visibilitas
                <select name="visibility">
                    @foreach (\App\Enums\ProfileVisibility::cases() as $visibility)
                        <option value="{{ $visibility->value }}" @selected(old('visibility', $profile->visibility->value) === $visibility->value)>
                            {{ $visibility->value }}
                        </option>
                    @endforeach
                </select>
            </label>

            <button type="submit">Simpan profil</button>
        </form>
    </section>
@endsection
