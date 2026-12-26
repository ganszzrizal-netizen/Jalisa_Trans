@extends('layouts.app')

@section('title', 'Artikel & Info Perjalanan')
@section('meta_description', 'Artikel, tips, dan informasi seputar perjalanan, destinasi wisata, serta layanan JALISA TRANS.')
@section('og_image', asset('images/art-1.jpg'))

@section('content')
    <x-page-hero
        title="Artikel &amp; Info"
        subtitle="Tips perjalanan, rekomendasi destinasi, dan informasi terbaru seputar layanan JALISA TRANS."
        :crumbs="['Artikel' => null]" />

    <section class="section">
        <div class="container">
            <div class="article-grid">
                @forelse ($artikel as $item)
                    <x-article-card :artikel="$item" :delay="$loop->iteration" />
                @empty
                    <p class="text-center" style="grid-column:1/-1">Belum ada artikel yang dipublikasikan.</p>
                @endforelse
            </div>

            {{ $artikel->links('components.pagination') }}
        </div>
    </section>

    <x-cta-band />
@endsection
