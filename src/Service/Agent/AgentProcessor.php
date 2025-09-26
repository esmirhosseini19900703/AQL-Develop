<?php

namespace App\Service\Agent;

use App\Service\OpenAI\OpenAIService;
use Symfony\Component\DependencyInjection\Attribute\TaggedIterator;

readonly class AgentProcessor
{
    /**
     * @param iterable<AgentInterface> $agents
     */
    public function __construct(
        #[TaggedIterator('app.agent')] private iterable $agents,
        private OpenAIService $openAIService
    ) {
    }

    public function sendMessage(string $message): ?string
    {
        return $this->openAIService->sendMessage($message);
    }

    /**
     * @return array<string> An array of agent names.
     */
    public function getAgentsName(): array
    {
        $names = [];
        foreach ($this->agents as $agent) {
            $names[] = $agent->getAgentNameEXP();
        }

        return $names;
    }

    /**
     * @return iterable<AgentInterface>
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
