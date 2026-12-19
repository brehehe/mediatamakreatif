<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['namespace' => 'App\Http\Livewire\Auth'], function(){

    // Daftar
    // Route::get('/register', \Register::class);

    // Login
    Route::get('/login', \Login::class)->name('login');

});

Route::group(['middleware' => 'auth', 'namespace' => 'App\Http\Livewire\Admin'], function () {

    // Halaman Utama
    Route::get('/admin', \Dashboard\Dashboard::class);

    Route::get('/admin/solusi', \Solusi\Solusi::class);
    Route::get('/admin/mediatama-group', \MediatamaGroup\MediatamaGroup::class);
    Route::get('/admin/kategori', \Kategori\Kategori::class);
    Route::get('/admin/komentar', \Komentar\Komentar::class);
    Route::get('/admin/sosial-media', \SosialMedia\SosialMedia::class);

    Route::get('/admin/layanan-kami/{type}', \LayananKami\LayananKami::class);
    Route::get('/admin/portfolio/{type}', \Portfolio\Portfolio::class);
    Route::get('/admin/aturan-order', \AturanOrder\AturanOrder::class);
    Route::get('/admin/detaillayanan/{id_layanan}', \Detaillayanan\Detaillayanan::class);
    Route::get('/admin/detail-aturan/{id_order}', \DetailAturan\DetailAturan::class);

    Route::get('/admin/konfigurasi', \Konfigurasi\Konfigurasi::class);
    Route::get('/admin/pesan', \Pesan\Pesan::class);

    Route::get('/admin/website/{type}', \Website\Website::class);
    Route::get('/admin/website/{type}/edit', \Website\Edit::class);
    Route::get('/admin/website/{type}/detail', \Website\Detail::class);

    Route::get('/admin/grafis/{type}', \Grafis\Grafis::class);
    Route::get('/admin/grafis/{type}/edit', \Grafis\Edit::class);
    Route::get('/admin/grafis/{type}/detail', \Grafis\Detail::class);

    Route::get('/admin/animasi/{type}', \Animasi\Animasi::class);
    Route::get('/admin/animasi/{type}/edit', \Animasi\Edit::class);
    Route::get('/admin/animasi/{type}/detail', \Animasi\Detail::class);

    Route::get('/admin/video/{type}', \Video\Video::class);
    Route::get('/admin/video/{type}/edit', \Video\Edit::class);
    Route::get('/admin/video/{type}/detail', \Video\Detail::class);

    Route::get('/admin/profil/{type}', \Profil\Profil::class);
    Route::get('/admin/profil/{type}/edit', \Profil\Edit::class);

    Route::get('/admin/tim/{type}', \Tim\Tim::class);

    Route::get('/admin/faq', \Faq\Faq::class);
});

Route::group(['namespace' => 'App\Http\Livewire\Main'], function () {

    // Halaman Utama
    Route::get('/', \Main\Index::class);

    // Halaman Layanan
    Route::get('/layanan/jasa-website', \Layanan\Website::class);
    Route::get('/layanan/desain-grafis', \Layanan\Grafis::class);
    Route::get('/layanan/animasi', \Layanan\Animasi::class);
    Route::get('/layanan/video', \Layanan\Video::class);
    Route::get('/layanan/pesan/{layanan}/{id_paket}', \Layanan\Pesan::class);

    // Halaman Portofolio
    Route::get('/portofolio', \Portofolio\Portofolio::class);

    // Halaman Kontak
    Route::get('/kontak', \Kontak\Kontak::class);

    // Halaman Profil
    Route::get('/profil', \Profil\Profil::class);

    // Halaman Tim
    Route::get('/tim', \Tim\Tim::class);

    // Halaman Faq
    Route::get('/faq', \Faq\Faq::class);

    // Halaman Mediatamagroup
    Route::get('/mediatama-group', \MediatamaGroup\MediatamaGroup::class);

    // Halaman Aturanorder
    Route::get('/aturan-order', \AturanOrder\AturanOrder::class);

    // Halaman Tentang Kami
    // Route::get('/tentang-kami', \Tentang\Tentang::class);

    // Halaman Lainnya
    // Route::get('/lainnya/aturan-order', \Lainnya\Order::class);

});

