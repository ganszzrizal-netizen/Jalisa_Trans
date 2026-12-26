<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\ProfilPerusahaan;

class LayananController extends Controller
{
    public function index()
    {
        return view('pages.layanan.index', [
            'profil' => ProfilPerusahaan::first(),
            'layanan' => Layanan::active()->ordered()->get(),
        ]);
    }

    public function show(Layanan $layanan)
    {
        return view('pages.layanan.show', [
            'profil' => ProfilPerusahaan::first(),
            'layanan' => $layanan,
            'lainnya' => Layanan::active()->where('id', '!=', $layanan->id)->ordered()->take(3)->get(),
        ]);
    }
}
