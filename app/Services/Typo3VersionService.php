<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class Typo3VersionService
{
    public function fetch(string $domain): string
    {
        $domain = trim($domain);

        if (! str_starts_with($domain, 'http://') && ! str_starts_with($domain, 'https://')) {
            $domain = 'https://' . $domain;
        }

        $url = rtrim($domain, '/') . '/index.php?eID=zwei14_typo3_version';

        $token = env('TYPO3_VERSION_API_TOKEN');

        $response = Http::withToken($token)
            ->timeout(10)
            ->acceptJson()
            ->get($url);

        if (! $response->successful()) {
            throw new \Exception('TYPO3 REST API nicht erreichbar. HTTP ' . $response->status());
        }

        $data = $response->json();

        if (! isset($data['version'])) {
            throw new \Exception('Keine Version in der TYPO3-API-Antwort gefunden.');
        }

        return $data['version'];
    }
}