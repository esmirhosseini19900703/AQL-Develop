<?php

declare(strict_types=1);

namespace App\Controller\AQL;

use App\Service\DTO\PayloadDTO;
use App\Service\Engine\EngineProcessorService;
use App\Service\Function\FunctionProcessor;
use App\Service\Parser\QueryParserService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class FunctionController extends AbstractController
{
    public function __construct(
        private readonly QueryParserService $queryParserService,
        private readonly EngineProcessorService $engineProcessorService,
        private readonly FunctionProcessor $functionProcessor,
    ) {
    }

    #[Route('/functions', name: 'aql_function_list')]
    public function indexFunctions(Request $request): Response
    {
        return $this->render('aql/function/index.html.twig', [
            'functions' => $this->functionProcessor->getFunctionNames()
        ]);
    }

    #[Route('/functions/json', name: 'aql_function_list_json')]
    public function getFunction(): JsonResponse
    {
        return new JsonResponse(['functions' => $this->functionProcessor->getFunctionNames()]);
    }

    #[Route('/aql/function/processor', name: 'aql_function_index')]
    public function index(Request $request): Response
    {
        $queryData = json_decode($request->getContent(), true);
        $query = $queryData['query'] ?? null;

        if (!$query) {
            return $this->json(['status' => 'error']);
        }

        $parsedQuery = $this->queryParserService->parse($query);
        $payloadDTO = new PayloadDTO($query, null, $parsedQuery);
        $this->engineProcessorService->executeFunction($payloadDTO);

        return $this->json(['status' => 'ok']);
    }
}
