<?php

namespace App\Http\Controllers;

use App\Models\Keunggulan;
use App\Models\ProfilPerusahaan;

class TentangController extends Controller
{
    public function index()
    {
        return view('pages.tentang.index', [
            'profil' => ProfilPerusahaan::first(),
            'keunggulan' => Keunggulan::ordered()->get(),
        ]);
    }
}
