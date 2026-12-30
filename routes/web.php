<?php

use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\MeetingController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SitemapController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// A product or group that is gone may still have a redirect.
$oldAddress = fn (Request $request) => app(PageController::class)->show($request);

Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{category:slug}', [ProductController::class, 'category'])->missing($oldAddress)->name('products.category');
// The same address as the old WordPress shop, so product links in Google keep working.
Route::get('/product/{product:slug}', [ProductController::class, 'show'])->missing($oldAddress)->name('products.show');

Route::get('/quote', [EnquiryController::class, 'quote'])->name('quote');
Route::get('/contact', [EnquiryController::class, 'contact'])->name('contact');
Route::post('/enquiry', [EnquiryController::class, 'store'])->middleware('throttle:5,1')->name('enquiry.store');
Route::get('/thank-you', [EnquiryController::class, 'thanks'])->name('enquiry.thanks');

Route::get('/book-a-meeting', [MeetingController::class, 'create'])->name('meetings.create');
// The last word gives each limit its own counter; without it, typing in the search would use up the form's five tries.
Route::post('/book-a-meeting', [MeetingController::class, 'store'])->middleware('throttle:5,1,meeting')->name('meetings.store');
Route::get('/search/suggest', [ProductController::class, 'suggest'])->middleware('throttle:120,1,search')->name('search.suggest');

Route::get('/blog', [PostController::class, 'index'])->name('posts.index');
Route::get('/blog/{post:slug}', [PostController::class, 'show'])->name('posts.show');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

// Last: pages made in the admin panel, then old addresses.
Route::fallback([PageController::class, 'show'])->name('pages.show');
