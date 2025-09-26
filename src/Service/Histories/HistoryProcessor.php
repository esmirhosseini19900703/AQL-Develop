<?php

namespace App\Service\Histories;

use Symfony\Component\DependencyInjection\Attribute\TaggedIterator;

readonly class HistoryProcessor
{
    /**
     * @param iterable<HistoryInterface> $historyItems
     */
    public function __construct(
        #[TaggedIterator('app.agent.history')] private iterable $historyItems
    ) {
    }

    /**
     * @return array<string> An array of agent names.
     */
    public function getHistoryName(): array
    {
        $names = [];
        foreach ($this->historyItems as $historyItem) {
            $names[] = $historyItem->getAgentNameEXP();
        }

        return $names;
    }

    /**
     * @return iterable<HistoryInterface>
     */
    public function getHistories(): iterable
    {
        return $this->historyItems;
    }

    public function countHistories(): int
    {
        return count(iterator_to_array($this->historyItems, false));
    }
}
