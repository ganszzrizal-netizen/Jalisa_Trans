@extends('layouts.app')

@section('title', 'Rentcar & Tour')
@section('meta_description', 'Reguler travel, carter kendaraan, dan paket wisata JALISA TRANS. Pilih layanan dan paket wisata favorit Anda.')
@section('og_image', asset('images/svc-tour.jpg'))

@section('content')
    @php
        $wa = \App\Support\Jalisa::waLink();
    @endphp

    <x-page-hero
        title="Rentcar &amp; Tour"
        subtitle="reguler travel, carter mobil, dan nikmati paket wisata pilihan untuk perjalanan yang lebih menyenangkan."
        :crumbs="['Rentcar & Tour' => null]" />

    {{-- LAYANAN RENTCAR & TOUR --}}
    <section class="section">
        <div class="container">
            <div class="section-head" data-reveal>
                <span class="eyebrow center">Layanan</span>
                <h2 class="section-title">Reguler Travel, Carter &amp; Tour</h2>
                <p class="section-desc">Pilih layanan yang sesuai dengan kebutuhan perjalanan Anda.</p>
            </div>

            <div class="svc-grid">
                @foreach ($layanan as $item)
                    <x-service-card :layanan="$item" :delay="$loop->iteration" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- PAKET WISATA --}}
    <section class="section section--soft">
        <div class="container">
            <div class="section-head" data-reveal>
                <span class="eyebrow center">Paket Wisata</span>
                <h2 class="section-title">Destinasi Pilihan</h2>
                <p class="section-desc">Paket wisata merupakan data contoh Hubungi kami untuk informasi dan penawaran terbaru.</p>
            </div>

            <div class="article-grid">
                @forelse ($paketWisata as $paket)
                    <article class="article-card" data-reveal data-delay="{{ $loop->iteration }}">
                        <div class="article-media">
                            <img src="{{ asset($paket->gambar ?: 'images/svc-tour.jpg') }}" alt="{{ $paket->nama }}" loading="lazy">
                            <span class="article-date"><i class="fa-solid fa-hourglass-half"></i> {{ $paket->durasi }}</span>
                        </div>
                        <div class="article-body">
                            <h3 class="article-title">{{ $paket->nama }}</h3>
                            <p class="article-excerpt">{{ $paket->deskripsi }}</p>
                            <div style="display:flex;align-items:center;justify-content:flex-end;gap:12px;flex-wrap:wrap;">
                                <a href="{{ \App\Support\Jalisa::waService('Paket Wisata ' . $paket->nama) }}" target="_blank" rel="noopener" class="btn btn--wa btn--sm">
                                    <i class="fa-brands fa-whatsapp"></i> Pesan
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="text-center" style="grid-column:1/-1">Belum ada paket wisata.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ARMADA --}}
    <section class="section">
        <div class="container">
            <div class="section-head" data-reveal>
                <span class="eyebrow center">Pilihan Kendaraan</span>
                <h2 class="section-title">Armada Siap Jalan</h2>
                <p class="section-desc">Pilih kendaraan yang paling sesuai untuk kebutuhan perjalanan Anda.</p>
            </div>
            <div class="fleet-grid">
                @foreach ($armada as $item)
                    <x-armada-card :armada="$item" />
                @endforeach
            </div>
            <div class="text-center" style="margin-top:44px" data-reveal>
                <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn btn--gold"><i class="fa-brands fa-whatsapp"></i> Konsultasi Perjalanan</a>
            </div>
        </div>
    </section>

    <x-cta-band />
@endsection
