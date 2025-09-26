<?php

namespace App\Service;

use App\Service\Agent\Agent;
use App\Service\Agent\AgentInterface;
use App\Service\DTO\PayloadDTO;

class EnglishToPersianTranslatorAgent extends Agent implements AgentInterface
{
    public function getAgentName(): string
    {
        return "English to Persian Translator";
    }

    public function getDescription(): string
    {
        return "This agent translates English content into Persian.";
    }

    public function execute(PayloadDTO $prompt): ?string
    {
        $promptString = $prompt->getPrompt();
        $context = "
        Translate this English content to Persian.
        Return only the translated content in Persian without generating any new content:
        User content: $promptString
        ";

        return $this->sentMessage($context);
    }
}
