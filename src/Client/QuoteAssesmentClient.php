<?php
namespace Quotes\Client;
use Illuminate\Support\Facades\Http;
use Quotes\Services\RateLimiter;
use Illuminate\Http\Client\ConnectionException;
use Quotes\Exceptions\RateLimitExceededException;
use Quotes\Exceptions\QuoteNotFoundException;
use Quotes\Exceptions\QuoteApiException;
use Exception;

class QuoteAssesmentClient {
    private RateLimiter $rateLimiter;
    public function __construct(RateLimiter $rateLimiter) 
    {
        $this->rateLimiter = $rateLimiter;
    }

    public function getQuotes(int $limit, int $skip):array {
       $this->rateLimiter->execute();
        try {
            $response = Http::get(config('quotes.dummy_url'), [
                'limit' => $limit,
                'skip'  => $skip,
            ]);
            if ($response->status() === 429) {
                throw new RateLimitExceededException($this->retryAfter($response));
            }
            if ($response->failed()) {
                throw new QuoteApiException("API failed with status: " . $response->status());
            }
            return $response->json() ?? [];
        } catch (ConnectionException $e) {
            throw new QuoteApiException("Network error", 0, $e);
        }
       
    }
    public function findQuoteById(int $id):array {
        $this->rateLimiter->execute();
        try {
            $response = Http::get(config('quotes.dummy_url') . '/' . $id);
            if ($response->status() === 429) {
                throw new RateLimitExceededException($this->retryAfter($response));
            }
            if ($response->status() === 404) {
                throw new QuoteNotFoundException($id);
            }
            if ($response->failed()) {
                throw new QuoteApiException("Quotes API error: HTTP {$response->status()}");
            }

             return $response->json() ?? [];
        } catch (ConnectionException $e) {
            throw new QuoteApiException("Network error", 0, $e);
        }
       
    }
    private function retryAfter($response): int
    {
        return (int) config('quotes.rate_limit.api_window');
    }
}

?>