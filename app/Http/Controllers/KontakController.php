<?php

namespace App\Http\Controllers;

use App\Models\Kontak;
use App\Models\ProfilPerusahaan;

class KontakController extends Controller
{
    public function index()
    {
        return view('pages.kontak.index', [
            'profil' => ProfilPerusahaan::first(),
            'kontak' => Kontak::ordered()->get(),
        ]);
    }
}
