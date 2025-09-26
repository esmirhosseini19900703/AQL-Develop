<?php

namespace App\Service\Function;

use App\Service\OpenAI\OpenAIService;

abstract readonly class BaseFunction
{
    public function __construct(
        protected OpenAIService $openAIService,
    ) {
    }

    public function sentMessage(string $message): string
    {
        return $this->openAIService->sendMessage($message) ?? 'no response';
    }
}
