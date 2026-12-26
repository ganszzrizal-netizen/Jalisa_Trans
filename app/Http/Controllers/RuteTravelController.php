<?php

namespace App\Http\Controllers;

use App\Models\ProfilPerusahaan;
use App\Models\RuteTravel;

class RuteTravelController extends Controller
{
    public function index()
    {
        return view('pages.rute.index', [
            'profil' => ProfilPerusahaan::first(),
            'rute' => RuteTravel::active()->with('armada')->get(),
        ]);
    }
}
