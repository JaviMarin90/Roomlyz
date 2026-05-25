<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Wrapper de Google Places API (New) para reseñas de hoteles.
 *
 * Endpoint usado: GET https://places.googleapis.com/v1/places/{place_id}
 * Con FieldMask: reviews,rating,userRatingCount,displayName
 *
 * Devuelve las reseñas tal como las publica Google, ya filtradas/ordenadas
 * por Google según relevancia. Cacheamos 24h para no agotar el quota.
 *
 * Quota free tier: $200 USD/mes = miles de requests gratis.
 *
 * Config: .env → GOOGLE_PLACES_API_KEY
 */
class GooglePlacesService
{
    private string $apiKey;
    private const CACHE_TTL = 86400; // 24h

    public function __construct()
    {
        $this->apiKey = (string) config('services.google_places.key', '');
    }

    public function isConfigured(): bool
    {
        return $this->apiKey !== '';
    }

    /**
     * Devuelve las reseñas de 5★ de un place_id (máximo 5, las que Google
     * devuelve son las más relevantes según su algoritmo).
     *
     * @return array{
     *   place_name: ?string,
     *   rating: ?float,
     *   total_count: ?int,
     *   reviews: array<array{
     *     author_name:string, author_photo:?string,
     *     rating:int, text:string, language:string, time:string
     *   }>
     * }
     */
    public function reviewsForPlace(string $placeId, int $minRating = 5): array
    {
        if (! $this->isConfigured() || ! $placeId) {
            return ['place_name' => null, 'rating' => null, 'total_count' => null, 'reviews' => []];
        }

        $cacheKey = 'gplaces:reviews:'.$placeId.':min'.$minRating;
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($placeId, $minRating) {
            try {
                $response = Http::withHeaders([
                    'X-Goog-Api-Key' => $this->apiKey,
                    'X-Goog-FieldMask' => 'reviews,rating,userRatingCount,displayName',
                ])
                    ->timeout(10)
                    ->get("https://places.googleapis.com/v1/places/{$placeId}");

                if (! $response->successful()) {
                    Log::warning('GooglePlaces non-200', ['place_id' => $placeId, 'status' => $response->status(), 'body' => $response->body()]);
                    return ['place_name' => null, 'rating' => null, 'total_count' => null, 'reviews' => []];
                }

                $data = $response->json();
                $reviews = [];
                foreach (($data['reviews'] ?? []) as $r) {
                    $rating = (int) ($r['rating'] ?? 0);
                    if ($rating < $minRating) continue;
                    $reviews[] = [
                        'author_name' => $r['authorAttribution']['displayName'] ?? 'Anónimo',
                        'author_photo' => $r['authorAttribution']['photoUri'] ?? null,
                        'rating' => $rating,
                        'text' => $r['text']['text'] ?? '',
                        'language' => $r['text']['languageCode'] ?? 'en',
                        'time' => $r['publishTime'] ?? '',
                    ];
                }

                return [
                    'place_name' => $data['displayName']['text'] ?? null,
                    'rating' => $data['rating'] ?? null,
                    'total_count' => $data['userRatingCount'] ?? null,
                    'reviews' => $reviews,
                ];
            } catch (\Throwable $e) {
                Log::warning('GooglePlaces failed', ['place_id' => $placeId, 'err' => $e->getMessage()]);
                return ['place_name' => null, 'rating' => null, 'total_count' => null, 'reviews' => []];
            }
        });
    }
}
