<?php

namespace App\Http\Controllers;

use App\Models\Knjiga;
use App\Models\Autor;
use Illuminate\Http\Request;

class KnjigaController extends Controller
{
    // GET /knjige — popis svih knjiga
    public function index(Request $request)
{
    $search = $request->input('search'); // Dohvati unos za pretraživanje

    $knjige = Knjiga::when($search, function ($query, $search) {
        return $query->where('naslov', 'like', '%' . $search . '%');
    })->paginate(10); // Dodaj paginaciju

    return view('knjige.index', compact('knjige', 'search'));
}

    // GET /knjige/create — forma za unos
    public function create()
    {
        $autori = Autor::orderBy('prezime')->get();
        return view('knjige.create', compact('autori'));
    }

    // POST /knjige — spremi novi zapis
    public function store(Request $request)
    {
        $request->validate([
            'naslov'   => 'required|min:2|max:255',
            'autor_id' => 'required|exists:autori,id',
            'godina'   => 'required|integer|min:1000|max:2100',
            'zanr'     => 'required|min:2|max:100',
            'opis'     => 'nullable|max:2000',
        ]);

        Knjiga::create($request->all());

        return redirect()->route('knjige.index')
            ->with('success', 'Knjiga je uspješno dodana!');
    }

    // GET /knjige/{knjiga}/edit — forma za uređivanje
    

    // PUT /knjige/{knjiga} — spremi izmjene
    public function update(Request $request, Knjiga $knjige)
    {
        $validated = $request->validate([
            'naslov'   => 'required|min:2|max:255',
            'autor_id' => 'required|exists:autori,id',
            'godina'   => 'required|integer|min:1000|max:2100',
            'zanr'     => 'required|min:2|max:100',
            'opis'     => 'nullable|max:2000',
        ]);

        $knjige->update($validated);

        return redirect()->route('knjige.index')
            ->with('success', 'Knjiga je uspješno ažurirana!');
    }

    // DELETE /knjige/{knjiga} — obriši
    public function destroy(Knjiga $knjige)
    {
        $knjige->delete();

        return redirect()->route('knjige.index')
            ->with('success', 'Knjiga je obrisana.');
    }
    public function edit(Knjiga $knjige)
{
    $autori = Autor::all(); // Fetch all authors from the database
    return view('knjige.edit', [
        'knjiga' => $knjige,
        'autori' => $autori,
    ]);
}
}