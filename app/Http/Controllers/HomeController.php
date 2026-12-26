<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use App\Models\Artikel;
use App\Models\Keunggulan;
use App\Models\Kontak;
use App\Models\Layanan;
use App\Models\PaketWisata;
use App\Models\ProfilPerusahaan;
use App\Models\RuteTravel;
use App\Models\Testimoni;

class HomeController extends Controller
{
    public function __invoke()
    {
        $profil = ProfilPerusahaan::first();

        return view('pages.home', [
            'profil' => $profil,
            'keunggulan' => Keunggulan::ordered()->get(),
            'layanan' => Layanan::active()->ordered()->get(),
            'rute' => RuteTravel::active()->with('armada')->latest()->take(6)->get(),
            'armada' => Armada::active()->ordered()->get(),
            'paketWisata' => PaketWisata::active()->take(4)->get(),
            'testimoni' => Testimoni::latest()->take(3)->get(),
            'artikel' => Artikel::published()->latest('published_at')->take(3)->get(),
            'kontak' => Kontak::ordered()->get(),
        ]);
    }
}
