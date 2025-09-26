<?php

namespace App\Service\DTO;

use App\Service\Settings\SettingInterface;

readonly class PayloadDTO
{
    /**
     * @param list<SettingInterface> $settings The associative array.
     */
    public function __construct(
        private string $prompt,
        private ?string $payload,
        private ?array $settings
    ) {
    }

    public function getPayload(): ?string
    {
        return $this->payload;
    }

    public function getPrompt(): string
    {
        return $this->prompt;
    }

    /**
     * @return  ?list<SettingInterface> The associative array.
    */
    public function getSettings(): ?array
    {
        return $this->settings;
    }
}
