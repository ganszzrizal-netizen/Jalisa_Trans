@props(['profil' => null])

@php
    $wa = \App\Support\Jalisa::waLink();
    $nama = $profil->nama ?? config('jalisa.nama');
    $alamat = $profil->alamat ?? config('jalisa.alamat');
    $telepon = $profil->telepon ?? config('jalisa.telepon_display');
    $email = $profil->email ?? config('jalisa.email');
@endphp

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="{{ route('home') }}" class="brand" aria-label="{{ $nama }}">
                    <img src="{{ asset('images/logo-jalisa-trans.png') }}" alt="Logo Jalisa Trans" class="brand-logo">
                    <span class="brand-text">
                        <span class="brand-name">{{ $nama }}</span>
                        <span class="brand-sub">Travel &amp; Transport</span>
                    </span>
                </a>
                <p class="footer-about">{{ config('jalisa.tagline') }}. Melayani travel antar kota, antar jemput bandara, paket wisata, carter mobil, dan pengiriman paket.</p>
                <div class="socials">
                    @foreach (config('jalisa.socials', []) as $social)
                        @if (!empty($social['url']))
                            <a href="{{ $social['url'] }}" target="_blank" rel="noopener" class="social-btn" aria-label="{{ $social['label'] }}">
                                <i class="{{ $social['icon'] }}"></i>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>

            <div class="footer-col">
                <h4>Menu Cepat</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}"><i class="fa-solid fa-chevron-right"></i> Home</a></li>
                    <li><a href="{{ route('rute.index') }}"><i class="fa-solid fa-chevron-right"></i> Rute Travel</a></li>
                    <li><a href="{{ route('rentcar-tour.index') }}"><i class="fa-solid fa-chevron-right"></i> Rentcar &amp; Tour</a></li>
                    <li><a href="{{ route('tentang.index') }}"><i class="fa-solid fa-chevron-right"></i> Tentang Kami</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Layanan</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('layanan.index') }}"><i class="fa-solid fa-chevron-right"></i> Travel Antar Kota</a></li>
                    <li><a href="{{ route('layanan.show', 'reguler-travel') }}"><i class="fa-solid fa-chevron-right"></i> Reguler Travel</a></li>
                    <li><a href="{{ route('layanan.index') }}"><i class="fa-solid fa-chevron-right"></i> Antar Jemput Bandara</a></li>
                    <li><a href="{{ route('artikel.index') }}"><i class="fa-solid fa-chevron-right"></i> Artikel &amp; Info</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Hubungi Kami</h4>
                <ul class="footer-contact">
                    <li><i class="fa-solid fa-location-dot"></i><span>{{ $alamat }}</span></li>
                    <li><i class="fa-brands fa-whatsapp"></i><a href="{{ $wa }}" target="_blank" rel="noopener">{{ $telepon }}</a></li>
                    <li><i class="fa-solid fa-envelope"></i><a href="mailto:{{ $email }}">{{ $email }}</a></li>
                    <li><i class="fa-regular fa-clock"></i><span>{{ config('jalisa.jam_operasional') }}</span></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} {{ $nama }}. Seluruh hak cipta dilindungi.</span>
            <span>Dibuat dengan <i class="fa-solid fa-heart" style="color: var(--gold)"></i> untuk perjalanan Anda. <a href="{{ route('kontak.index') }}">Kontak</a> &middot; <a href="{{ route('sitemap') }}">Sitemap</a></span>
        </div>
    </div>
</footer>
