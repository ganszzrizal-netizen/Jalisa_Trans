@props(['artikel', 'delay' => null])

<article class="article-card" data-reveal @if ($delay) data-delay="{{ $delay }}" @endif>
    <a href="{{ route('artikel.show', $artikel) }}" class="article-media" aria-label="Baca {{ $artikel->judul }}">
        <img src="{{ asset($artikel->gambar ?: 'images/art-1.jpg') }}" alt="{{ $artikel->judul }}" loading="lazy">
        <span class="article-date"><i class="fa-regular fa-calendar"></i> {{ optional($artikel->published_at)->translatedFormat('d M Y') }}</span>
    </a>
    <div class="article-body">
        <h3 class="article-title"><a href="{{ route('artikel.show', $artikel) }}">{{ $artikel->judul }}</a></h3>
        <p class="article-excerpt">{{ \Illuminate\Support\Str::limit($artikel->ringkasan, 110) }}</p>
        <a class="article-link" href="{{ route('artikel.show', $artikel) }}">Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
    </div>
</article>
