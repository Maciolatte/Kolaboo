@extends('layouts.app')

@section('title', 'Undangan Saya - Kolaboo')

@section('content')
    <h1>Undangan Saya</h1>

    @forelse ($invitations as $invitation)
        <article>
            <h2><a href="{{ route('projects.show', $invitation->project) }}">{{ $invitation->project->title }}</a></h2>
            <p>Peran: {{ $invitation->projectRole?->displayTitle() ?: '-' }}</p>
            <p>Dari: {{ $invitation->inviter?->displayName() ?: 'Tim proyek' }}</p>
            <p>Status: {{ $invitation->status->label() }}</p>
            <p>{{ $invitation->message }}</p>

            @if ($invitation->status->isPending())
                <form method="POST" action="{{ route('invitations.accept', $invitation) }}">
                    @csrf
                    <button type="submit">Terima</button>
                </form>
                <form method="POST" action="{{ route('invitations.decline', $invitation) }}">
                    @csrf
                    <button type="submit">Tolak</button>
                </form>
            @endif
        </article>
    @empty
        <p>Belum ada undangan.</p>
    @endforelse

    {{ $invitations->links() }}
@endsection
