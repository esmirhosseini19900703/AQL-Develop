<?php

namespace App\Base;

use App\Service\Agent\Agent;
use App\Service\Agent\AgentInterface;
use App\Service\DTO\PayloadDTO;
use App\Service\OpenAI\OpenAIService;
use App\Service\Writer\SmartWriter;

class CreateSettings extends Agent implements AgentInterface
{
    public function __construct(
        private readonly SmartWriter $smartWriter,
        OpenAIService $openAIService,
    ) {
        parent::__construct($openAIService);
    }
    public function getAgentName(): string
    {
        return 'CreateSettings';
    }

    public function getDescription(): string
    {
        return 'CreateSettings is a service to create new agent';
    }

    public function execute(PayloadDTO $prompt): ?string
    {
        $promptString = $prompt->getPrompt();
        $context = '
You are a php Developer here is the example class you need to generate:

<?php

namespace App\Service;

use App\Service\Agent\Agent;
use App\Service\Settings\SettingInterface;

class PersonSetting extends Agent implements SettingInterface
{
public function getAgentName(): string
{
return "Person Settings";
}

public function getDescription(): string
{
return "Person Settings Description";
}

public function getParameters(): ?array
{
return [
"name" => "amir",
"family" => "baghdadi",
];
}
}

User will put the description you must create an new setting like this class PersonSetting, create a good name for function getAgentName, than create a short and useful description for getDescription, and create a array for that user request like function execute,
note: in function execute you must put user fields setting as array. For example this PersonSetting generate to return person parameter. also you must only generate php code and don\'t explane anything else at all. also when you create an new setting.

User:' . $promptString;

        $phpCode =  $this->sentMessage($context);
        $this->smartWriter->writeFile($phpCode);
        return $phpCode;
    }
}
