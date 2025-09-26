<?php

namespace App\Service\Tool;

use Symfony\Component\DependencyInjection\Attribute\TaggedIterator;

readonly class ToolProcessor
{
    /**
     * @param iterable<ToolInterface> $agents
     */
    public function __construct(
        #[TaggedIterator('app.agent.tool')] private iterable $agents
    ) {
    }

    /**
     * @return array<string> An array of agent names.
     */
    public function getAgentsName(): array
    {
        $names = [];
        /**
         * @var ToolInterface $agent
         */
        foreach ($this->agents as $agent) {
            $names[] = $agent->getAgentNameEXP();
        }

        return $names;
    }

    /**
     * @return iterable<ToolInterface>
     */
    public function getAgents(): iterable
    {
        return $this->agents;
    }

    public function countAgents(): int
    {
        return count(iterator_to_array($this->agents, false));
    }
}
