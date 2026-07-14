<?php

namespace Quotes\Exceptions;

use RuntimeException;
use Illuminate\Http\JsonResponse;

class RateLimitExceededException extends RuntimeException
{
    public function __construct(
        public int $retryAfter,
        string $message = 'Rate limit exceeded'
    ) {
        parent::__construct($message);
    }

    public function render($request): JsonResponse
    {
        return response()->json(
            [
                'message' => $this->getMessage(),
                'retry_after' => $this->retryAfter,
            ],
            429,
            ['Retry-After' => $this->retryAfter]
        );
    }
}