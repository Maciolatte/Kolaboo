@extends('layouts.app')

@section('title', 'Atur Pengalaman - Kolaboo')

@section('content')
    <h1>Atur Pengalaman</h1>

    @include('partials.errors')

    <form method="POST" action="{{ route('profile.experiences.update') }}">
        @csrf
        @method('PUT')

        <div data-rows="experience-rows" style="display:flex;flex-direction:column;gap:12px">
            @foreach ($profile->experiences as $index => $experience)
                <fieldset data-row>
                    <legend>Pengalaman {{ $index + 1 }}</legend>

                    <label>
                        Judul
                        <input type="text" name="experiences[{{ $index }}][title]" value="{{ old('experiences.'.$index.'.title', $experience->title) }}" required>
                    </label>
                    <label>
                        Peran
                        <select name="experiences[{{ $index }}][role_id]">
                            <option value="">Tanpa peran</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}" @selected((int) old('experiences.'.$index.'.role_id', $experience->role_id) === $role->id)>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                    </label>
                    <label>
                        Tahun
                        <input type="number" name="experiences[{{ $index }}][year]" value="{{ old('experiences.'.$index.'.year', $experience->year) }}" min="1990" max="2100">
                    </label>
                    <label>
                        Deskripsi
                        <textarea name="experiences[{{ $index }}][description]">{{ old('experiences.'.$index.'.description', $experience->description) }}</textarea>
                    </label>
                    <label>
                        Skill yang dipakai
                        <select name="experiences[{{ $index }}][skills][]" multiple>
                            @foreach ($skills as $skill)
                                <option value="{{ $skill->id }}" @selected(in_array($skill->id, old('experiences.'.$index.'.skills', $experience->skills->pluck('id')->all())))>
                                    {{ $skill->name }}
                                </option>
                            @endforeach
                        </select>
                    </label>
                    <button type="button" class="btn sm" data-remove-row>Hapus</button>
                </fieldset>
            @endforeach
        </div>

        @if ($profile->experiences->isEmpty())
            <p>Belum ada pengalaman. Klik tombol di bawah untuk menambahkan.</p>
        @endif

        <button type="button" class="btn sm" data-add-row="experience-rows" data-template="experience-template">+ Tambah pengalaman</button>
        <button type="submit">Simpan pengalaman</button>
    </form>

    <template id="experience-template">
        <fieldset data-row>
            <legend>Pengalaman baru</legend>
            <label>
                Judul
                <input type="text" name="experiences[__INDEX__][title]" required>
            </label>
            <label>
                Peran
                <select name="experiences[__INDEX__][role_id]">
                    <option value="">Tanpa peran</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                Tahun
                <input type="number" name="experiences[__INDEX__][year]" min="1990" max="2100">
            </label>
            <label>
                Deskripsi
                <textarea name="experiences[__INDEX__][description]"></textarea>
            </label>
            <label>
                Skill yang dipakai
                <select name="experiences[__INDEX__][skills][]" multiple>
                    @foreach ($skills as $skill)
                        <option value="{{ $skill->id }}">{{ $skill->name }}</option>
                    @endforeach
                </select>
            </label>
            <button type="button" class="btn sm" data-remove-row>Hapus</button>
        </fieldset>
    </template>
@endsection
