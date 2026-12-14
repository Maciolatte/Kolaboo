@extends('layouts.app')

@section('title', $project->title.' - Kolaboo')

@section('content')
    <p><a href="{{ route('projects.index') }}">Kembali ke jelajah proyek</a></p>

    <h1>{{ $project->title }}</h1>
    <p>{{ $project->category?->name }} &middot; {{ $project->work_mode->label() }} &middot; {{ $project->status->label() }}</p>
    <p>{{ $project->description }}</p>
    <p>Durasi: {{ $project->duration ?: '-' }}</p>
    <p>Pemilik: <a href="{{ route('profile.public', $project->owner->username) }}">{{ $project->owner->displayName() }}</a></p>

    <form method="POST" action="{{ route('projects.favorite', $project) }}" data-favorite-form data-slug="{{ $project->slug }}">
        @csrf
        <button type="submit" data-favorite-button>{{ $isFavorited ? 'Hapus dari favorit' : 'Tambah ke favorit' }}</button>
    </form>

    @if ($project->isOwnedBy(auth()->user()))
        <p>
            <a href="{{ route('projects.manage', $project) }}">Kelola proyek</a>
            &middot;
            <a href="{{ route('projects.edit', $project) }}">Edit proyek</a>
        </p>
    @endif

    @php
        $openRoles = $project->roles->where('status', 'open');
        $canApply = $project->status === \App\Enums\ProjectStatus::Open && ! $project->hasMember(auth()->user());
    @endphp

    @if ($canApply && $openRoles->isNotEmpty())
        <section>
            <h2>Lamar peran</h2>
            <form method="POST" action="{{ route('applications.store', $project) }}">
                @csrf
                <label>
                    Peran
                    <select name="project_role_id" required>
                        @foreach ($openRoles as $role)
                            <option value="{{ $role->id }}">{{ $role->displayTitle() }}</option>
                        @endforeach
                    </select>
                </label>
                <label>
                    Pesan
                    <textarea name="message" placeholder="Ceritakan kenapa kamu cocok."></textarea>
                </label>
                <button type="submit">Kirim lamaran</button>
            </form>
        </section>
    @endif

    <section>
        <h2>Peran yang dibutuhkan</h2>
        @forelse ($project->roles as $projectRole)
            <article>
                <h3>{{ $projectRole->displayTitle() }}</h3>
                <p>Kapasitas: {{ $projectRole->capacity }} &middot; Status: {{ $projectRole->status }}</p>
                @if ($projectRole->skills->isNotEmpty())
                    <p>Skill: {{ $projectRole->skills->pluck('name')->join(', ') }}</p>
                @endif
            </article>
        @empty
            <p>Belum ada peran.</p>
        @endforelse
    </section>

    <section>
        <h2>Anggota tim</h2>
        @forelse ($project->activeMembers as $member)
            <article>
                <h3>{{ $member->user->displayName() }}</h3>
                <p>{{ $member->role_title ?: $member->projectRole?->displayTitle() }}</p>
            </article>
        @empty
            <p>Belum ada anggota.</p>
        @endforelse
    </section>

    @if ($matches)
        <section>
            <h2>Rekomendasi tim</h2>
            @forelse ($matches['slots'] as $slot)
                <article>
                    <h3>{{ $slot['project_role']->displayTitle() }} - slot {{ $slot['slot'] }}</h3>
                    @if ($slot['selected'])
                        <p>Kandidat terbaik: {{ $slot['selected']['user']->displayName() }} ({{ $slot['selected']['score'] }})</p>
                    @else
                        <p>Belum ada kandidat.</p>
                    @endif

                    <ol>
                        @foreach ($slot['candidates'] as $candidate)
                            <li>
                                {{ $candidate['user']->displayName() }} - {{ $candidate['score'] }}
                                @if ($candidate['reasons'])
                                    <ul>
                                        @foreach ($candidate['reasons'] as $reason)
                                            <li>{{ $reason }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </article>
            @empty
                <p>Semua slot sudah terisi.</p>
            @endforelse
        </section>
    @endif
@endsection
