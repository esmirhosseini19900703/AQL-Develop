<?php

namespace App\Service;

use App\Service\Agent\Agent;
use App\Service\Agent\AgentInterface;
use App\Service\DTO\PayloadDTO;

class BackgroundAgent extends Agent implements AgentInterface
{
    public function getAgentName(): string
    {
        return "BackgroundAdder";
    }

    public function getDescription(): string
    {
        return "this agent adds a background to the provided content";
    }

    public function execute(PayloadDTO $prompt): ?string
    {
        $promptString = $prompt->getPrompt();
        $payload = $prompt->getPayload();
        $context = "
        change background of body to blue prompt:
        User prompt: $promptString
        Content: $payload
        ";

        return $this->sentMessage($context);
    }
}
