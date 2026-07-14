<?php
use Illuminate\Support\Facades\Route;
use Quotes\Http\Controllers\QuoteController;

Route::prefix(config('quotes.route_prefix'))
 
    ->middleware('api')
    ->group(function () {
        Route::get('/get-quotes', [QuoteController::class, 'getQuotes'])
        ->name('quotes.get');
         
});