<?php
namespace Quotes\Contracts;

interface QuoteServiceInterface {

    public function list(int $limit = 30, int $skip = 0): array;
    
    public function find(int $id): array;

} 