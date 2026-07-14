<?php
namespace Quotes\Exceptions;
use RuntimeException;

class QuoteNotFoundException extends RuntimeException
{
    public function __construct(int $id)
    {
        parent::__construct("Quote {$id} not found.");
    }
}