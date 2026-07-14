<?php
namespace Quotes\Providers;
use Quotes\Services\QuoteService;
use Quotes\Contracts\QuoteServiceInterface;
use Illuminate\Support\ServiceProvider;
use Quotes\Console\Commands\QuotesBatchImport;

class QuoteProvider extends ServiceProvider
{
    function register(){

        $this->app->singleton('quotes', function($app){
            return $app->make(QuoteService::class);
        });
        $this->app->bind(
            QuoteServiceInterface::class,
            QuoteService::class
        );

    }

    function boot(){
         
        $this->mergeConfigFrom(__DIR__.'/../../config/quotes.php', 'quotes');
        $this->loadRoutesFrom(__DIR__.'/../../routes/web.php');
        $this->loadRoutesFrom(__DIR__.'/../../routes/api.php');
        $this->loadViewsFrom(__DIR__.'/../../resources/views', 'dummy');
        if ($this->app->runningInConsole()) {
            $this->commands([
                QuotesBatchImport::class,
            ]);
        }
        $this->publishes([
            __DIR__.'/../../public/build' => public_path('vendor/quotes'),
        ], 'quotes-assets');
        
    }
}