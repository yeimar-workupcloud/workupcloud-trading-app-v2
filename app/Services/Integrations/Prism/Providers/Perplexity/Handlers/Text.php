<?php

namespace App\Services\Integrations\Prism\Providers\Perplexity\Handlers;

use Illuminate\Http\Client\PendingRequest;
use App\Services\Integrations\Prism\Providers\Perplexity\Concerns\ExtractsAdditionalContent;
use App\Services\Integrations\Prism\Providers\Perplexity\Concerns\ExtractsFinishReason;
use App\Services\Integrations\Prism\Providers\Perplexity\Concerns\ExtractsMeta;
use App\Services\Integrations\Prism\Providers\Perplexity\Concerns\ExtractsUsage;
use App\Services\Integrations\Prism\Providers\Perplexity\Concerns\HandlesHttpRequests;
use App\Services\Integrations\Prism\Providers\Perplexity\Maps\MessagesMapper;
use Prism\Prism\Text\Request;
use Prism\Prism\Text\Response as TextResponse;

class Text
{
    use ExtractsAdditionalContent;
    use ExtractsFinishReason;
    use ExtractsMeta;
    use ExtractsUsage;
    use HandlesHttpRequests;

    public function __construct(
        protected PendingRequest $client,
    ) {}

    public function handle(Request $request): TextResponse
    {
        $response = $this->sendRequest($this->client, $request);
        $data = $response->json();

        return new TextResponse(
            steps: collect(),
            text: data_get($data, 'choices.{last}.message.content'),
            finishReason: $this->extractsFinishReason($data),
            toolCalls: [],
            toolResults: [],
            usage: $this->extractUsage($data),
            meta: $this->extractsMeta($data),
            messages: collect($request->messages()),
            additionalContent: $this->extractsAdditionalContent($data),
        );
    }
}
