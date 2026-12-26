<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use App\Models\ProfilPerusahaan;

class ArmadaController extends Controller
{
    public function index()
    {
        return view('pages.armada.index', [
            'profil' => ProfilPerusahaan::first(),
            'armada' => Armada::active()->ordered()->get(),
        ]);
    }
}
