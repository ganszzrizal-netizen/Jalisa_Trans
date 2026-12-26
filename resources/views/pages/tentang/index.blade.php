@extends('layouts.app')

@section('title', 'Tentang Kami')
@section('meta_description', 'Kenali JALISA TRANS: sejarah, profil perusahaan, visi dan misi, serta komitmen pelayanan kami untuk perjalanan yang aman dan nyaman.')
@section('og_image', asset('images/about.jpg'))

@section('content')
    @php
        $wa = \App\Support\Jalisa::waLink();
    @endphp

    <x-page-hero
        title="Tentang Jalisa Trans"
        subtitle="Mitra perjalanan yang Anda percaya. Kenali lebih dekat profil, visi, misi, dan komitmen pelayanan kami."
        :crumbs="['Tentang Kami' => null]" />

    {{-- SEJARAH / PROFIL --}}
    <section class="section">
        <div class="container">
            <div class="about-grid">
                <div class="about-media" data-reveal>
                    <div class="about-img">
                        <img src="{{ asset('images/about.jpg') }}" alt="Perjalanan bersama Jalisa Trans" loading="eager">
                    </div>
                    <div class="about-badge">
                        <b>JT</b>
                        <span>Sejak Awal</span>
                    </div>
                </div>

                <div class="about-body" data-reveal data-delay="2">
                    <span class="eyebrow">Profil Perusahaan</span>
                    <h2 class="section-title">{{ $profil->nama ?? 'JALISA TRANS' }}</h2>
                    <p class="about-lead">{{ $profil->tagline ?? config('jalisa.tagline') }}</p>
                    <div class="prose">
                        {!! nl2br(e($profil->sejarah ?? $profil->deskripsi ?? config('jalisa.deskripsi'))) !!}
                    </div>
                    <div class="hero-actions" style="margin-top:20px">
                        <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn btn--wa"><i class="fa-brands fa-whatsapp"></i> Hubungi Kami</a>
                        <a href="{{ route('layanan.index') }}" class="btn btn--ghost">Lihat Layanan <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- VISI & MISI --}}
    <section class="section section--soft">
        <div class="container">
            <div class="section-head" data-reveal>
                <span class="eyebrow center">Visi &amp; Misi</span>
                <h2 class="section-title">Arah dan Komitmen Kami</h2>
            </div>

            <div class="about-grid" style="align-items:stretch;">
                <div class="svc-card" style="padding:38px" data-reveal>
                    <span class="adv-icon" style="color:var(--teal);background:rgba(13,135,144,.1);border-color:rgba(13,135,144,.25)"><i class="fa-solid fa-eye"></i></span>
                    <h3 class="section-title" style="font-size:1.5rem">Visi</h3>
                    <p>{{ $profil->visi ?? 'Menjadi mitra transportasi dan travel pilihan utama masyarakat.' }}</p>
                </div>

                <div class="svc-card" style="padding:38px" data-reveal data-delay="2">
                    <span class="adv-icon" style="color:var(--teal);background:rgba(13,135,144,.1);border-color:rgba(13,135,144,.25)"><i class="fa-solid fa-list-check"></i></span>
                    <h3 class="section-title" style="font-size:1.5rem">Misi</h3>
                    <div class="misi-list">
                        @foreach (($profil->misi ?? []) as $misi)
                            <div class="misi-item">
                                <span class="num">{{ $loop->iteration }}</span>
                                <p>{{ $misi }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- KEYAKINAN / KEUNGGULAN --}}
    <section class="section section--navy">
        <div class="container">
            <div class="section-head" data-reveal>
                <span class="eyebrow center">Komitmen Pelayanan</span>
                <h2 class="section-title">Yang Kami Utamakan</h2>
                <p class="section-desc">Setiap perjalanan adalah kepercayaan. Kami menjaganya dengan pelayanan yang tulus dan profesional.</p>
            </div>
            <div class="adv-grid">
                @foreach ($keunggulan as $item)
                    <article class="adv-card" data-reveal data-delay="{{ $loop->iteration }}">
                        <span class="adv-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="adv-icon"><i class="{{ $item->icon ?: 'fa-solid fa-star' }}"></i></span>
                        <h3 class="adv-title">{{ $item->judul }}</h3>
                        <p class="adv-text">{{ $item->deskripsi }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <x-cta-band />
@endsection
