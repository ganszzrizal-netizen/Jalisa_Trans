@props(['rute'])

<article class="route-card" data-reveal>
    <div class="route-top">
        <div class="route-city">
            <small>Dari</small>
            <b>{{ $rute->kota_asal }}</b>
        </div>
        <span class="route-arrow"><i class="fa-solid fa-arrow-right-arrow-left"></i></span>
        <div class="route-city" style="text-align:right;">
            <small>Tujuan</small>
            <b>{{ $rute->kota_tujuan }}</b>
        </div>
    </div>

    <div class="route-meta">
        @if ($rute->jenis_kendaraan)
            <span class="route-chip"><i class="fa-solid fa-van-shuttle"></i> {{ $rute->jenis_kendaraan }}</span>
        @endif
        @if ($rute->estimasi)
            <span class="route-chip"><i class="fa-regular fa-clock"></i> {{ $rute->estimasi }}</span>
        @endif
    </div>

    <div class="route-foot">
        <span style="font-size:.82rem;color:var(--muted);font-weight:600;">Info jadwal &amp; pemesanan</span>
        <a class="btn btn--wa btn--sm" href="{{ \App\Support\Jalisa::waRoute($rute->kota_asal, $rute->kota_tujuan) }}" target="_blank" rel="noopener">
            <i class="fa-brands fa-whatsapp"></i> Pesan
        </a>
    </div>
</article>
