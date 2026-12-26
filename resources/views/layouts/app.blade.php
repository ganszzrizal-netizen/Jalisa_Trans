@php
    $siteName = config('jalisa.nama', 'JALISA TRANS');
    $profil = $profil ?? $siteProfil ?? null;
    $ogImage = trim($__env->yieldContent('og_image')) ?: asset('images/latar.jpg');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#071225">

    <title>@hasSection('title')@yield('title') &mdash; @endif{{ $siteName }}</title>
    <meta name="description" content="@yield('meta_description', config('jalisa.deskripsi'))">
    <meta name="keywords" content="@yield('meta_keywords', 'travel, reguler travel, antar jemput bandara, paket wisata, carter mobil, pengiriman paket, ' . strtolower($siteName))">
    <meta name="author" content="{{ $siteName }}">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="@hasSection('title')@yield('title') &mdash; @endif{{ $siteName }}">
    <meta property="og:description" content="@yield('meta_description', config('jalisa.deskripsi'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:locale" content="id_ID">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@hasSection('title')@yield('title') &mdash; @endif{{ $siteName }}">
    <meta name="twitter:description" content="@yield('meta_description', config('jalisa.deskripsi'))">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" referrerpolicy="no-referrer">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "TravelAgency",
        "name": "{{ $siteName }}",
        "description": "{{ config('jalisa.deskripsi') }}",
        "url": "{{ url('/') }}",
        "telephone": "{{ config('jalisa.telepon_display') }}",
        "email": "{{ config('jalisa.email') }}",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "{{ config('jalisa.alamat') }}"
        },
        "openingHours": "{{ config('jalisa.jam_operasional') }}"
    }
    </script>
</head>
<body>
    <a href="#main" class="skip-link">Lewati ke konten utama</a>

    @include('components.navbar', ['profil' => $profil])

    <main id="main">
        @yield('content')
    </main>

    @include('components.footer', ['profil' => $profil])

    @include('components.whatsapp-float')

    @stack('scripts')
</body>
</html>
