<?php
namespace Quotes\Facades;
use Illuminate\Support\Facades\Facade;
use Quotes\Contracts\QuoteServiceInterface;

class Quotes extends Facade{

    protected static function getFacadeAccessor():string {

        return QuoteServiceInterface::class;

    }
}