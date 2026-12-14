@extends('layouts.app')

@section('title', 'Atur Minat - Kolaboo')

@section('content')
    <h1>Atur Minat</h1>

    @include('partials.errors')

    <form method="POST" action="{{ route('profile.interests.update') }}">
        @csrf
        @method('PUT')

        @foreach ($interests as $interest)
            <label>
                <input
                    type="checkbox"
                    name="interests[]"
                    value="{{ $interest->id }}"
                    @checked(in_array($interest->id, old('interests', $profile->interests->pluck('id')->all())))
                >
                {{ $interest->name }}
            </label>
        @endforeach

        <button type="submit">Simpan minat</button>
    </form>
@endsection
