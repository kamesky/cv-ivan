<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('portfolios.index');
});

Route::resource('portfolios', PortfolioController::class);
Route::get('portfolios/{portfolio}/download-cv', [PortfolioController::class, 'downloadCV'])->name('portfolios.download-cv');