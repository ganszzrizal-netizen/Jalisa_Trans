<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\ProfilPerusahaan;

class ArtikelController extends Controller
{
    public function index()
    {
        return view('pages.artikel.index', [
            'profil' => ProfilPerusahaan::first(),
            'artikel' => Artikel::published()->latest('published_at')->paginate(9),
        ]);
    }

    public function show(Artikel $artikel)
    {
        abort_unless($artikel->is_published, 404);

        return view('pages.artikel.show', [
            'profil' => ProfilPerusahaan::first(),
            'artikel' => $artikel,
            'lainnya' => Artikel::published()->where('id', '!=', $artikel->id)->latest('published_at')->take(3)->get(),
        ]);
    }
}
