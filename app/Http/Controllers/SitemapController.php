<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Layanan;

class SitemapController extends Controller
{
    public function __invoke()
    {
        $urls = collect([
            ['loc' => url('/'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => route('rute.index'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('rentcar-tour.index'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('tentang.index'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('layanan.index'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('armada.index'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('artikel.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('kontak.index'), 'priority' => '0.7', 'changefreq' => 'monthly'],
        ]);

        foreach (Layanan::active()->get() as $layanan) {
            $urls->push([
                'loc' => route('layanan.show', $layanan),
                'priority' => '0.6',
                'changefreq' => 'monthly',
                'lastmod' => optional($layanan->updated_at)->toAtomString(),
            ]);
        }

        foreach (Artikel::published()->get() as $artikel) {
            $urls->push([
                'loc' => route('artikel.show', $artikel),
                'priority' => '0.6',
                'changefreq' => 'monthly',
                'lastmod' => optional($artikel->updated_at)->toAtomString(),
            ]);
        }

        return response()
            ->view('sitemap', ['urls' => $urls, 'lastmod' => now()->toAtomString()])
            ->header('Content-Type', 'application/xml');
    }
}
