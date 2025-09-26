<?php

declare(strict_types=1);

namespace App\Controller\AQL;

use App\Service\Engine\EngineProcessorService;
use App\Service\Parser\QueryParserService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class QueryController extends AbstractController
{
    public function __construct(
        private readonly QueryParserService $queryParserService,
        private readonly EngineProcessorService $engineProcessorService,
    ) {
    }

    #[Route('/aql/query/interface', name: 'aql_query')]
    public function index(Request $request): Response
    {
        return $this->render('aql/query/index.html.twig');
    }

    #[Route('/aql/query/processor', name: 'aql_query_processor', methods: ['POST'])]
    public function query(Request $request): Response
    {
        $queryData = json_decode($request->getContent(), true);

        $query = $queryData['query'] ?? null;

        if (!$query) {
            return $this->json(['status' => 'error']);
        }

        try {
            $parsedQuery = $this->queryParserService->parse($query);
            $this->engineProcessorService->execute($parsedQuery);
        } catch (\Throwable $e) {
            return $this->json(['status' => 'error', 'message' => $e->getMessage()]);
        }

        return $this->json(['status' => 'ok']);
    }
}
