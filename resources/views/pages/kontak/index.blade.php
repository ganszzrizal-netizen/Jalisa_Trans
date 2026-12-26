@extends('layouts.app')

@section('title', 'Kontak')
@section('meta_description', 'Hubungi JALISA TRANS melalui WhatsApp, telepon, email, atau kunjungi lokasi kami. Kami siap membantu perjalanan Anda.')
@section('og_image', asset('images/about.jpg'))

@section('content')
    @php
        $wa = \App\Support\Jalisa::waLink();
    @endphp

    <x-page-hero
        title="Hubungi Kami"
        subtitle="Ada pertanyaan atau ingin memesan perjalanan? Tim kami siap membantu Anda."
        :crumbs="['Kontak' => null]" />

    <section class="section">
        <div class="container">
            <div class="contact-grid">
                <div data-reveal>
                    <span class="eyebrow">Informasi Kontak</span>
                    <h2 class="section-title" style="font-size:1.8rem">Kami Siap Membantu</h2>
                    <p style="margin-bottom:26px">Silakan hubungi kami melalui salah satu kanal di bawah ini. Untuk respon tercepat, gunakan WhatsApp.</p>

                    <div class="contact-list">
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
                                        @elseif ($item->tipe === 'alamat')
                                            <a href="{{ config('jalisa.maps_link') }}" target="_blank" rel="noopener">{{ $item->nilai }}</a>
                                        @else
                                            {{ $item->nilai }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="socials" style="margin-top:24px">
                        @foreach (config('jalisa.socials', []) as $social)
                            @if (!empty($social['url']))
                                <a href="{{ $social['url'] }}" target="_blank" rel="noopener" class="social-btn" style="background:var(--soft);color:var(--teal);border-color:var(--line)" aria-label="{{ $social['label'] }}">
                                    <i class="{{ $social['icon'] }}"></i>
                                </a>
                            @endif
                        @endforeach
                    </div>

                    <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn btn--wa" style="margin-top:26px">
                        <i class="fa-brands fa-whatsapp"></i> Chat via WhatsApp
                    </a>
                </div>

                <div class="map-wrap" data-reveal data-delay="2">
                    <iframe src="{{ config('jalisa.maps_embed') }}" title="Lokasi Jalisa Trans" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </section>

    <x-cta-band />
@endsection
