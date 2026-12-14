@extends('layouts.app')

@section('title', 'Buat Proyek - Kolaboo')

@section('content')
    <h1>Buat Proyek</h1>

    @include('partials.errors')

    <form method="POST" action="{{ route('projects.store') }}">
        @csrf

        <label>
            Judul
            <input type="text" name="title" value="{{ old('title') }}" required>
        </label>
        <label>
            Deskripsi
            <textarea name="description" required>{{ old('description') }}</textarea>
        </label>
        <label>
            Kategori
            <select name="category_id">
                <option value="">Tanpa kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((int) old('category_id') === $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </label>
        <label>
            Mode kerja
            <select name="work_mode" required>
                @foreach ($workModes as $mode)
                    <option value="{{ $mode->value }}" @selected(old('work_mode', 'online') === $mode->value)>
                        {{ $mode->label() }}
                    </option>
                @endforeach
            </select>
        </label>
        <label>
            Durasi
            <input type="text" name="duration" value="{{ old('duration') }}" placeholder="Contoh: 2 bulan">
        </label>

        <fieldset>
            <legend>Peran yang dibutuhkan</legend>
            @foreach ($roles as $role)
                <label>
                    <input
                        type="checkbox"
                        name="roles[]"
                        value="{{ $role->id }}"
                        @checked(in_array($role->id, old('roles', [])))
                    >
                    {{ $role->name }}
                    @if ($role->skills->isNotEmpty())
                        ({{ $role->skills->pluck('name')->join(', ') }})
                    @endif
                </label>
            @endforeach
        </fieldset>

        <button type="submit">Buat proyek</button>
    </form>
@endsection
