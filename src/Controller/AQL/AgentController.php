<?php

declare(strict_types=1);

namespace App\Controller\AQL;

use App\Service\Agent\AgentProcessor;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AgentController extends AbstractController
{
    public function __construct(
        private readonly AgentProcessor $agentProcessor,
    ) {
    }

    #[Route('/aql/agent', name: 'aql_agent')]
    public function index(): Response
    {
        return $this->render(
            'aql/agents/index.html.twig',
            [
                'agents' => $this->agentProcessor->getAgents(),
            ]
        );
    }

    #[Route('/aql/agent/names', name: 'aql_agent_names')]
    public function getNames(): Response
    {
        return $this->json($this->agentProcessor->getAgentsName());
    }
}
