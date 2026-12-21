<?php

declare(strict_types=1);

namespace App\AiProvider\Client;

use Symfony\Component\HttpKernel\Exception\ServiceUnavailableHttpException;

/**
 * The upstream LLM provider answered HTTP 404 on chat/completions: the
 * configured model slug no longer exists in its catalogue (free models
 * rotate, e.g. OpenRouter's liquid/lfm-2.5-2.6b:free). Thrown by
 * OpenAiCompatibleLlmClient instead of leaking the raw provider error: the
 * stream controller turns it into an `error` frame with code
 * `model_unavailable`, and the widget shows a clear message instead of the
 * provider's "HTTP/2 404 returned for ..." text. The fix is on the provider
 * config (pick another model), not something the visitor can retry.
 */
final class LlmModelUnavailableException extends ServiceUnavailableHttpException
{
    public function __construct(?\Throwable $previous = null)
    {
        parent::__construct(null, 'The configured AI model is unavailable from its provider.', $previous);
    }
}
