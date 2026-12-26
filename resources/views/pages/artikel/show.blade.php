@extends('layouts.app')

@section('title', $artikel->judul)
@section('meta_description', $artikel->ringkasan)
@section('og_image', asset($artikel->gambar ?: 'images/art-1.jpg'))

@section('content')
    <x-page-hero
        :title="$artikel->judul"
        :crumbs="['Artikel' => route('artikel.index'), \Illuminate\Support\Str::limit($artikel->judul, 40) => null]" />

    <section class="section">
        <div class="container">
            <article style="max-width:860px;margin:0 auto;">
                <div class="article-media" style="height:auto;border-radius:var(--radius);overflow:hidden;box-shadow:var(--shadow)" data-reveal>
                    <img src="{{ asset($artikel->gambar ?: 'images/art-1.jpg') }}" alt="{{ $artikel->judul }}" style="width:100%;height:auto;object-fit:cover;" loading="eager">
                </div>

                <div style="display:flex;flex-wrap:wrap;gap:20px;margin:26px 0;padding-bottom:20px;border-bottom:1px solid var(--line);font-size:.88rem;color:var(--muted)" data-reveal>
                    <span><i class="fa-regular fa-calendar" style="color:var(--teal)"></i> {{ optional($artikel->published_at)->translatedFormat('d F Y') }}</span>
                    @if ($artikel->penulis)
                        <span><i class="fa-regular fa-user" style="color:var(--teal)"></i> {{ $artikel->penulis }}</span>
                    @endif
                    <span><i class="fa-solid fa-tag" style="color:var(--teal)"></i> Artikel</span>
                </div>

                <div class="prose" data-reveal>
                    {!! $artikel->konten !!}
                </div>

                <div style="margin-top:36px;padding-top:24px;border-top:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;">
                    <a href="{{ route('artikel.index') }}" class="btn btn--ghost btn--sm"><i class="fa-solid fa-arrow-left"></i> Semua Artikel</a>
                    <a href="{{ \App\Support\Jalisa::waLink('Halo Jalisa Trans, saya membaca artikel "' . $artikel->judul . '". Saya ingin bertanya lebih lanjut.') }}" target="_blank" rel="noopener" class="btn btn--wa btn--sm">
                        <i class="fa-brands fa-whatsapp"></i> Tanya via WhatsApp
                    </a>
                </div>
            </article>
        </div>
    </section>

    @if ($lainnya->isNotEmpty())
        <section class="section section--soft">
            <div class="container">
                <div class="section-head" data-reveal>
                    <span class="eyebrow center">Artikel Lainnya</span>
                    <h2 class="section-title">Baca Juga</h2>
                </div>
                <div class="article-grid">
                    @foreach ($lainnya as $item)
                        <x-article-card :artikel="$item" :delay="$loop->iteration" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-cta-band />
@endsection
