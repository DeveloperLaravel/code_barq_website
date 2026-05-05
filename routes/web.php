<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/lang/{lang}', function ($lang) {
    if (! in_array($lang, ['ar', 'en'])) {
        abort(404);
    }

    session(['locale' => $lang]);
    return redirect()->back();
})->name('lang.switch');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
