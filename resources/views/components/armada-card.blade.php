@props(['armada'])

<article class="fleet-card" data-reveal>
    <div class="fleet-media">
        <img src="{{ asset($armada->gambar ?: 'images/hiacee.jpg') }}" alt="{{ $armada->nama }} Jalisa Trans" loading="lazy">
        <span class="fleet-badge"><i class="fa-solid fa-user-group"></i> {{ $armada->kapasitas }}</span>
    </div>
    <div class="fleet-body">
        <h3 class="fleet-name">{{ $armada->nama }}</h3>
        <p class="fleet-desc">{{ $armada->deskripsi }}</p>
        <a class="btn btn--ghost btn--sm btn--block" href="{{ \App\Support\Jalisa::waFleet($armada->nama) }}" target="_blank" rel="noopener">
            <i class="fa-brands fa-whatsapp"></i> Pesan Armada
        </a>
    </div>
</article>
