@php
    $wa = \App\Support\Jalisa::waLink();
@endphp

<section class="section section--tight">
    <div class="container">
        <div class="cta-inner" data-reveal>
            <div class="cta-text">
                <span class="eyebrow">Siap Berangkat?</span>
                <h2 class="cta-title">Pesan Perjalanan Anda Sekarang</h2>
                <p class="cta-desc">Tim kami siap membantu merencanakan perjalanan Anda. Hubungi kami melalui WhatsApp untuk informasi rute, harga, dan ketersediaan armada.</p>
            </div>
            <div class="cta-actions">
                <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn btn--wa">
                    <i class="fa-brands fa-whatsapp"></i> Pesan Sekarang
                </a>
                <a href="{{ route('rute.index') }}" class="btn btn--light">
                    <i class="fa-solid fa-route"></i> Lihat Rute
                </a>
            </div>
        </div>
    </div>
</section>
