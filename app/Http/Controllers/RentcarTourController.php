<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use App\Models\Layanan;
use App\Models\PaketWisata;
use App\Models\ProfilPerusahaan;

class RentcarTourController extends Controller
{
    public function index()
    {
        return view('pages.rentcar-tour.index', [
            'profil' => ProfilPerusahaan::first(),
            'paketWisata' => PaketWisata::active()->get(),
            'armada' => Armada::active()->ordered()->get(),
            'layanan' => Layanan::active()
                ->whereIn('slug', ['reguler-travel', 'carter-mobil', 'paket-wisata'])
                ->ordered()->get(),
        ]);
    }
}
