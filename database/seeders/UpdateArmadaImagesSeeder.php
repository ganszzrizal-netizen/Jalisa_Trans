<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Armada;

class UpdateArmadaImagesSeeder extends Seeder
{
    public function run(): void
    {
        Armada::where('nama', 'Toyota Hiace')
            ->update(['gambar' => 'images/hiacee.jpg']);

        Armada::where('nama', 'Toyota Innova')
            ->update(['gambar' => 'images/innovaa.jpg']);

        Armada::where('nama', 'Toyota Avanza')
            ->update(['gambar' => 'images/vanzaa.jpg']);
    }
}