<?php

use App\Http\Controllers\LibraryController;
use App\Http\Controllers\RandomReadingController;
use App\Http\Middleware\NoIndex;
use App\Http\Middleware\RecordWebsiteView;
use App\Services\Library;
use Illuminate\Support\Facades\Route;

Route::get('/', [LibraryController::class, 'home'])->middleware(RecordWebsiteView::class)->name('home');
Route::redirect('/gap-mot-cau-van', '/tuy-duyen');
Route::get('/tuy-duyen', [RandomReadingController::class, 'show'])->block(5, 5)->name('quotes.random');
Route::get('/api/quotes/random', [RandomReadingController::class, 'next'])
    ->middleware('throttle:60,1,reading-batch')->block(5, 5)->name('quotes.random.next');
Route::post('/tuy-duyen/su-kien', [RandomReadingController::class, 'event'])
    ->middleware('throttle:120,1,reading-event')->block(5, 5)->name('quotes.random.event');
Route::get('/bia-tac-pham/{slug}', [LibraryController::class, 'cover'])->name('catalog.cover');
Route::get('/anh-ho-so/{section}/{slug}/{slot}', [LibraryController::class, 'catalogMedia'])
    ->whereIn('section', array_keys(Library::CATALOGS))->whereIn('slot', ['primary', 'banner'])->name('catalog.media');
Route::get('/anh-trang-chu/{size}', [LibraryController::class, 'heroArtwork'])
    ->whereIn('size', ['desktop', 'mobile'])->name('home.artwork');
Route::view('/chinh-sach-thu-vien', 'library.policies')->name('library.policies');
Route::get('/van-phong', [LibraryController::class, 'index'])->middleware(RecordWebsiteView::class)->name('quotes.index');
Route::get('/van-phong/{slug}', [LibraryController::class, 'show'])->middleware(RecordWebsiteView::class)->name('quotes.show');
Route::get('/admin/quote-preview/{quote}', [LibraryController::class, 'preview'])
    ->middleware([NoIndex::class, 'auth'])->name('quotes.preview');
Route::get('/hinh-anh/{image}', [LibraryController::class, 'image'])->name('quotes.image');
Route::get('/chan-dung/{section}/{slug}', [LibraryController::class, 'portrait'])
    ->whereIn('section', ['tac-gia', 'nhan-vat'])->name('catalog.portrait');
Route::get('/sitemap.xml', [LibraryController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [LibraryController::class, 'robots'])->name('robots');
Route::get('/{section}/{slug?}', [LibraryController::class, 'catalog'])
    ->whereIn('section', array_keys(Library::CATALOGS))->middleware(RecordWebsiteView::class)->name('catalog');
