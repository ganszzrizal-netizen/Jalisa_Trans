<?php

namespace Database\Seeders;

use App\Models\Armada;
use App\Models\Artikel;
use App\Models\Keunggulan;
use App\Models\Kontak;
use App\Models\Layanan;
use App\Models\PaketWisata;
use App\Models\ProfilPerusahaan;
use App\Models\RuteTravel;
use App\Models\Testimoni;
use Illuminate\Database\Seeder;

class JalisaSeeder extends Seeder
{
    public function run(): void
    {
        ProfilPerusahaan::query()->delete();
        ProfilPerusahaan::create([
            'nama' => 'JALISA TRANS',
            'tagline' => 'Travel Aman, Nyaman, dan Terpercaya',
            'deskripsi' => 'JALISA TRANS adalah perusahaan penyedia jasa transportasi dan travel yang melayani perjalanan antar kota, '
                . 'reguler travel, antar jemput bandara, paket wisata, carter mobil, hingga pengiriman paket. '
                . 'Dengan armada terawat dan driver profesional, kami siap mengantar Anda dengan aman, nyaman, dan tepat waktu.',
            'sejarah' => "JALISA TRANS berawal dari sebuah layanan travel antar kota dengan satu unit kendaraan yang dikelola langsung oleh pemilik. "
                . "Berkat kepercayaan pelanggan, layanan kami terus berkembang hingga kini menghadirkan berbagai pilihan armada dan layanan perjalanan.\n\n"
                . "Seiring waktu, JALISA TRANS melengkapi layanan dengan reguler travel, antar jemput bandara, paket wisata, carter mobil, dan pengiriman paket. "
                . "Kami percaya bahwa perjalanan yang baik lahir dari pelayanan yang tulus, kendaraan yang terawat, dan driver yang profesional.\n\n"
                . "[DEMO] Ganti bagian sejarah ini dengan cerita resmi perusahaan Anda.",
            'visi' => 'Menjadi mitra transportasi dan travel pilihan utama masyarakat dengan pelayanan yang aman, nyaman, dan terpercaya.',
            'misi' => [
                'Memberikan pelayanan perjalanan yang aman, nyaman, dan tepat waktu.',
                'Menjaga kualitas armada melalui perawatan berkala.',
                'Menghadirkan driver yang profesional, ramah, dan berpengalaman.',
                'Menawarkan harga yang jujur, transparan, dan terjangkau.',
                'Membangun kepercayaan pelanggan melalui pelayanan yang tulus.',
            ],
            'alamat' => config('jalisa.alamat'),
            'telepon' => config('jalisa.telepon_display'),
            'email' => config('jalisa.email'),
            'jam_operasional' => config('jalisa.jam_operasional'),
            'foto' => 'images/about.jpg',
        ]);

        Layanan::query()->delete();
        $layanan = [
            ['nama' => 'Travel Antar Kota', 'slug' => 'travel-antar-kota', 'icon' => 'fa-solid fa-bus', 'gambar' => 'images/travel-antar-kota.jpg', 'deskripsi' => 'Perjalanan antar kota dengan armada nyaman, jadwal fleksibel, dan driver berpengalaman.'],
            ['nama' => 'Reguler Travel', 'slug' => 'reguler-travel', 'icon' => 'fa-solid fa-route', 'gambar' => 'images/regulerr.jpg', 'deskripsi' => 'Antar jemput penumpang antar kota dengan jadwal rutin dan armada nyaman.'],
            ['nama' => 'Antar Jemput Bandara', 'slug' => 'antar-jemput-bandara', 'icon' => 'fa-solid fa-plane-arrival', 'gambar' => 'images/bandaraa.jpg', 'deskripsi' => 'Layanan antar jemput bandara tepat waktu agar perjalanan Anda bebas khawatir.'],
            ['nama' => 'Paket Wisata', 'slug' => 'paket-wisata', 'icon' => 'fa-solid fa-mountain-sun', 'gambar' => 'images/paket-liburan.jpg', 'deskripsi' => 'Paket wisata menarik ke destinasi favorit bersama keluarga dan rekan terdekat.'],
            ['nama' => 'Carter Mobil', 'slug' => 'carter-mobil', 'icon' => 'fa-solid fa-van-shuttle', 'gambar' => 'images/svc-carter.jpg', 'deskripsi' => 'Carter kendaraan plus driver untuk berbagai keperluan dengan durasi yang fleksibel.'],
            ['nama' => 'Pengiriman Paket', 'slug' => 'pengiriman-paket', 'icon' => 'fa-solid fa-box', 'gambar' => 'images/svc-paket.jpg', 'deskripsi' => 'Jasa pengiriman paket antar kota yang cepat, aman, dan dapat dipantau.'],
        ];
        foreach ($layanan as $i => $item) {
            Layanan::create($item + ['urutan' => $i + 1, 'is_active' => true]);
        }

        Armada::query()->delete();
        $armadaData = [
            ['nama' => 'Toyota Hiace', 'kapasitas' => '14 Penumpang', 'gambar' => 'images/hiacee.jpg', 'deskripsi' => 'Kendaraan berkapasitas besar, ideal untuk travel antar kota dan rombongan.'],
            ['nama' => 'Toyota Innova', 'kapasitas' => '7 Penumpang', 'gambar' => 'images/innovaa.jpg', 'deskripsi' => 'MPV nyaman dan bertenaga untuk perjalanan keluarga maupun bisnis.'],
            ['nama' => 'Toyota Avanza', 'kapasitas' => '7 Penumpang', 'gambar' => 'images/vanzaa.jpg', 'deskripsi' => 'Mobil keluarga yang lincah, hemat bahan bakar, dan nyaman dikendarai.'],
            ['nama' => 'Toyata Rush', 'kapasitas' => '7 Penumpang', 'gambar' => 'images/Rush.jpg', 'deskripsi' => 'MPV modern dengan kabin lapang dan kenyamanan ekstra untuk perjalanan jauh.'],
        ];
        $armada = [];
        foreach ($armadaData as $i => $item) {
            $armada[] = Armada::create($item + ['urutan' => $i + 1, 'is_active' => true]);
        }

        RuteTravel::query()->delete();
        $ruteData = [
            ['kota_asal' => 'Banjar', 'kota_tujuan' => 'Yogyakarta', 'harga' => 75000, 'jenis_kendaraan' => 'Toyota Hiace', 'estimasi' => '5.23 Jam', 'armada_id' => $armada[0]->id],
            ['kota_asal' => 'Banjar', 'kota_tujuan' => 'Bandung', 'harga' => 50000, 'jenis_kendaraan' => 'Toyota Avanza', 'estimasi' => '4.5 Jam', 'armada_id' => $armada[2]->id],
            ['kota_asal' => 'Banjar', 'kota_tujuan' => 'Jabodetabek', 'harga' => 125000, 'jenis_kendaraan' => 'Toyota Hiace', 'estimasi' => '3 Jam', 'armada_id' => $armada[0]->id],
            ['kota_asal' => 'Banjar', 'kota_tujuan' => 'Pangandaran', 'harga' => 90000, 'jenis_kendaraan' => 'Toyota Innova', 'estimasi' => '2 Jam', 'armada_id' => $armada[1]->id],
            ['kota_asal' => 'Banjar', 'kota_tujuan' => 'Cirebon', 'harga' => 150000, 'jenis_kendaraan' => 'Toyota Rush', 'estimasi' => '3.5 Jam', 'armada_id' => $armada[3]->id],
            ['kota_asal' => 'Bandung', 'kota_tujuan' => 'Yokyakarta', 'harga' => 325000, 'jenis_kendaraan' => 'Toyota Hiace', 'estimasi' => '8 Jam', 'armada_id' => $armada[0]->id],
            ['kota_asal' => 'Bandung', 'kota_tujuan' => 'Jabodetabek', 'harga' => 350000, 'jenis_kendaraan' => 'Toyota Hiace', 'estimasi' => '9 Jam', 'armada_id' => $armada[0]->id],
            ['kota_asal' => 'Bandung', 'kota_tujuan' => 'Pangandaran', 'harga' => 275000, 'jenis_kendaraan' => 'Toyota Innova', 'estimasi' => '6 Jam', 'armada_id' => $armada[1]->id],
        ];
        foreach ($ruteData as $item) {
            RuteTravel::create($item + ['is_active' => true]);
        }

        PaketWisata::query()->delete();
        $paket = [
            ['nama' => 'Wisata Candi Borobudur', 'slug' => 'wisata-candi-borobudur', 'harga' => 450000, 'durasi' => '1 Hari', 'gambar' => 'images/borobudur.jpg', 'deskripsi' => 'Jelajahi keindahan Candi Borobudur, salah satu warisan dunia yang memukau.'],
            ['nama' => 'Explore Dieng Plateau', 'slug' => 'explore-dieng-plateau', 'harga' => 550000, 'durasi' => '2 Hari 1 Malam', 'gambar' => 'images/dieng.jpg', 'deskripsi' => 'Nikmati udara sejuk dan panorama khas dataran tinggi Dieng bersama keluarga.'],
            ['nama' => 'Pantai Pangandaran ', 'slug' => 'pantai pangandaran', 'harga' => 400000, 'durasi' => '1 Hari', 'gambar' => 'images/pangandaran.jpg', 'deskripsi' => 'Wisata pantai eksotis di Pangandaran dengan pasir putih dan ombak yang memesona.'],
            ['nama' => 'Explore bromo', 'slug' => 'explore-bromo', 'harga' => 350000, 'durasi' => '1 Hari', 'gambar' => 'images/bromo.jpg', 'deskripsi' => 'Jelajahi keindahan Gunung Bromo, lautan pasir, dan panorama sunrise yang memukau bersama Jalisa Trans.'],
        ];
        foreach ($paket as $item) {
            PaketWisata::create($item + ['is_active' => true]);
        }

        Keunggulan::query()->delete();
        $keunggulan = [
            ['judul' => 'Tepat Waktu', 'deskripsi' => 'Kami menghargai waktu Anda dengan penjemputan dan keberangkatan yang tepat waktu.', 'icon' => 'fa-regular fa-clock'],
            ['judul' => 'Driver Profesional', 'deskripsi' => 'Driver berpengalaman, ramah, dan memahami rute perjalanan dengan baik.', 'icon' => 'fa-solid fa-user-tie'],
            ['judul' => 'Armada Bersih', 'deskripsi' => 'Armada selalu dibersihkan dan dirawat secara berkala demi kenyamanan Anda.', 'icon' => 'fa-solid fa-spray-can-sparkles'],
            ['judul' => 'Harga Terjangkau', 'deskripsi' => 'Harga jujur dan transparan tanpa biaya tersembunyi, ramah di kantong.', 'icon' => 'fa-solid fa-tags'],
        ];
        foreach ($keunggulan as $i => $item) {
            Keunggulan::create($item + ['urutan' => $i + 1]);
        }

        Artikel::query()->delete();
        $artikel = [
            [
                'judul' => 'Tips Perjalanan Jauh agar Tetap Nyaman dan Aman',
                'slug' => 'tips-perjalanan-jauh-agar-tetap-nyaman-dan-aman',
                'gambar' => 'images/dieng.jpg',
                'penulis' => 'Tim Jalisa Trans',
                'ringkasan' => 'Perjalanan jauh tetap menyenangkan bila dipersiapkan dengan baik. Simak tips berikut sebelum Anda berangkat.',
                'konten' => '<p>Perjalanan jauh tidak harus melelahkan. Dengan persiapan yang tepat, Anda dapat menikmati setiap momen perjalanan dengan nyaman dan aman.</p>'
                    . '<h3>1. Siapkan fisik dan istirahat cukup</h3><p>Pastikan Anda beristirahat dengan cukup sebelum berangkat agar tetap bugar selama perjalanan.</p>'
                    . '<h3>2. Bawa perlengkapan penting</h3><p>Bawa obat pribadi, air minum, dan perlengkapan sesuai kebutuhan perjalanan Anda.</p>'
                    . '<h3>3. Pilih kendaraan dan driver terpercaya</h3><p>Memilih penyedia travel yang terpercaya membuat perjalanan lebih tenang dan menyenangkan.</p>'
                    . '<p>[DEMO] Konten artikel ini adalah contoh dan dapat diganti dengan artikel asli.</p>',
                'published_at' => now()->subDays(2),
            ],
            [
                'judul' => 'Rekomendasi Destinasi Wisata Jawa Tengah dan Yogyakarta',
                'slug' => 'rekomendasi-destinasi-wisata-jawa-tengah-dan-yogyakarta',
                'gambar' => 'images/pangandaran.jpg',
                'penulis' => 'Tim Jalisa Trans',
                'ringkasan' => 'Dari candi bersejarah hingga pantai eksotis, ini dia destinasi favorit yang wajib Anda kunjungi.',
                'konten' => '<p>Jawa Tengah dan Yogyakarta menyimpan beragam destinasi wisata yang memikat, mulai dari warisan budaya hingga keindahan alam.</p>'
                    . '<h3>Candi Borobudur</h3><p>Salah satu keajaiban dunia yang menawarkan panorama dan nilai sejarah luar biasa.</p>'
                    . '<h3>Dieng Plateau</h3><p>Nikmati udara sejuk dan pemandangan khas dataran tinggi yang menenangkan.</p>'
                    . '<h3>Pantai Pangandaran</h3><p>Deretan pantai dengan pasir putih dan ombak yang memesona siap menyambut Anda.</p>'
                    . '<p>[DEMO] Konten artikel ini adalah contoh dan dapat diganti dengan artikel asli.</p>',
                'published_at' => now()->subDays(7),
            ],
            [
                'judul' => 'Pentingnya Memilih Travel Resmi dan Terpercaya',
                'slug' => 'pentingnya-memilih-travel-resmi-dan-terpercaya',
                'gambar' => 'images/logo-jalisa-tans.jpg',
                'penulis' => 'Tim Jalisa Trans',
                'ringkasan' => 'Memilih travel resmi memberi rasa aman, kenyamanan, dan kepastian selama perjalanan Anda.',
                'konten' => '<p>Memilih penyedia travel yang resmi dan terpercaya adalah investasi untuk kenyamanan perjalanan Anda.</p>'
                    . '<h3>Kendaraan terawat</h3><p>Travel resmi biasanya menjaga kondisi armada melalui perawatan berkala.</p>'
                    . '<h3>Driver profesional</h3><p>Driver berpengalaman memahami rute dan mengutamakan keselamatan penumpang.</p>'
                    . '<h3>Harga transparan</h3><p>Anda mendapatkan kepastian harga tanpa biaya tersembunyi.</p>'
                    . '<p>[DEMO] Konten artikel ini adalah contoh dan dapat diganti dengan artikel asli.</p>',
                'published_at' => now()->subDays(14),
            ],
        ];
        foreach ($artikel as $item) {
            Artikel::create($item + ['is_published' => true]);
        }

        Testimoni::query()->delete();
        $testimoni = [
            ['nama' => 'Budi Santoso', 'asal' => 'Yogyakarta', 'isi' => 'Pelayanan sangat ramah dan tepat waktu. Perjalanan terasa nyaman dengan driver yang profesional.', 'rating' => 5, 'foto' => 'images/avatar-1.jpg'],
            ['nama' => 'Siti Rahmawati', 'asal' => 'Solo', 'isi' => 'Armada bersih dan nyaman. Harga sesuai, tidak ada biaya tambahan yang mengejutkan.', 'rating' => 5, 'foto' => 'images/avatar-2.jpg'],
            ['nama' => 'Andi Pratama', 'asal' => 'Semarang', 'isi' => 'Sudah beberapa kali menggunakan Jalisa Trans dan selalu puas. Sangat direkomendasikan.', 'rating' => 5, 'foto' => 'images/avatar-3.jpg'],
        ];
        foreach ($testimoni as $item) {
            Testimoni::create($item + ['is_demo' => true]);
        }

        Kontak::query()->delete();
        $kontak = [
            ['label' => 'WhatsApp', 'nilai' => config('jalisa.telepon_display'), 'tipe' => 'whatsapp', 'icon' => 'fa-brands fa-whatsapp', 'urutan' => 1],
            ['label' => 'Telepon', 'nilai' => config('jalisa.telepon_display'), 'tipe' => 'telepon', 'icon' => 'fa-solid fa-phone', 'urutan' => 2],
            ['label' => 'Email', 'nilai' => config('jalisa.email'), 'tipe' => 'email', 'icon' => 'fa-solid fa-envelope', 'urutan' => 3],
            ['label' => 'Alamat', 'nilai' => config('jalisa.alamat'), 'tipe' => 'alamat', 'icon' => 'fa-solid fa-location-dot', 'urutan' => 4],
            ['label' => 'Jam Operasional', 'nilai' => config('jalisa.jam_operasional'), 'tipe' => 'jam', 'icon' => 'fa-regular fa-clock', 'urutan' => 5],
        ];
        foreach ($kontak as $item) {
            Kontak::create($item);
        }
    }
}
