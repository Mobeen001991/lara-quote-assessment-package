<?php
namespace Quotes\Exceptions;
use RuntimeException;

class QuoteApiException extends RuntimeException {
    
    public function render()
    {
        return response()->json([
            'message' => $this->getMessage() ?: 'API error',
        ], 502);
    }
}