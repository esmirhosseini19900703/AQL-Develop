<?php

declare(strict_types=1);

namespace App\Controller;

use App\Base\CreateTool;
use App\Service\DTO\PayloadDTO;
use App\Service\OpenAI\OpenAIService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    public function __construct(
        private readonly CreateTool $createAgent,
        private readonly OpenAiService $openAiService,
    ) {
    }

    #[Route('/home')]
    public function index(): Response
    {
//        $payload = new PayloadDTO("create an tool to send an email by symfony mailer", null, []);
//        $this->createAgent->execute($payload);
//        $tools = [
//            [
//                'type' => 'function',
//                'function' => [
//                    'name' => 'get_weather',
//                    'parameters' => [
//                        'type' => 'object',
//                        'properties' => [
//                            'location' => ['type' => 'string']
//                        ]
//                    ]
//                ]
//            ]
//        ];

        $tools = [
            [
                'type' => 'function',
                'function' => [
                    'name' => 'persian_translator',
                    "description" => "Generate translation based on the user's input",
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'translator' => ['type' => 'string']
                        ],
                        "required" => ["translator"],
                        "additionalProperties" => false
                    ]
                ]
            ]
        ];

        $test = $this->openAiService->sendMessageWithFunction("What's the weather like in Paris today?", $tools);
        dd($test);
        return $this->render('home/index.html.twig');
    }
}
