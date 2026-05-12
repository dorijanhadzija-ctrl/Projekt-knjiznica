@extends('layout')

@section('content')
<div class="container">
    <h1 class="mb-4">Popis knjiga</h1>

    {{-- Pretraživanje --}}
    <form method="GET" action="{{ route('knjige.index') }}" class="mb-4">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Pretraži knjige po naslovu..." value="{{ $search }}">
            <button type="submit" class="btn btn-primary">Pretraži</button>
        </div>
    </form>

    {{-- Ukupan broj knjiga --}}
    <p>{{ $knjige->total() }} knjiga ukupno</p>

    {{-- Tablica knjiga --}}
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Naslov</th>
                <th>Autor</th>
                <th>Akcije</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($knjige as $knjiga)
                <tr>
                    <td>{{ $knjiga->naslov }}</td>
                    <td>{{ $knjiga->autor->ime }} {{ $knjiga->autor->prezime }}</td>
                    <td>
                        <a href="{{ route('knjige.edit', $knjiga) }}" class="btn btn-sm btn-primary">Uredi</a>
                        <form action="{{ route('knjige.destroy', $knjiga) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Obriši</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Paginacija --}}
    {{ $knjige->links() }}
</div>
@endsection