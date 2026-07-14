<?php
use Illuminate\Support\Facades\Route;
use Quotes\Http\Controllers\QuoteController;

Route::prefix(config('quotes.route_prefix'))
    ->middleware('web')
    ->group(function () {
        Route::get('/quotes', [QuoteController::class, 'index'])
        ->name('quotes.index');
});