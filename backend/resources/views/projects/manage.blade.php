@extends('layouts.app')

@section('title', 'Kelola '.$project->title.' - Kolaboo')

@section('content')
    <p><a href="{{ route('projects.show', $project) }}">Kembali ke proyek</a></p>

    <h1>Kelola {{ $project->title }}</h1>
    <p>{{ $project->category?->name }} &middot; {{ $project->work_mode->label() }} &middot; {{ $project->status->label() }}</p>
    <p><a href="{{ route('projects.edit', $project) }}">Edit proyek</a></p>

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

    <section>
        <h2>Lamaran masuk</h2>
        @forelse ($project->applications as $application)
            <article>
                <h3>{{ $application->applicant->displayName() }}</h3>
                <p>Peran: {{ $application->projectRole?->displayTitle() ?: '-' }} &middot; Status: {{ $application->status->label() }}</p>
                <p>{{ $application->message }}</p>

                @if ($application->status->isPending())
                    <form method="POST" action="{{ route('applications.accept', $application) }}">
                        @csrf
                        <button type="submit">Terima</button>
                    </form>
                    <form method="POST" action="{{ route('applications.reject', $application) }}">
                        @csrf
                        <button type="submit">Tolak</button>
                    </form>
                @endif
            </article>
        @empty
            <p>Belum ada lamaran.</p>
        @endforelse
    </section>

    <section>
        <h2>Undang anggota</h2>

        @if ($openRoles->isEmpty())
            <p>Tidak ada peran terbuka.</p>
        @else
            <form method="POST" action="{{ route('invitations.store', $project) }}">
                @csrf
                <label>
                    Username
                    <input type="text" name="username" required placeholder="username kandidat">
                </label>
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
                    <textarea name="message"></textarea>
                </label>
                <button type="submit">Kirim undangan</button>
            </form>
        @endif

        <h3>Undangan terkirim</h3>
        @forelse ($project->invitations as $invitation)
            <p>{{ $invitation->invitee->displayName() }} - {{ $invitation->projectRole?->displayTitle() }} - {{ $invitation->status->label() }}</p>
        @empty
            <p>Belum ada undangan.</p>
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
                            <li>{{ $candidate['user']->displayName() }} - {{ $candidate['score'] }}</li>
                        @endforeach
                    </ol>
                </article>
            @empty
                <p>Semua slot sudah terisi.</p>
            @endforelse
        </section>
    @endif
@endsection
