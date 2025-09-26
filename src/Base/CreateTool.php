<?php

namespace App\Base;

use App\Service\Agent\Agent;
use App\Service\Agent\AgentInterface;
use App\Service\DTO\PayloadDTO;
use App\Service\OpenAI\OpenAIService;
use App\Service\Writer\SmartWriter;

class CreateTool extends Agent implements AgentInterface
{
    public function __construct(
        private readonly SmartWriter $smartWriter,
        OpenAIService $openAIService,
    ) {
        parent::__construct($openAIService);
    }
    public function getAgentName(): string
    {
        return 'ToolCreator';
    }

    public function getDescription(): string
    {
        return 'ToolCreator is a service to create new tool';
    }

    public function execute(PayloadDTO $prompt): ?string
    {
        $promptString = $prompt->getPrompt();
        $context = '
You are a php Developer here is the example class you need to generate:

<?php

namespace App\Service;

use App\Service\Agent\Agent;
use App\Service\Tool\ToolInterface;
use App\Service\DTO\PayloadDTO;
use GuzzleHttp\Client;

class WebRequestTool extends Agent implements ToolInterface
{
    public function getAgentName(): string
    {
        return “WebRequestTool";
    }

    public function getDescription(): string
    {
        return "This tool makes a request to Web and returns the result.";
    }

    public function execute(PayloadDTO $prompt): ?string
    {
        $url = $prompt->getPrompt();
        $client = new Client();

        try {
            $response = $client->request("GET", $url);
            return $response->getBody()->getContents();
        } catch (\Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }
}


User will put the description you must create an new tool class like this class GoogleRequestTool, create a good name for function getAgentName, than create a short and useful description for getDescription, and create an good logic  for that user request like function execute,
note: in function execute there is an object called (PayloadDTO $prompt) this will include getPrompt witch you can see the usage. For example this WebRequestTool used for fetch a request from from web. also you must only generate php code and don\'t explane anything else at all. also when you create an new tool also that tool must not explain anything only do that job.

User: ' . $promptString;

        $phpCode =  $this->sentMessage($context);
        $this->smartWriter->writeFile($phpCode);
        return $phpCode;
    }
}
