<?php

namespace App\Service\Settings;

use Symfony\Component\DependencyInjection\Attribute\TaggedIterator;

readonly class SettingProcessor
{
    /**
     * @param iterable<SettingInterface> $settings
     */
    public function __construct(
        #[TaggedIterator('app.agent.setting')] private iterable $settings
    ) {
    }

    /**
     * @return array<string> An array of agent names.
     */
    public function getSettingNames(): array
    {
        $names = [];
        foreach ($this->settings as $setting) {
            $names[] = $setting->getAgentNameEXP();
        }

        return $names;
    }

    /**
     * @return iterable<SettingInterface>
     */
    public function getSettings(): iterable
    {
        return $this->settings;
    }

    public function countSettings(): int
    {
        return count(iterator_to_array($this->settings, false));
    }
}
