@extends('layouts.app')

@section('title', 'Armada')
@section('meta_description', 'Galeri armada JALISA TRANS: Toyota Hiace, Toyota Innova, Toyota Avanza, Toyota Rush, dan kendaraan lainnya.')
@section('og_image', asset('images/hiace.jpg'))

@section('content')
    <x-page-hero
        title="Armada Kami"
        subtitle="Pilihan kendaraan terawat untuk kenyamanan perjalanan Anda. Kapasitas dan deskripsi armada merupakan data contoh (DEMO)."
        :crumbs="['Armada' => null]" />

    <section class="section">
        <div class="container">
            <div class="section-head" data-reveal>
                <span class="eyebrow center">Galeri Armada</span>
                <h2 class="section-title">Kendaraan Nyaman &amp; Terawat</h2>
                <p class="section-desc">Setiap armada dirawat secara berkala agar perjalanan Anda tetap aman dan nyaman.</p>
            </div>

            <div class="fleet-grid">
                @foreach ($armada as $item)
                    <x-armada-card :armada="$item" />
                @endforeach
            </div>
        </div>
    </section>

    <x-cta-band />
@endsection
