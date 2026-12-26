@props(['profil' => null])

@php
    $wa = \App\Support\Jalisa::waLink();
    $nama = $profil->nama ?? config('jalisa.nama');
@endphp

<header class="site-header">
    <div class="container header-inner">
        <a href="{{ route('home') }}" class="brand" aria-label="{{ $nama }} — Beranda">
<img
    src="{{ asset('images/logo-jalisa-trans.png') }}"
    alt="Jalisa Trans"
    style="width: 130px !important; height: 65px !important; object-fit: contain; display: block;"
>
        </a>

        <nav class="nav" id="primary-nav" aria-label="Navigasi utama">
            <ul class="nav-list">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('rute.*') ? 'is-active' : '' }}" href="{{ route('rute.index') }}">Rute Travel</a>
                </li>
                <li class="nav-item has-dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('rentcar-tour.*', 'armada.*') ? 'is-active' : '' }}" href="{{ route('rentcar-tour.index') }}">
                        Rentcar &amp; Tour <i class="fa-solid fa-chevron-down caret"></i>
                    </a>
                    <div class="dropdown">
                        <a href="{{ route('rentcar-tour.index') }}"><i class="fa-solid fa-map-location-dot"></i> Paket Wisata</a>
                        <a href="{{ route('armada.index') }}"><i class="fa-solid fa-car-side"></i> Sewa Armada</a>
                        <a href="{{ route('layanan.show', 'reguler-travel') }}"><i class="fa-solid fa-route"></i> Reguler Travel</a>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('tentang.*') ? 'is-active' : '' }}" href="{{ route('tentang.index') }}">Tentang Kami</a>
                </li>
                <li class="nav-item has-dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('layanan.*') ? 'is-active' : '' }}" href="{{ route('layanan.index') }}">
                        Layanan <i class="fa-solid fa-chevron-down caret"></i>
                    </a>
                    <div class="dropdown">
                        <a href="{{ route('layanan.index') }}"><i class="fa-solid fa-grip"></i> Semua Layanan</a>
                        @if (!empty($navLayanan))
                            @foreach ($navLayanan as $nav)
                                <a href="{{ route('layanan.show', $nav->slug) }}"><i class="{{ $nav->icon ?: 'fa-solid fa-circle' }}"></i> {{ $nav->nama }}</a>
                            @endforeach
                        @endif
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('artikel.*') ? 'is-active' : '' }}" href="{{ route('artikel.index') }}">Artikel</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('kontak.*') ? 'is-active' : '' }}" href="{{ route('kontak.index') }}">Kontak</a>
                </li>
            </ul>

            <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn btn--wa mobile-cta">
                <i class="fa-brands fa-whatsapp"></i> Contact Us
            </a>
        </nav>

        <div class="header-actions">
            <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn btn--wa">
                <i class="fa-brands fa-whatsapp"></i> Contact Us
            </a>
        </div>

        <button type="button" class="nav-toggle" aria-label="Buka menu" aria-controls="primary-nav" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>
