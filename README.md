# Installation

Install the package into your Laravel application:

```bash
composer require quotes/quotes-package
```

Publish the configuration and assets:

```bash
php artisan vendor:publish --tag=quotes-config
php artisan vendor:publish --tag=quotes-assets
```

Set the following values in your `.env` file:

```env
QUOTES_DUMMY_URL=https://dummyjson.com/quotes
QUOTES_RATE_MAX=60
QUOTES_RATE_WINDOW=60
QUOTES_CACHE_TTL=3600
```

The provider, routes, views, and facade are registered automatically through Laravel package discovery.

## Endpoints

- **UI:** `/quotes-assessment/quotes`
- **JSON API:** `/quotes-assessment/get-quotes`

---

# Docker

From the package root, run:

```bash
docker-compose up --build
```

Once everything has started, navigate to:

```
http://localhost:8080
```

---

# Rate-Limiting Strategy

A fixed limit of API calls per time window is implemented. Both the maximum number of requests and the window duration are configurable through environment variables.

Every API request increments a counter stored in the cache. Once the configured limit is reached within the current time window, the system throws a `RateLimitExceededException`.

The exception contains a `retryAfter` value, which is returned in the API response so the caller knows when another request can be made.

The rate limiter wraps the API client, so the CLI importer also respects the same rate limit. If the limit is reached during an import, the importer waits until the next rate-limit window becomes available before continuing.

---

# Complexity Analysis

## Cached Data Structure

The cache maintains a flat PHP array sorted by quote ID.

## Finding a Quote by ID

When the Find by ID API is called:

1. A binary search is performed on the cached array.
2. If the quote is found, it is returned immediately.
3. Otherwise, the package requests the quote from the DummyJSON API.
4. Binary search is used again to determine the correct insertion index, and the quote is inserted into the sorted array.

### Time Complexity

- Binary search: **O(log n)**
- Insertion into the sorted array: **O(n)**
- Overall insertion: **O(log n) + O(n)**

## Merging Pages

When the user navigates to the next or previous page, the `SortedMerge` class merges the newly fetched page with the cached data while maintaining the sorted order.

For example:

- Cache contains quote IDs `1–30`
- User searches for quote ID `33`
- The quote is appended to the cache
- When the next page is fetched, `SortedMerge` reorders the combined data so quote `33` is placed in its correct sorted position.

### Time Complexity

- Merge operation: **O(n + m)**

---

# Technical Approach

When the Quotes API is called for the first time, the retrieved quotes are stored in the cache as a sorted array.

This cache is reused for:

- Finding quotes by ID using binary search.
- Browsing through pages.
- Merging newly fetched pages while preserving sorted order.

If a requested quote does not exist in the cache, binary search determines the correct insertion index, and PHP's `array_splice()` is used to insert the fetched quote into its sorted position.

A dedicated `RateLimiter` service wraps the API client. Before every request to DummyJSON, it validates whether another request is allowed. If the configured rate limit has been exceeded, it throws a `RateLimitExceededException` with the appropriate status code and retry information.

Finally, all package routes are registered under a dedicated route prefix to avoid conflicts with routes defined by the host Laravel application.