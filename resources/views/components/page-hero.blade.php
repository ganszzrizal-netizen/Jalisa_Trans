@props(['title', 'subtitle' => null, 'crumbs' => []])

<section class="page-hero">
    <div class="container">
        <div class="page-hero-inner">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                @foreach ($crumbs as $label => $url)
                    <span class="sep"><i class="fa-solid fa-chevron-right" style="font-size:.6rem"></i></span>
                    @if ($url)
                        <a href="{{ $url }}">{{ $label }}</a>
                    @else
                        <span>{{ $label }}</span>
                    @endif
                @endforeach
            </nav>
            <h1>{{ $title }}</h1>
            @if ($subtitle)
                <p>{{ $subtitle }}</p>
            @endif
            {{ $slot ?? '' }}
        </div>
    </div>
</section>
