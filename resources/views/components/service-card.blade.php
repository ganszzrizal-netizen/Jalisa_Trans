@props(['layanan', 'delay' => null])

<article class="svc-card" data-reveal @if ($delay) data-delay="{{ $delay }}" @endif>
    <div class="svc-media">
        <img src="{{ asset($layanan->gambar) }}"
     alt="Layanan {{ $layanan->nama }} Jalisa Trans"
     loading="lazy">
        <span class="svc-icon"><i class="{{ $layanan->icon ?: 'fa-solid fa-circle' }}"></i></span>
    </div>
    <div class="svc-body">
        <h3 class="svc-title">{{ $layanan->nama }}</h3>
        <p class="svc-text">{{ $layanan->deskripsi }}</p>
        <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap;">
            <a class="svc-link" href="{{ route('layanan.show', $layanan->slug) }}">Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
            <a class="btn btn--wa btn--sm" href="{{ \App\Support\Jalisa::waService($layanan->nama) }}" target="_blank" rel="noopener">
                <i class="fa-brands fa-whatsapp"></i> Hubungi
            </a>
        </div>
    </div>
</article>
