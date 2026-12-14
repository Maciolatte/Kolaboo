@extends('layouts.app')

@section('title', 'Lamaran Saya - Kolaboo')

@section('content')
    <h1>Lamaran Saya</h1>

    @forelse ($applications as $application)
        <article>
            <h2><a href="{{ route('projects.show', $application->project) }}">{{ $application->project->title }}</a></h2>
            <p>Peran: {{ $application->projectRole?->displayTitle() ?: '-' }}</p>
            <p>Status: {{ $application->status->label() }}</p>
            <p>{{ $application->message }}</p>

            @if ($application->status->isPending())
                <form method="POST" action="{{ route('applications.withdraw', $application) }}">
                    @csrf
                    <button type="submit">Batalkan lamaran</button>
                </form>
            @endif
        </article>
    @empty
        <p>Belum ada lamaran.</p>
    @endforelse

    {{ $applications->links() }}
@endsection
