<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PopulationController;
use App\Models\NewsItem;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::post('/pengaduan', [ComplaintController::class, 'store'])->name('complaints.store');
Route::get('/data-penduduk', [PopulationController::class, 'index'])->name('population.detail');
Route::get('/galeri', function () {
    $content = SiteSetting::allContent();

    return view('gallery', [
        'footer' => $content['footer'],
        'gallery' => $content['gallery'],
    ]);
})->name('gallery.detail');
Route::get('/artikel/{newsItem}', function (NewsItem $newsItem) {
    $content = SiteSetting::allContent();

    return view('article', [
        'article' => $newsItem,
        'footer' => $content['footer'],
    ]);
})->name('article.show');
Route::get('/sotk', function () {
    $content = SiteSetting::allContent();

    return view('sotk', [
        'footer' => $content['footer'],
        'sotkFull' => $content['sotk_preview'],
    ]);
})->name('sotk');

Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');

Route::middleware('admin.auth')->group(function () {
    Route::redirect('/admin', '/admin/sotk_preview')->name('admin.dashboard');
    Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');
    Route::post('/admin/agendas', [DashboardController::class, 'storeAgenda'])->name('admin.agendas.store');
    Route::post('/admin/agendas/{agenda}/delete', [DashboardController::class, 'destroyAgenda'])->name('admin.agendas.destroy');
    Route::post('/admin/news-items', [DashboardController::class, 'storeNews'])->name('admin.news.store');
    Route::post('/admin/news-items/{newsItem}/delete', [DashboardController::class, 'destroyNews'])->name('admin.news.destroy');
    Route::post('/admin/gallery-items', [DashboardController::class, 'storeGalleryItem'])->name('admin.gallery.store');
    Route::post('/admin/gallery-items/{index}/delete', [DashboardController::class, 'destroyGalleryItem'])->name('admin.gallery.destroy');
    Route::redirect('/admin/hero', '/admin/sotk_preview');
    Route::redirect('/admin/features', '/admin/sotk_preview');
    Route::redirect('/admin/sotk_full', '/admin/sotk_preview');
    Route::get('/admin/{section}', [DashboardController::class, 'edit'])->name('admin.dashboard.section');
    Route::post('/admin/{section}', [DashboardController::class, 'update'])->name('admin.dashboard.update');
});
