<?php

namespace App\Support;

use Illuminate\Validation\ValidationException;

class LocationHelper
{
    /**
     * Validate and normalize a pasted Google Maps link.
     */
    public static function validateGoogleMapsUrl(?string $rawUrl): ?string
    {
        $url = trim((string) $rawUrl);
        if ($url === '') {
            return null;
        }

        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            throw ValidationException::withMessages([
                'map_link' => ['Please enter a valid Google Maps URL (starting with https://).'],
            ]);
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));

        if (!in_array($scheme, ['http', 'https'], true)) {
            throw ValidationException::withMessages([
                'map_link' => ['Google Maps link must use http or https.'],
            ]);
        }

        $isGoogleMaps = (bool) preg_match('/^(?:www\.|maps\.)?(?:google\.[a-z.]+|goo\.gl|maps\.app\.goo\.gl|g\.co)$/i', $host);
        if (!$isGoogleMaps) {
            throw ValidationException::withMessages([
                'map_link' => ['Please paste a valid Google Maps share link (e.g. maps.app.goo.gl/... or google.com/maps/...).'],
            ]);
        }

        return $url;
    }

    /**
     * Try extracting [latitude, longitude] from common Google Maps URL formats.
     */
    public static function extractCoordinatesFromUrl(?string $url): ?array
    {
        if (!$url) {
            return null;
        }

        $patterns = [
            '/@(-?\d{1,2}\.\d+),(-?\d{1,3}\.\d+)/',
            '/[?&](?:q|ll|destination|center)=(-?\d{1,2}\.\d+),(-?\d{1,3}\.\d+)/',
            '/!3d(-?\d{1,2}\.\d+)!4d(-?\d{1,3}\.\d+)/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                $lat = (float) $matches[1];
                $lng = (float) $matches[2];
                if ($lat >= -90 && $lat <= 90 && $lng >= -180 && $lng <= 180) {
                    return [round($lat, 7), round($lng, 7)];
                }
            }
        }

        return null;
    }

    /**
     * Resolve location fields (latitude, longitude, map_link) cleanly.
     */
    public static function resolveLocationData($latInput, $lngInput, ?string $mapLinkInput): array
    {
        $mapLink = self::validateGoogleMapsUrl($mapLinkInput);
        $lat = is_numeric($latInput) ? round((float) $latInput, 7) : null;
        $lng = is_numeric($lngInput) ? round((float) $lngInput, 7) : null;

        if (($lat === null || $lng === null) && $mapLink !== null) {
            $coords = self::extractCoordinatesFromUrl($mapLink);
            if ($coords) {
                [$lat, $lng] = $coords;
            }
        }

        if ($mapLink === null && $lat !== null && $lng !== null) {
            $mapLink = "https://www.google.com/maps?q={$lat},{$lng}";
        }

        return [
            'latitude' => $lat,
            'longitude' => $lng,
            'map_link' => $mapLink,
        ];
    }

    /**
     * Check whether the user has either a text address or an exact GPS/map pin saved.
     */
    public static function userHasLocation($user): bool
    {
        if (!$user) {
            return false;
        }

        return trim((string) ($user->address ?? '')) !== ''
            || trim((string) ($user->map_link ?? '')) !== ''
            || ($user->latitude !== null && $user->longitude !== null);
    }
}
