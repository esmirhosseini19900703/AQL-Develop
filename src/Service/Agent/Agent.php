<?php

namespace App\Service\Agent;

use App\Service\OpenAI\OpenAIService;

abstract class Agent
{
    public function __construct(
        protected readonly OpenAIService $openAIService,
    ) {
    }

    abstract public function getAgentName(): string;

    public function getAgentNameEXP(): string
    {
        return  $this->getAgentName() . ': ';
    }

    public function isVisible(): bool
    {
        return true;
    }

    public function isFunction(): bool
    {
        return false;
    }

    public function getAgentStatus(): string
    {
        return Status::STATUS_OK;
    }

    public function sentMessage(string $message): string
    {
        return $this->openAIService->sendMessage($message) ?? 'no response';
    }
}
