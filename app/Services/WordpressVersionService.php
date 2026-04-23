<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WordpressVersionService
{
    public function fetch(string $domain): string
    {
        $domain = trim($domain);

        if (! str_starts_with($domain, 'http://') && ! str_starts_with($domain, 'https://')) {
            $domain = 'https://' . $domain;
        }

        $url = rtrim($domain, '/') . '/wp-json/zwei14/v1/version';

        $response = Http::timeout(10)
            ->withHeaders([
                'X-ZWEI14-TOKEN' => env('WORDPRESS_API_TOKEN'),
            ])
            ->get($url);

        if (! $response->successful()) {
            throw new \Exception('WordPress REST API nicht erreichbar. HTTP ' . $response->status());
        }

        $data = $response->json();

        if (! isset($data['version'])) {
            throw new \Exception('Keine Version in der API-Antwort gefunden.');
        }

        return $data['version'];
    }
}