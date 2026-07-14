<?php

namespace Quotes\Console\Commands;

use Illuminate\Console\Command;
use Quotes\Services\QuoteService;
use Quotes\Exceptions\RateLimitExceededException;
use Quotes\Exceptions\QuoteApiException;

class QuotesBatchImport extends Command
{
    protected $signature = 'quotes:batch-import {count : Number of unique quotes to import}';
    protected $description = 'Fetch and cache the requested number of unique quotes';

    public function handle(QuoteService $quoteService): int
    {
        $count = (int) $this->argument('count');

        if ($count < 1) {
            $this->error('Count must be a positive integer.');
            return self::FAILURE;
        }
        $limit = 30;
        $skip  = 0;   
        $targetCount = null;                     
        $apiErrorCount = 0;

        $this->info("Import started...");

        while ($quoteService->cachedCount() < $count) {
            try {
                $res = $quoteService->importQuotePage($limit, $skip);
                $targetCount  = $res['total'];
                $skip  += $limit;
                $this->info("Progress: {$quoteService->cachedCount()}/{$targetCount} quotes cached.");
                $apiErrorCount = 0;  
                if (empty($res['fetched'])) {
                    $this->newLine();
                    $this->warn("Reached end of dataset. Cached {$quoteService->cachedCount()} unique.");
                    return self::SUCCESS;
                }
                $this->info("Quotes imported...");

            } catch (RateLimitExceededException $e) {
                $this->warn("Rate limit reached. Waiting for {$e->retryAfter}s before resuming...");
                sleep($e->retryAfter);  

            } catch (QuoteApiException $e) {
                $apiErrorCount++;
                if ($apiErrorCount >= 3) {    
                    $this->newLine();
                    $this->error("Aborting after repeated API errors: {$e->getMessage()}");
                    return self::FAILURE;
                }
                $this->warn("API error ({$apiErrorCount}/3): {$e->getMessage()} — retry after 2s.");
                sleep(2);
            }
        }
        $this->newLine();
        $this->info("Successfully verified and synced {$quoteService->cachedCount()} quotes in cache");
        return self::SUCCESS;
    }
}