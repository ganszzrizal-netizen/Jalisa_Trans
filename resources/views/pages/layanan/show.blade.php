@extends('layouts.app')

@section('title', $layanan->nama)
@section('meta_description', $layanan->deskripsi)
@section('og_image', asset($layanan->gambar ?: 'images/paket-liburan.jpg'))

@section('content')
    <x-page-hero
        :title="$layanan->nama"
        :subtitle="$layanan->deskripsi"
        :crumbs="['Layanan' => route('layanan.index'), $layanan->nama => null]" />

    <section class="section">
        <div class="container">
            <div class="about-grid" style="align-items:flex-start;">
                <div class="about-media" data-reveal>
                    <div class="about-img">
                        <img src="{{ asset($layanan->gambar ?: 'images/paket-liburan.jpg') }}" alt="Layanan {{ $layanan->nama }} Jalisa Trans" loading="eager">
                    </div>
                </div>

                <div class="about-body" data-reveal data-delay="2">
                    <span class="eyebrow"><i class="{{ $layanan->icon ?: 'fa-solid fa-circle' }}" style="margin-right:6px"></i> Layanan</span>
                    <h2 class="section-title">{{ $layanan->nama }}</h2>
                    <p class="about-lead">{{ $layanan->deskripsi }}</p>
                    <p>Untuk informasi lebih lanjut mengenai jadwal, harga, dan ketersediaan, silakan hubungi tim kami. Kami akan dengan senang hati membantu kebutuhan perjalanan Anda.</p>

                    <div class="hero-actions" style="margin-top:26px">
                        <a href="{{ \App\Support\Jalisa::waService($layanan->nama) }}" target="_blank" rel="noopener" class="btn btn--wa">
                            <i class="fa-brands fa-whatsapp"></i> Hubungi Kami
                        </a>
                        <a href="{{ route('rute.index') }}" class="btn btn--ghost">
                            <i class="fa-solid fa-route"></i> Lihat Rute
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($lainnya->isNotEmpty())
        <section class="section section--soft">
            <div class="container">
                <div class="section-head" data-reveal>
                    <span class="eyebrow center">Layanan Lainnya</span>
                    <h2 class="section-title">Mungkin Anda Butuhkan</h2>
                </div>
                <div class="svc-grid">
                    @foreach ($lainnya as $item)
                        <x-service-card :layanan="$item" :delay="$loop->iteration" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-cta-band />
@endsection
