<?php

namespace Quotes\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Quotes\Providers\QuoteProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app)
    {
        return [
            QuoteProvider::class,
        ];
    }
}