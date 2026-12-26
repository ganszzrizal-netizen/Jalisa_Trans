<?php

use App\Http\Controllers\ArmadaController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\RentcarTourController;
use App\Http\Controllers\RuteTravelController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\TestimoniController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/rute-travel', [RuteTravelController::class, 'index'])->name('rute.index');
Route::get('/rentcar-tour', [RentcarTourController::class, 'index'])->name('rentcar-tour.index');
Route::get('/tentang-kami', [TentangController::class, 'index'])->name('tentang.index');

Route::get('/layanan', [LayananController::class, 'index'])->name('layanan.index');
Route::get('/layanan/{layanan}', [LayananController::class, 'show'])->name('layanan.show');

Route::get('/armada', [ArmadaController::class, 'index'])->name('armada.index');

Route::get('/artikel', [ArtikelController::class, 'index'])->name('artikel.index');
Route::get('/artikel/{artikel}', [ArtikelController::class, 'show'])->name('artikel.show');

Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');

Route::post('/testimoni', [TestimoniController::class, 'store'])->name('testimoni.store');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
