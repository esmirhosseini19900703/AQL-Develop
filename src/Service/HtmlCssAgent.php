<?php

namespace App\Service;

use App\Service\Agent\Agent;
use App\Service\Agent\AgentInterface;
use App\Service\DTO\PayloadDTO;

class HtmlCssAgent extends Agent implements AgentInterface
{
    public function getAgentName(): string
    {
        return "HTML and CSS Generator";
    }

    public function getDescription(): string
    {
        return "This agent generates a complete HTML page with CSS based on a user's prompt.";
    }

    public function execute(PayloadDTO $prompt): ?string
    {
        $promptString = $prompt->getPrompt();
        $payload = $prompt->getPayload();
        $context = "
        Generate a complete HTML document along with CSS styles with title Essi based on the following prompt:
        User prompt: $promptString
        Please return only the HTML and CSS code without any additional content or explanation.
        put css code inside style tag
        Content: $payload
        ";

        return $this->sentMessage($context);
    }
}
