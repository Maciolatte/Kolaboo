@extends('layouts.app')

@section('title', 'Atur Portofolio - Kolaboo')

@section('content')
    <h1>Atur Portofolio</h1>

    @include('partials.errors')

    <form method="POST" action="{{ route('profile.portfolios.update') }}">
        @csrf
        @method('PUT')

        <div data-rows="portfolio-rows" style="display:flex;flex-direction:column;gap:12px">
            @foreach ($profile->portfolios as $index => $portfolio)
                <fieldset data-row>
                    <legend>Portofolio {{ $index + 1 }}</legend>

                    <label>
                        Judul
                        <input type="text" name="portfolios[{{ $index }}][title]" value="{{ old('portfolios.'.$index.'.title', $portfolio->title) }}" required>
                    </label>
                    <label>
                        URL
                        <input type="url" name="portfolios[{{ $index }}][url]" value="{{ old('portfolios.'.$index.'.url', $portfolio->url) }}">
                    </label>
                    <label>
                        Peran
                        <select name="portfolios[{{ $index }}][role_id]">
                            <option value="">Tanpa peran</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}" @selected((int) old('portfolios.'.$index.'.role_id', $portfolio->role_id) === $role->id)>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                    </label>
                    <label>
                        Deskripsi
                        <textarea name="portfolios[{{ $index }}][description]">{{ old('portfolios.'.$index.'.description', $portfolio->description) }}</textarea>
                    </label>
                    <button type="button" class="btn sm" data-remove-row>Hapus</button>
                </fieldset>
            @endforeach
        </div>

        @if ($profile->portfolios->isEmpty())
            <p>Belum ada portofolio. Klik tombol di bawah untuk menambahkan.</p>
        @endif

        <button type="button" class="btn sm" data-add-row="portfolio-rows" data-template="portfolio-template">+ Tambah portofolio</button>
        <button type="submit">Simpan portofolio</button>
    </form>

    <template id="portfolio-template">
        <fieldset data-row>
            <legend>Portofolio baru</legend>
            <label>
                Judul
                <input type="text" name="portfolios[__INDEX__][title]" required>
            </label>
            <label>
                URL
                <input type="url" name="portfolios[__INDEX__][url]">
            </label>
            <label>
                Peran
                <select name="portfolios[__INDEX__][role_id]">
                    <option value="">Tanpa peran</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                Deskripsi
                <textarea name="portfolios[__INDEX__][description]"></textarea>
            </label>
            <button type="button" class="btn sm" data-remove-row>Hapus</button>
        </fieldset>
    </template>
@endsection
