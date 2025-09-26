<?php

namespace App\Controller\AQL;

use App\Service\Tool\ToolProcessor;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ToolController extends AbstractController
{
    public function __construct(
        private readonly ToolProcessor $toolProcessor,
    ) {
    }

    #[Route('/aql/agent/tools', name: 'aql_agent_tools')]
    public function index(): Response
    {
        return $this->render(
            'aql/tools/index.html.twig',
            [
                'agents' => $this->toolProcessor->getAgents(),
            ]
        );
    }

    #[Route('/aql/agent/tools/names', name: 'aql_agent_tools_names')]
    public function getNames(): Response
    {
        return $this->json($this->toolProcessor->getAgentsName());
    }
}
