@extends('layouts.app')

@section('title', 'Atur Skill - Kolaboo')

@section('content')
    <h1>Atur Skill</h1>

    @include('partials.errors')

    <form method="POST" action="{{ route('profile.skills.update') }}">
        @csrf
        @method('PUT')

        @foreach ($skills as $skill)
            <div>
                <input type="hidden" name="skills[{{ $skill->id }}][id]" value="{{ $skill->id }}">
                <label>
                    {{ $skill->name }}
                    <select name="skills[{{ $skill->id }}][level]">
                        @foreach (range(0, 5) as $level)
                            <option value="{{ $level }}" @selected((int) old('skills.'.$skill->id.'.level', $profile->skillLevel($skill->id)) === $level)>
                                {{ $level === 0 ? 'Tidak dipilih' : $level }}
                            </option>
                        @endforeach
                    </select>
                </label>
            </div>
        @endforeach

        <button type="submit">Simpan skill</button>
    </form>
@endsection
