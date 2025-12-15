<?php

declare(strict_types=1);

namespace App\Services\Integrations\Wikipedia\Resources;

use App\Services\Integrations\Wikipedia\Exceptions\WikipediaApiException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

final class WikipediaSearchResource
{
    public function __construct(
        private readonly string $query,
        private readonly string $baseUrl
    ) {}

    /**
     * Get summary
     */
    public function getSummary(): ?string
    {
        try {
            // Wikipedia API typically requires specific params for summary
            // Assuming standard MediaWiki API structure for summary
            $response = Http::withHeaders([
                'User-Agent' => config('app.name').' ('.config('app.url').')',
            ])
                ->get($this->baseUrl, [
                    'action' => 'query',
                    'format' => 'json',
                    'prop' => 'extracts',
                    'exintro' => true,
                    'explaintext' => true,
                    'titles' => $this->query,
                    'redirects' => 1,
                ]);

            if ($response->successful()) {
                $data = $response->json();

                if (isset($data['query']['pages'])) {
                    $pages = $data['query']['pages'];
                    $page = reset($pages); // Get first page

                    if (isset($page['extract'])) {
                        return $page['extract'];
                    }
                }

                return null;
            }

            throw new WikipediaApiException('Failed to fetch summary: '.$response->status());
        } catch (WikipediaApiException $e) {
            throw $e;
        } catch (\Exception $e) {
            Log::error('Wikipedia API Error (Summary): '.$e->getMessage());
            throw new WikipediaApiException('An unexpected error occurred while fetching summary.');
        }
    }
}
