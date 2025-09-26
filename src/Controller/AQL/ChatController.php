<?php

declare(strict_types=1);

namespace App\Controller\AQL;

use App\Service\Engine\EngineProcessorService;
use App\Service\Function\FunctionInterface;
use App\Service\Function\FunctionProcessor;
use App\Service\OpenAI\OpenAIService;
use App\Service\Parser\QueryParserService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;

class ChatController extends AbstractController
{
    #[Route('/aql/chat/interface', name: 'aql_chat')]
    public function index(): Response
    {
        return $this->render('aql/chat/index.html.twig');
    }

    #[Route('/aql/chat/processor', name: 'aql_chat_processor', methods: ['POST'])]
    public function chat(
        Request $request,
        OpenAIService $openAIService,
        FunctionProcessor $functionProcessor,
        EngineProcessorService $engineProcessorService,
        QueryParserService $queryParserService
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (empty($data['query']) || !isset($data['history'])) {
            return new JsonResponse(['status' => 'error', 'message' => 'Invalid input.'], 400);
        }

        $query = $data['query'];
        $chatHistory = $data['history'];
        $selectedTools = $data['tools'];

        /**
         * @var list<FunctionInterface> $functions
         */
        $functions = [];
        if (!empty($selectedTools)) {
            foreach ($selectedTools as $tool) {
                $functions[] = $functionProcessor->getFunctionByName($tool);
            }
        }

        /**
         * @var list<array> $tools
         */
        $tools = [];
        foreach ($functions as $function) {
            $tools[$function->getFunctionName()] = $function->getTools();
        }

        $updatedHistory = $openAIService->getChatResponse($chatHistory, $query, $tools);
        $endResponse = end($updatedHistory);

        if ($endResponse['queries'] !== []) {
            foreach ($endResponse['queries'] as $query) {
                $parser = $queryParserService->parse($query);
                $engineProcessorService->execute($parser);
            }
        }

        return new JsonResponse(['status' => 'ok', 'history' => $updatedHistory]);
    }
}
