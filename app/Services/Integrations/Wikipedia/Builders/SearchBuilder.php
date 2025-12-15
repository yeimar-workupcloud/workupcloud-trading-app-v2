<?php

declare(strict_types=1);

namespace App\Services\Integrations\Wikipedia\Builders;

use App\Services\Integrations\Wikipedia\Exceptions\WikipediaApiException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;

/**
 * Builder Pattern for specific queries to the Wikipedia API (MediaWiki).
 */
final readonly class SearchBuilder
{
    public function __construct(
        private PendingRequest $request
    ) {}

    /**
     * Performs a full-text search across Wikipedia articles.
     *
     * @param  string  $query  The phrase or keyword to search for.
     * @param  int  $limit  Maximum number of results (max 500).
     *
     * @throws WikipediaApiException
     */
    public function text(string $query, int $limit = 10): array
    {
        $response = $this->executeRequest([
            'list' => 'search',
            'srsearch' => $query,
            'srlimit' => $limit,
            'srprop' => 'snippet|titlesnippet|redirecttitle',
        ]);

        return $response->json('query.search') ?? [];
    }

    /**
     * Retrieves the summary (extract) of the first paragraph of an article.
     *
     * @param  string  $title  The exact title of the article (e.g., "Mona Lisa").
     *
     * @throws WikipediaApiException
     */
    public function summary(string $title): ?string
    {
        $response = $this->executeRequest([
            'prop' => 'extracts',
            'titles' => $title,
            'exintro' => true, // Only the introduction
            'explaintext' => true, // Text without HTML/Wiki markup
            'redirects' => true, // Follow redirects
        ]);

        $page = $response->json('query.pages.0');

        // The API may return a page without an extract or a missing title
        if (empty($page) || ($page['missing'] ?? false)) {
            return null;
        }

        return $page['extract'] ?? null;
    }

    /**
     * Executes the GET request and handles API-level errors.
     */
    private function executeRequest(array $params): Response
    {
        $response = $this->request->get('', $params);

        $data = $response->json();

        // Handle API errors (e.g., if the action is incorrect)
        if (isset($data['error'])) {
            throw WikipediaApiException::fromApiError($data['error']['info'] ?? 'Unknown API error.');
        }

        return $response;
    }
}
