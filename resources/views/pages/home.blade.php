@extends('layouts.app')

@section('title', 'Travel Aman, Nyaman, dan Terpercaya')
@section('meta_description', 'JALISA TRANS melayani travel antar kota, reguler travel, antar jemput bandara, paket wisata, carter mobil, dan pengiriman paket dengan armada terawat dan driver profesional.')
@section('og_image', asset('images/regulerr.jpg'))

@section('content')
    @php
        $wa = \App\Support\Jalisa::waLink();
    @endphp

    {{-- HERO --}}
    <section class="hero">
        <div class="container">
            <div class="hero-inner">
                <div class="hero-content" data-reveal>
                    <span class="hero-badge">
                        <span class="dot"><i class="fa-solid fa-door-open"></i></span>
                        Door to Door Service
                    </span>
                    <p class="hero-kicker">Professional Travel &amp; Transport</p>
                    <h1 class="hero-title">JALISA<span>TRANS</span></h1>
                    <p class="hero-subtitle">{{ config('jalisa.tagline') }}</p>
                    <p class="hero-desc">{{ config('jalisa.deskripsi') }}</p>

                    <div class="hero-actions">
                        <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn btn--gold">
                            <i class="fa-brands fa-whatsapp"></i> PESAN SEKARANG
                        </a>
                        <a href="{{ route('layanan.index') }}" class="btn btn--light">
                            <i class="fa-solid fa-layer-group"></i> LIHAT LAYANAN
                        </a>
                    </div>

                    <div class="hero-socials">
                        <span class="label">Ikuti Kami</span>
                        @foreach (config('jalisa.socials', []) as $social)
                            @if (!empty($social['url']))
                                <a href="{{ $social['url'] }}" target="_blank" rel="noopener" class="social-btn" aria-label="{{ $social['label'] }}">
                                    <i class="{{ $social['icon'] }}"></i>
                                </a>
                            @endif
                        @endforeach
                    </div>

                    <div class="hero-stats">
                        <div class="hero-stat"><b>Aman</b><span>Perjalanan terjamin</span></div>
                        <div class="hero-stat"><b>Nyaman</b><span>Armada terawat</span></div>
                        <div class="hero-stat"><b>Tepat</b><span>Waktu terjaga</span></div>
                    </div>
                </div>

                <div class="hero-media" data-reveal data-delay="2">
                    <div class="hero-glow"></div>

                    <div class="hero-dest">
                        <span class="hero-dest-item"><img src="{{ asset('images/pangandaran.jpg') }}" alt="Destinasi pantai" loading="lazy"></span>
                        <span class="hero-dest-item"><img src="{{ asset('images/borobudur.jpg') }}" alt="Destinasi pegunungan" loading="lazy"></span>
                    </div>

                    <div class="hero-float">
                        <i class="fa-solid fa-shield-halved"></i>
                        <div>
                            <strong>Door to Door</strong>
                            <small>Antar sampai tujuan</small>
                        </div>
                    </div>

                    <div class="hero-img-main">
                        <img src="{{ asset('images/regulerr.jpg') }}" alt="Toyota Hiace armada travel Jalisa Trans" loading="eager">
                    </div>
                    <div class="hero-img-secondary">
                        <img src="{{ asset('images/vanzaa.jpg') }}" alt="Mobil MPV armada tambahan Jalisa Trans" loading="lazy">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- KEUNGGULAN --}}
    <section class="section section--navy" id="keunggulan">
        <div class="container">
            <div class="section-head" data-reveal>
                <span class="eyebrow center">Keunggulan</span>
                <h2 class="section-title">Mengapa Memilih Jalisa Trans?</h2>
                <p class="section-desc">Kami menghadirkan pengalaman perjalanan yang aman, nyaman, dan terpercaya dengan pelayanan yang tulus di setiap perjalanan Anda.</p>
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

    {{-- LAYANAN --}}
    <section class="section section--soft" id="layanan">
        <div class="container">
            <div class="section-head" data-reveal>
                <span class="eyebrow center">Layanan</span>
                <h2 class="section-title">Layanan Perjalanan Lengkap</h2>
                <p class="section-desc">Dari travel antar kota hingga pengiriman paket, kami siap memenuhi kebutuhan perjalanan dan transportasi Anda.</p>
            </div>

            <div class="svc-grid">
                @foreach ($layanan as $item)
                    <x-service-card :layanan="$item" :delay="$loop->iteration" />
                @endforeach
            </div>

            <div class="text-center" style="margin-top:44px" data-reveal>
                <a href="{{ route('layanan.index') }}" class="btn btn--ghost">Lihat Semua Layanan <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    {{-- RUTE TRAVEL --}}
    <section class="section" id="rute">
        <div class="container">
            <div class="section-head" data-reveal>
                <span class="eyebrow center">Rute Travel</span>
                <h2 class="section-title">Rute Perjalanan Populer</h2>
                <p class="section-desc">Pilih rute favorit Anda dan pesan langsung melalui WhatsApp untuk informasi jadwal dan ketersediaan.</p>
            </div>

            <div class="route-grid">
                @forelse ($rute as $item)
                    <x-route-card :rute="$item" />
                @empty
                    <p class="text-center" style="grid-column:1/-1">Belum ada rute tersedia.</p>
                @endforelse
            </div>

            <div class="text-center" style="margin-top:44px" data-reveal>
                <a href="{{ route('rute.index') }}" class="btn btn--primary">Lihat Semua Rute <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    {{-- ARMADA --}}
    <section class="section section--soft" id="armada">
        <div class="container">
            <div class="section-head" data-reveal>
                <span class="eyebrow center">Armada</span>
                <h2 class="section-title">Armada Nyaman &amp; Terawat</h2>
                <p class="section-desc">Pilihan kendaraan terawat untuk perjalanan keluarga, rombongan, maupun keperluan bisnis Anda.</p>
            </div>

            <div class="fleet-grid">
                @foreach ($armada as $item)
                    <x-armada-card :armada="$item" />
                @endforeach
            </div>

            <div class="text-center" style="margin-top:44px" data-reveal>
                <a href="{{ route('armada.index') }}" class="btn btn--ghost">Lihat Semua Armada <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    {{-- TENTANG KAMI --}}
    <section class="section" id="tentang">
        <div class="container">
            <div class="about-grid">
                <div class="about-media" data-reveal>
                    <div class="about-img">
                        <img src="{{ asset('images/about.jpg') }}" alt="Perjalanan bersama Jalisa Trans" loading="lazy">
                    </div>
                    <div class="about-badge">
                        <b>100%</b>
                        <span>Door to Door</span>
                    </div>
                </div>

                <div class="about-body" data-reveal data-delay="2">
                    <span class="eyebrow">Tentang Kami</span>
                    <h2 class="section-title">Mitra Perjalanan yang Anda Percaya</h2>
                    <p class="about-lead">{{ $profil->tagline ?? config('jalisa.tagline') }}. Kami hadir untuk memberikan pengalaman perjalanan terbaik dengan pelayanan yang tulus dan profesional.</p>
                    <p>Dengan armada terawat dan driver berpengalaman, JALISA TRANS siap mengantar Anda ke berbagai tujuan dengan aman, nyaman, dan tepat waktu.</p>

                    <ul class="about-list">
                        <li>
                            <span class="check"><i class="fa-solid fa-check"></i></span>
                            <div><b>Pelayanan Door to Door</b><span>Antar jemput langsung sampai tujuan.</span></div>
                        </li>
                        <li>
                            <span class="check"><i class="fa-solid fa-check"></i></span>
                            <div><b>Driver Profesional</b><span>Ramah, berpengalaman, dan mengutamakan keselamatan.</span></div>
                        </li>
                        <li>
                            <span class="check"><i class="fa-solid fa-check"></i></span>
                            <div><b>Harga Transparan</b><span>Jujur dan tanpa biaya tersembunyi.</span></div>
                        </li>
                    </ul>

                    <div class="hero-actions">
                        <a href="{{ route('tentang.index') }}" class="btn btn--primary">Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
                        <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn btn--ghost"><i class="fa-brands fa-whatsapp"></i> Hubungi Kami</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- PAKET WISATA --}}
    @if ($paketWisata->isNotEmpty())
        <section class="section section--soft" id="paket-wisata">
            <div class="container">
                <div class="section-head" data-reveal>
                    <span class="eyebrow center">Rentcar &amp; Tour</span>
                    <h2 class="section-title">Paket Wisata Pilihan</h2>
                    <p class="section-desc">Jelajahi destinasi favorit bersama keluarga dan rekan terdekat dengan paket wisata kami. Data paket adalah contoh (DEMO) dan dapat diganti.</p>
                </div>

                <div class="article-grid">
                    @foreach ($paketWisata as $paket)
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
                    @endforeach
                </div>

                <div class="text-center" style="margin-top:44px" data-reveal>
                    <a href="{{ route('rentcar-tour.index') }}" class="btn btn--ghost">Lihat Semua Paket <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </section>
    @endif

    {{-- TESTIMONI --}}
    <section class="section" id="testimoni">
        <div class="container">
            <div class="section-head" data-reveal>
                <span class="eyebrow center">Testimoni</span>
                <h2 class="section-title">Apa Kata Pelanggan Kami</h2>
                <p class="section-desc">Kepercayaan pelanggan adalah prioritas kami. Berikut ulasan mereka. Testimoni bertanda DEMO adalah contoh dan dapat diganti.</p>
            </div>

            <div class="testi-grid">
                @foreach ($testimoni as $item)
                    <article class="testi-card" data-reveal data-delay="{{ $loop->iteration }}">
                        @if ($item->is_demo)
                            <span class="demo-tag">Demo</span>
                        @endif
                        <div class="testi-stars">
                            @for ($i = 0; $i < $item->rating; $i++)
                                <i class="fa-solid fa-star"></i>
                            @endfor
                        </div>
                        <p class="testi-text">{{ $item->isi }}</p>
                        <div class="testi-user">
                            <img src="{{ asset($item->foto ?: 'images/avatar-1.jpg') }}" alt="{{ $item->nama }}" loading="lazy">
                            <div>
                                <b>{{ $item->nama }}</b>
                                <span>{{ $item->asal }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="review-wrap" data-reveal>
                <div class="review-card">
                    <div class="review-card-head">
                        <span class="eyebrow">Tulis Ulasan</span>
                        <h3 class="review-title">Bagikan Pengalaman Anda</h3>
                        <p class="review-desc">Berikan komentar dan nilai bintang untuk layanan kami.</p>
                    </div>

                    @if (session('success_testimoni'))
                        <div class="alert-success">{{ session('success_testimoni') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="alert-error">Mohon periksa kembali isian Anda.</div>
                    @endif

                    <form action="{{ route('testimoni.store') }}" method="POST" class="review-form">
                        @csrf
                        <div class="form-row">
                            <div class="form-group">
                                <label for="nama">Nama <span class="req">*</span></label>
                                <input type="text" id="nama" name="nama" class="form-input" value="{{ old('nama') }}" placeholder="Nama Anda" required maxlength="80">
                                @error('nama') <small class="form-error">{{ $message }}</small> @enderror
                            </div>
                            <div class="form-group">
                                <label for="asal">Kota Asal</label>
                                <input type="text" id="asal" name="asal" class="form-input" value="{{ old('asal') }}" placeholder="Contoh: Banjar" maxlength="80">
                                @error('asal') <small class="form-error">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Nilai Bintang <span class="req">*</span></label>
                            <div class="star-rating">
                                @for ($s = 5; $s >= 1; $s--)
                                    <input type="radio" id="star{{ $s }}" name="rating" value="{{ $s }}" {{ (string) old('rating', '5') === (string) $s ? 'checked' : '' }} required>
                                    <label for="star{{ $s }}" title="{{ $s }} bintang"><i class="fa-solid fa-star"></i></label>
                                @endfor
                            </div>
                            @error('rating') <small class="form-error">{{ $message }}</small> @enderror
                        </div>

                        <div class="form-group">
                            <label for="isi">Komentar <span class="req">*</span></label>
                            <textarea id="isi" name="isi" class="form-input" rows="4" placeholder="Ceritakan pengalaman perjalanan Anda..." required maxlength="1000">{{ old('isi') }}</textarea>
                            @error('isi') <small class="form-error">{{ $message }}</small> @enderror
                        </div>

                        <button type="submit" class="btn btn--primary"><i class="fa-solid fa-paper-plane"></i> Kirim Ulasan</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    {{-- ARTIKEL --}}
    <section class="section section--soft" id="artikel">
        <div class="container">
            <div class="section-head" data-reveal>
                <span class="eyebrow center">Artikel</span>
                <h2 class="section-title">Informasi &amp; Tips Perjalanan</h2>
                <p class="section-desc">Baca artikel dan tips seputar perjalanan, destinasi wisata, serta informasi layanan terbaru dari kami.</p>
            </div>

            <div class="article-grid">
                @foreach ($artikel as $item)
                    <x-article-card :artikel="$item" :delay="$loop->iteration" />
                @endforeach
            </div>

            <div class="text-center" style="margin-top:44px" data-reveal>
                <a href="{{ route('artikel.index') }}" class="btn btn--ghost">Lihat Semua Artikel <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    {{-- KONTAK --}}
    <section class="section" id="kontak">
        <div class="container">
            <div class="section-head" data-reveal>
                <span class="eyebrow center">Kontak</span>
                <h2 class="section-title">Hubungi Kami</h2>
                <p class="section-desc">Punya pertanyaan atau ingin memesan? Hubungi kami melalui WhatsApp, telepon, atau kunjungi lokasi kami.</p>
            </div>

            <div class="contact-grid">
                <div class="contact-list" data-reveal>
                    @foreach ($kontak as $item)
                        <div class="contact-item">
                            <span class="contact-icon"><i class="{{ $item->icon ?: 'fa-solid fa-circle-info' }}"></i></span>
                            <div>
                                <div class="label">{{ $item->label }}</div>
                                <div class="value">
                                    @if ($item->tipe === 'email')
                                        <a href="mailto:{{ $item->nilai }}">{{ $item->nilai }}</a>
                                    @elseif ($item->tipe === 'whatsapp')
                                        <a href="{{ $wa }}" target="_blank" rel="noopener">{{ $item->nilai }}</a>
                                    @elseif ($item->tipe === 'telepon')
                                        <a href="tel:{{ preg_replace('/\s+/', '', $item->nilai) }}">{{ $item->nilai }}</a>
                                    @else
                                        {{ $item->nilai }}
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="map-wrap" data-reveal data-delay="2">
                    <iframe src="{{ config('jalisa.maps_embed') }}" title="Lokasi Jalisa Trans" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </section>

    <x-cta-band />
@endsection
