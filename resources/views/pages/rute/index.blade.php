@extends('layouts.app')

@section('title', 'Rute Travel')
@section('meta_description', 'Daftar rute travel JALISA TRANS beserta jenis kendaraan dan estimasi perjalanan. Pesan langsung melalui WhatsApp.')
@section('og_image', asset('images/hero-van.jpg'))

@section('content')
    <x-page-hero
        title="Rute Travel"
        subtitle="Pilih rute perjalanan Anda dan hubungi kami melalui WhatsApp untuk informasi jadwal dan pemesanan."
        :crumbs="['Rute Travel' => null]" />

    <section class="section">
        <div class="container">
            <div class="section-head" data-reveal>
                <span class="eyebrow center">Daftar Rute</span>
                <h2 class="section-title">Rute yang Kami Layani</h2>
                <p class="section-desc">Semua rute di bawah ini merupakan data contoh dan dapat disesuaikan dengan rute yang anda inginkan.</p>
            </div>
            </div>

            <div class="route-grid">
                @forelse ($rute as $item)
                    <x-route-card :rute="$item" />
                @empty
                    <p class="text-center" style="grid-column:1/-1">Belum ada rute tersedia.</p>
                @endforelse
            </div>
        </div>
    </section>

    <x-cta-band />
@endsection
