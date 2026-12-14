@extends('layouts.app')

@section('title', 'Edit '.$project->title.' - Kolaboo')

@section('content')
    <p><a href="{{ route('projects.show', $project) }}">Kembali ke detail proyek</a></p>

    <h1>Edit Proyek</h1>

    @include('partials.errors')

    <form method="POST" action="{{ route('projects.update', $project) }}">
        @csrf
        @method('PATCH')

        <label>
            Judul
            <input type="text" name="title" value="{{ old('title', $project->title) }}" required>
        </label>
        <label>
            Deskripsi
            <textarea name="description" required>{{ old('description', $project->description) }}</textarea>
        </label>
        <label>
            Kategori
            <select name="category_id">
                <option value="">Tanpa kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((int) old('category_id', $project->category_id) === $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </label>
        <label>
            Mode kerja
            <select name="work_mode" required>
                @foreach ($workModes as $mode)
                    <option value="{{ $mode->value }}" @selected(old('work_mode', $project->work_mode->value) === $mode->value)>
                        {{ $mode->label() }}
                    </option>
                @endforeach
            </select>
        </label>
        <label>
            Durasi
            <input type="text" name="duration" value="{{ old('duration', $project->duration) }}" placeholder="Contoh: 2 bulan">
        </label>
        <label>
            Status
            <select name="status" required>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected(old('status', $project->status->value) === $status->value)>
                        {{ $status->label() }}
                    </option>
                @endforeach
            </select>
        </label>

        <button type="submit">Simpan perubahan</button>
    </form>

    <form method="POST" action="{{ route('projects.destroy', $project) }}" onsubmit="return confirm('Hapus proyek ini? Tindakan ini tidak bisa dibatalkan.');">
        @csrf
        @method('DELETE')
        <button type="submit">Hapus proyek</button>
    </form>
@endsection
