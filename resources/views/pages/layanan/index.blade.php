@extends('layouts.app')

@section('title', 'Layanan')
@section('meta_description', 'Layanan JALISA TRANS: travel antar kota, rental mobil, antar jemput bandara, paket wisata, carter mobil, dan pengiriman paket.')
@section('og_image', asset('images/paket-liburan.jpg'))

@section('content')
    <x-page-hero
        title="Layanan Kami"
        subtitle="Berbagai layanan transportasi dan travel untuk memenuhi kebutuhan perjalanan Anda dengan aman, nyaman, dan terpercaya."
        :crumbs="['Layanan' => null]" />

    <section class="section">
        <div class="container">
            <div class="section-head" data-reveal>
                <span class="eyebrow center">Layanan</span>
                <h2 class="section-title">Solusi Perjalanan Lengkap</h2>
                <p class="section-desc">Pilih layanan yang Anda butuhkan, lalu hubungi kami melalui WhatsApp untuk informasi dan pemesanan.</p>
            </div>

            <div class="svc-grid">
                @foreach ($layanan as $item)
                    <x-service-card :layanan="$item" :delay="$loop->iteration" />
                @endforeach
            </div>
        </div>
    </section>

    <x-cta-band />
@endsection
