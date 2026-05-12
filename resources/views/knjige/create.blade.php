@extends('layout')

@section('title', 'Dodaj knjigu')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">📖 Dodaj novu knjigu</h5>
            </div>
            <div class="card-body">

                <form action="{{ route('knjige.store') }}" method="POST">
                    @csrf

                    {{-- Naslov --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Naslov *</label>
                        <input type="text" name="naslov"
                               class="form-control @error('naslov') is-invalid @enderror"
                               value="{{ old('naslov') }}"
                               placeholder="Upiši naslov knjige">
                        @error('naslov')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Autor --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Autor *</label>
                        <select name="autor_id"
                                class="form-select @error('autor_id') is-invalid @enderror">
                            <option value="">-- Odaberi autora --</option>
                            @foreach($autori as $autor)
                                <option value="{{ $autor->id }}"
                                    {{ old('autor_id') == $autor->id ? 'selected' : '' }}>
                                    {{ $autor->prezime }}, {{ $autor->ime }}
                                </option>
                            @endforeach
                        </select>
                        @error('autor_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Godina i Žanr u jednom redu --}}
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Godina *</label>
                            <input type="number" name="godina"
                                   class="form-control @error('godina') is-invalid @enderror"
                                   value="{{ old('godina') }}"
                                   min="1000" max="2100">
                            @error('godina')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="form-label fw-bold">Žanr *</label>
                            <input type="text" name="zanr"
                                   class="form-control @error('zanr') is-invalid @enderror"
                                   value="{{ old('zanr') }}"
                                   placeholder="npr. Roman, Poezija, Krimić...">
                            @error('zanr')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Opis --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">Opis</label>
                        <textarea name="opis" rows="4"
                                  class="form-control @error('opis') is-invalid @enderror"
                                  placeholder="Kratki opis knjige (neobavezno)">{{ old('opis') }}</textarea>
                        @error('opis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-danger">Spremi knjigu</button>
                        <a href="{{ route('knjige.index') }}" class="btn btn-outline-secondary">Odustani</a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection