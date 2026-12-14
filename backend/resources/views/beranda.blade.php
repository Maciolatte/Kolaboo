@extends('layouts.app')

@section('title', 'Beranda - Kolaboo')

@section('content')
    <h1>Halo, {{ $profile->display_name }}!</h1>
    <p>{{ $profile->headline ?: 'Lengkapi profilmu supaya rekomendasi tim makin akurat.' }}</p>

    <div style="display:flex;flex-wrap:wrap;gap:8px">
        <span class="chipbar">Lamaran menunggu: {{ $pendingApplications }}</span>
        <span class="chipbar">Undangan masuk: {{ $pendingInvitations }}</span>
        <a class="chipbar" href="{{ route('projects.create') }}">+ Buat proyek</a>
    </div>

    <section>
        <h2>Rekomendasi Peran</h2>
        @forelse ($recommendations as $recommendation)
            <article>
                <h3>{{ $recommendation['role']->name }} &middot; {{ round($recommendation['score'] * 100) }}%</h3>
                <p>{{ $recommendation['role']->description }}</p>
                @if ($recommendation['reasons'])
                    <ul>
                        @foreach ($recommendation['reasons'] as $reason)
                            <li>{{ $reason }}</li>
                        @endforeach
                    </ul>
                @endif
            </article>
        @empty
            <p>Lengkapi skill dan minatmu untuk melihat rekomendasi peran.</p>
        @endforelse
        <p><a href="{{ route('profile.skills.edit') }}">Atur skill dan minat</a></p>
    </section>

    <section>
        <h2>Proyek yang sedang mencari anggota</h2>
        @forelse ($openProjects as $project)
            <article>
                <h3><a href="{{ route('projects.show', $project) }}">{{ $project->title }}</a></h3>
                <p>{{ $project->category?->name }} &middot; {{ $project->work_mode->label() }}</p>
                <p>{{ Str::limit($project->description, 140) }}</p>
                <p>Anggota: {{ $project->active_members_count }} &middot; Peran terbuka: {{ $project->openRoles->count() }}</p>
            </article>
        @empty
            <p>Belum ada proyek terbuka.</p>
        @endforelse
        <p><a href="{{ route('projects.index') }}">Lihat semua proyek</a></p>
    </section>

    <section>
        <h2>Proyek saya</h2>
        @forelse ($myProjects as $project)
            <article>
                <h3><a href="{{ route('projects.show', $project) }}">{{ $project->title }}</a></h3>
                <p>{{ $project->status->label() }} &middot; {{ $project->active_members_count }} anggota</p>
                @if ($project->isOwnedBy(auth()->user()))
                    <p><a href="{{ route('projects.manage', $project) }}">Kelola proyek</a></p>
                @endif
            </article>
        @empty
            <p>Kamu belum tergabung di proyek mana pun.</p>
        @endforelse
    </section>
@endsection
