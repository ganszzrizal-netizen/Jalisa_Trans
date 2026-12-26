<?php

namespace App\Http\Controllers;

use App\Models\Testimoni;
use Illuminate\Http\Request;

class TestimoniController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:80'],
            'asal' => ['nullable', 'string', 'max:80'],
            'isi' => ['required', 'string', 'max:1000'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        $avatars = ['images/avatar-1.jpg', 'images/avatar-2.jpg', 'images/avatar-3.jpg'];

        Testimoni::create([
            'nama' => $data['nama'],
            'asal' => $data['asal'] ?: 'Pelanggan',
            'isi' => $data['isi'],
            'rating' => $data['rating'],
            'foto' => $avatars[array_rand($avatars)],
            'is_demo' => false,
        ]);

        return redirect(url('/#testimoni'))->with('success_testimoni', 'Terima kasih! Ulasan Anda berhasil dikirim.');
    }
}
