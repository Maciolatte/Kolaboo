@extends('layouts.app')

@section('title', 'Favorit Saya - Kolaboo')

@section('content')
    <h1>Favorit Saya</h1>

    <p><a href="{{ route('projects.index') }}">Jelajah proyek</a></p>

    @forelse ($projects as $project)
        <article>
            <h2><a href="{{ route('projects.show', $project) }}">{{ $project->title }}</a></h2>
            <p>{{ $project->category?->name }} &middot; {{ $project->work_mode->label() }} &middot; {{ $project->status->label() }}</p>
            <p>{{ Str::limit($project->description, 160) }}</p>
            <p>Pemilik: {{ $project->owner->displayName() }}</p>
            <p>Anggota: {{ $project->active_members_count }} &middot; Peran terbuka: {{ $project->openRoles->count() }}</p>
        </article>
    @empty
        <p>Belum ada proyek favorit.</p>
    @endforelse

    {{ $projects->links() }}
@endsection
