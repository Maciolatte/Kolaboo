@extends('layouts.app')

@section('title', 'Jelajah Proyek - Kolaboo')

@section('content')
    <h1>Jelajah Proyek</h1>

    <a href="{{ route('projects.create') }}">Buat proyek</a>
    <a href="{{ route('projects.favorites') }}">Favorit saya</a>

    <form method="GET" action="{{ route('projects.index') }}">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari proyek...">
        <select name="category">
            <option value="">Semua kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <select name="work_mode">
            <option value="">Semua mode</option>
            @foreach ($workModes as $mode)
                <option value="{{ $mode->value }}" @selected(request('work_mode') === $mode->value)>
                    {{ $mode->label() }}
                </option>
            @endforeach
        </select>
        <button type="submit">Cari</button>
    </form>

    @forelse ($projects as $project)
        <article>
            <h2><a href="{{ route('projects.show', $project) }}">{{ $project->title }}</a></h2>
            <p>{{ $project->category?->name }} &middot; {{ $project->work_mode->label() }} &middot; {{ $project->status->label() }}</p>
            <p>{{ Str::limit($project->description, 160) }}</p>
            <p>Pemilik: {{ $project->owner->displayName() }}</p>
            <p>Anggota: {{ $project->active_members_count }} &middot; Peran terbuka: {{ $project->openRoles->count() }}</p>
        </article>
    @empty
        <p>Belum ada proyek yang cocok.</p>
    @endforelse

    {{ $projects->links() }}
@endsection
