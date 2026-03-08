<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RedirectController;
use App\Http\Controllers\WebController;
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

// Home / Index Page
Route::get('/', [Webcontroller::class, 'index'])->name('web.index');

// About Us
Route::get('/about', [Webcontroller::class, 'about'])->name('web.about');

// Contact Us
Route::get('/contact', [Webcontroller::class, 'contact'])->name('web.contact');

// Courses List
Route::get('/courses', [Webcontroller::class, 'courses'])->name('web.courses');

// Single Course Details
Route::get('/course_details', [Webcontroller::class, 'course_details'])->name('web.course_details');

// Events Page
Route::get('/events', [Webcontroller::class, 'events'])->name('web.events');

// Trainers / Tutors Page
Route::get('/trainers', [Webcontroller::class, 'trainers'])->name('web.trainers');

// Pricing Page
Route::get('/pricing', [Webcontroller::class, 'pricing'])->name('web.pricing');

// Starter Pages (Optional/Template purpose)
Route::get('/starter_page', [Webcontroller::class, 'starter_pages'])->name('web.starter_pages');

// Layout testing (Usually logic isn't needed here, but as per your controller):
Route::get('/weblayout', [Webcontroller::class, 'weblayout'])->name('web.layout');
Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', function () {

    if (auth()->user()->role == 2) {
        return view('dashboard');
    }
    return redirect('/')->with('status', 'Welcome back!');
})->name('dashboard');
Route::middleware(['auth'])->group(function () {
    Route::get('/author/dashboard', function () {
        if(Auth::user()->role == 1) {
            return view('author.dashboard'); // Author ka apna alag page
        }
        return redirect('/')->with('error', 'You are not auther.');
    });
});

Route::get('/author/dashboard',function()
{
    return view('author.dashboard');
})->middleware('auth');
