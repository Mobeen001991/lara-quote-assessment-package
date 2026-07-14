<?php
namespace Quotes\Services;
use Quotes\Client\QuoteAssesmentClient;
use Quotes\Contracts\QuoteServiceInterface;
use Illuminate\Support\Facades\Cache;
use Quotes\Exceptions\QuoteNotFoundException;
use Quotes\Algorithms\BinarySearch;
use Quotes\Algorithms\Sortedmerge;
use Quotes\Repositories\QuoteCacheRepository;
use Exception;

class QuoteService implements QuoteServiceInterface {

    public function __construct(private RateLimiter $rateLimiter, private QuoteAssesmentClient $client,
     private BinarySearch $binarySearch,
     private QuoteCacheRepository $cache,
     private Sortedmerge $merge,
     ){}
    public function list(int $limit = 30,int $skip = 0):array {
        // Cache::flush();
        $cacheQuotes = $this->cache->all();
        $quotes = $this->client->getQuotes($limit, $skip);
        usort($quotes['quotes'], fn ($a, $b) => $a['id'] <=> $b['id']);
        $merged = $cacheQuotes
        ? $this->merge->mergeQuotes($cacheQuotes, $quotes['quotes']) : $quotes['quotes'];
        $this->cache->put($merged, $quotes['total']);
        return $quotes;
    }

    public function find(int $id): array {

        $quotes = $this->cache->all();
        $left = 0;
        $right = count($quotes) - 1;
        $result = $this->binarySearch->search($quotes, $id, $right, $left);
        if($result['found']){
            return ['quotes'=> [$result['quote']], 'total' => 1];
        }
        try {
            $quote = $this->client->findQuoteById($id);
        } catch (QuoteNotFoundException $e) {
            return ['quotes' => [], 'total' => 0, 'found' => false];
        }
        //dd( $quoteIndexValue);
        array_splice($quotes, $result['index'], 0, [$quote]);
        $this->cache->put($quotes, $this->cache->total());
   
        return ['quotes'=> [$quote],  'total' => 1];
        

    }
  
    public function importQuotePage(int $limit, int $skip): array
    {
        $page = $this->client->getQuotes($limit, $skip);
        usort($page['quotes'], fn ($a, $b) => $a['id'] <=> $b['id']);
        $existing = $this->cache->all();
        $merged   = $this->merge->mergeQuotes($existing, $page['quotes']);
        $this->cache->put($merged, $page['total']);

        return ['total' => $page['total'], 'fetched' => count($page['quotes'])];
    }
    
    public function cachedCount(): int
    {
        return count($this->cache->all());
    }
}