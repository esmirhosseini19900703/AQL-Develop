<?php

namespace App\Base;

use App\Service\Agent\Agent;
use App\Service\Agent\AgentInterface;
use App\Service\DTO\PayloadDTO;
use App\Service\OpenAI\OpenAIService;
use App\Service\Writer\SmartWriter;

class CreateAgent extends Agent implements AgentInterface
{
    public function __construct(
        private readonly SmartWriter $smartWriter,
        OpenAIService $openAIService,
    ) {
        parent::__construct($openAIService);
    }
    public function getAgentName(): string
    {
        return 'CreateAgent';
    }

    public function getDescription(): string
    {
        return 'CreateAgent is a service to create new agent';
    }

    public function execute(PayloadDTO $prompt): ?string
    {
        $promptString = $prompt->getPrompt();
        $context = '
You are a php Developer here is the example class you need to generate:

<?php

namespace App\Service;

use App\Service\Agent\Agent;
use App\Service\Agent\AgentInterface;
use App\Service\DTO\PayloadDTO;

class TranslatorAgent extends Agent implements AgentInterface
{
    public function getAgentName(): string
    {
        return "Translator";
    }

    public function getDescription(): string
    {
        return "this agent is a translator";
    }

    public function execute(PayloadDTO $prompt): ?string
    {
        $promptString = $prompt->getPrompt();
	$payload = $prompt->getPayload();
        $context = "
        Translate this content to Persian
        You must only return the translated content in Persian and don\'t generate any new content:
        User content :$prompt
        ";

        return $this->sentMessage($context);
    }
}
User will put the description you must create an new agent like this class TranslatorAgent, create a good name for function getAgentName, than create a short and useful description for getDescription, and create an good prompt for that user request like function execute,
note: in function execute there is an object called (PayloadDTO $prompt) this will include getPrompt witch you can see the usage. For example this TranslatorAgent generate to translate the English content into Persian language. also you must only generate php code and don\'t explane anything else at all. also when you create an new agent also that agent must not explain anything only do that job.

User: ' . $promptString;

        $phpCode =  $this->sentMessage($context);
        $this->smartWriter->writeFile($phpCode);
        return $phpCode;
    }
}
