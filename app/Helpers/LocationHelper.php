<?php
namespace App\Helpers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;


class LocationHelper
{
    public static function GetAddress($latitude, $longitude)
    {
        $url = "https://api.geoapify.com/v1/geocode/reverse"
            . "?lat={$latitude}&lon={$longitude}"
            . "&lang=ar"
            . "&apiKey=d448fda40820488ab1d59868ff4ddfb4";


        $data = Cache::remember($url,now()->addYear(), function () use ($url) {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
            ])->get($url);

            return $response->json();
        });


        if (!empty($data['features'][0]['properties'])) {

            $props = $data['features'][0]['properties'];

            $formatted = collect([
                $props['street'] ?? null,
                $props['suburb'] ?? null,
                $props['city'] ?? null,
                $props['state'] ?? null,
                $props['postcode'] ?? null,
                $props['country'] ?? null,
            ])->filter()->implode(' - ');

            return $formatted;
        }
        return '';
    }
}