<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class ApiController extends Controller
{
    private const BASE_URL = 'https://api.tenrai.org/v1';

    /**
     * Fetch JSON from Tenrai API with caching, timeout, and safe fallback.
     */
    private function fetchJson(string $url, int $ttlSeconds = 600, ?object $fallback = null)
    {
        $cacheKey = 'tenrai_' . md5($url);
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        try {
            $response = Http::timeout(10)->get($url);
            if ($response->successful()) {
                $decoded = json_decode($response->body());
                if ($decoded !== null) {
                    Cache::put($cacheKey, $decoded, $ttlSeconds);
                    return $decoded;
                }
            }
        } catch (\Throwable $e) {
            // Fall through to safe fallback
        }

        return $fallback ?? (object) ['data' => []];
    }

    /**
     * Fetch multiple Tenrai API URLs concurrently in rate-limit-friendly chunks.
     *
     * @param array<string, array{url: string, ttl?: int, fallback?: object}> $requests
     * @return array<string, mixed>
     */
    private function fetchPool(array $requests): array
    {
        $results = [];
        $misses = [];

        foreach ($requests as $key => $item) {
            $cacheKey = 'tenrai_' . md5($item['url']);
            if (Cache::has($cacheKey)) {
                $results[$key] = Cache::get($cacheKey);
            } else {
                $misses[$key] = $item;
            }
        }

        // Chunk by 4 to respect Tenrai public rate limit (4 req/sec)
        foreach (array_chunk($misses, 4, true) as $chunk) {
            $responses = Http::pool(function (Pool $pool) use ($chunk) {
                $calls = [];
                foreach ($chunk as $key => $item) {
                    $calls[] = $pool->as($key)->timeout(10)->get($item['url']);
                }
                return $calls;
            });

            foreach ($chunk as $key => $item) {
                $resp = $responses[$key] ?? null;
                $decoded = null;
                if ($resp instanceof Response && $resp->successful()) {
                    $decoded = json_decode($resp->body());
                    if ($decoded !== null) {
                        Cache::put('tenrai_' . md5($item['url']), $decoded, $item['ttl'] ?? 600);
                    }
                }
                $results[$key] = $decoded ?? ($item['fallback'] ?? (object) ['data' => []]);
            }
        }

        return $results;
    }

    public function getHomeBundle(): array
    {
        return $this->fetchPool([
            'genres' => [
                'url' => self::BASE_URL . '/genres/anime',
                'ttl' => 3600,
                'fallback' => (object) ['data' => []],
            ],
            'top' => [
                'url' => self::BASE_URL . '/top/anime?page=1',
                'ttl' => 600,
                'fallback' => $this->emptyPaginatedFallback(),
            ],
            'popular' => [
                'url' => self::BASE_URL . '/top/anime?filter=bypopularity&page=1&limit=6',
                'ttl' => 600,
                'fallback' => $this->emptyPaginatedFallback(),
            ],
            'now' => [
                'url' => self::BASE_URL . '/seasons/now?page=1&limit=6',
                'ttl' => 600,
                'fallback' => $this->emptyPaginatedFallback(),
            ],
            'upcoming' => [
                'url' => self::BASE_URL . '/seasons/upcoming?page=1&limit=6',
                'ttl' => 600,
                'fallback' => $this->emptyPaginatedFallback(),
            ],
        ]);
    }

    public function getDetailBundle($id): array
    {
        return $this->fetchPool([
            'detail' => [
                'url' => self::BASE_URL . '/anime/' . $id . '/full',
                'ttl' => 600,
                'fallback' => (object) ['data' => null],
            ],
            'characters' => [
                'url' => self::BASE_URL . '/anime/' . $id . '/characters',
                'ttl' => 600,
                'fallback' => (object) ['data' => []],
            ],
            'staff' => [
                'url' => self::BASE_URL . '/anime/' . $id . '/staff',
                'ttl' => 600,
                'fallback' => (object) ['data' => []],
            ],
            'statistics' => [
                'url' => self::BASE_URL . '/anime/' . $id . '/statistics',
                'ttl' => 600,
                'fallback' => (object) ['data' => null],
            ],
            'recommendations' => [
                'url' => self::BASE_URL . '/anime/' . $id . '/recommendations',
                'ttl' => 600,
                'fallback' => (object) ['data' => []],
            ],
            'videos' => [
                'url' => self::BASE_URL . '/anime/' . $id . '/videos',
                'ttl' => 600,
                'fallback' => (object) ['data' => (object) ['episodes' => []]],
            ],
        ]);
    }

    public function getAnimeDetailsBatch(array $ids): array
    {
        $requests = [];
        foreach ($ids as $id) {
            $requests[(string) $id] = [
                'url' => self::BASE_URL . '/anime/' . $id . '/full',
                'ttl' => 3600,
                'fallback' => (object) ['data' => null],
            ];
        }
        return $this->fetchPool($requests);
    }

    private function emptyPaginatedFallback(): object
    {
        return (object) [
            'data' => [],
            'pagination' => (object) ['last_visible_page' => 1],
        ];
    }

    public function GetAnime($url, $page = false, $limit = false)
    {
        $url = str_replace('https://api.jikan.moe/v4', self::BASE_URL, $url);
        $separator = str_contains($url, '?') ? '&' : '?';
        $params = [];
        if (!empty($page)) {
            $params[] = 'page=' . (int) $page;
        }
        if (!empty($limit)) {
            $params[] = 'limit=' . (int) $limit;
        }
        $fullUrl = $url . (!empty($params) ? $separator . implode('&', $params) : '');

        return $this->fetchJson($fullUrl, 600, $this->emptyPaginatedFallback());
    }

    public function TopAnime($page = 1)
    {
        $page = !empty($page) ? (int) $page : 1;
        return $this->fetchJson(self::BASE_URL . '/top/anime?page=' . $page, 600, $this->emptyPaginatedFallback());
    }

    public function genre()
    {
        return $this->fetchJson(self::BASE_URL . '/genres/anime', 3600, (object) ['data' => []]);
    }

    public function AnimeDetail($id)
    {
        return $this->fetchJson(self::BASE_URL . '/anime/' . $id . '/full', 600, (object) ['data' => null]);
    }

    public function AnimeCharacter($id)
    {
        return $this->fetchJson(self::BASE_URL . '/anime/' . $id . '/characters', 600, (object) ['data' => []]);
    }

    public function AnimeStaff($id)
    {
        return $this->fetchJson(self::BASE_URL . '/anime/' . $id . '/staff', 600, (object) ['data' => []]);
    }

    public function AnimeStatistics($id)
    {
        return $this->fetchJson(self::BASE_URL . '/anime/' . $id . '/statistics', 600, (object) ['data' => null]);
    }

    public function Watch($id)
    {
        return $this->fetchJson(self::BASE_URL . '/anime/' . $id . '/videos', 600, (object) ['data' => (object) ['episodes' => []]]);
    }

    public function AnimeVideos($id, $page)
    {
        $page = !empty($page) ? (int) $page : 1;
        return $this->fetchJson(self::BASE_URL . '/anime/' . $id . '/videos/episodes?page=' . $page, 600, $this->emptyPaginatedFallback());
    }

    public function AnimeRelations($id)
    {
        return $this->fetchJson(self::BASE_URL . '/anime/' . $id . '/relations', 600, (object) ['data' => []]);
    }

    public function Recomended($id)
    {
        return $this->fetchJson(self::BASE_URL . '/anime/' . $id . '/recommendations', 600, (object) ['data' => []]);
    }

    public function Search($search, $genres)
    {
        $query = http_build_query([
            'q' => $search,
            'genres' => $genres,
        ]);
        return $this->fetchJson(self::BASE_URL . '/anime?' . $query, 300, (object) ['data' => []]);
    }

    public function FilterGenre($id, $search = false, $page = 1)
    {
        $params = ['genres' => $id];
        if (!empty($search)) {
            $params['q'] = $search;
        }
        if (!empty($page)) {
            $params['page'] = (int) $page;
        }
        return $this->fetchJson(self::BASE_URL . '/anime?' . http_build_query($params), 600, $this->emptyPaginatedFallback());
    }

    public function Pagination($page, $list)
    {
        $current_page = !empty($page) ? (int) $page : 1;
        $all_page = $list->pagination->last_visible_page ?? 1;
        $before = ($current_page <= $all_page) ? $current_page - 1 : abort(404);
        $after = ($current_page <= $all_page) ? $current_page + 1 : abort(404);

        return array([
            'all_page' => $all_page,
            'current_page' => $current_page,
            'before' => $before,
            'after' => $after
        ]);
    }

    public function ForbiddenGenre()
    {
        $forbidden_genre = [
            'Girls Love',
            'Hentai',
            'Erotica',
            'Harem',
            'Magical Sex Shift',
            12, 49, 35, 34, 65
        ];
        return $forbidden_genre;
    }
}
