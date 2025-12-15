<?php
declare(strict_types=1);


namespace App\Services\Integrations\Prism\Enums;


enum Provider: string
{
    case Anthropic = 'anthropic';
    case DeepSeek = 'deepseek';
    case Ollama = 'ollama';
    case OpenAI = 'openai';
    case OpenRouter = 'openrouter';
    case Mistral = 'mistral';
    case Groq = 'groq';
    case XAI = 'xai';
    case Gemini = 'gemini';
    case VoyageAI = 'voyageai';
    case ElevenLabs = 'elevenlabs';
    case Perplexity = 'perplexity';
}
