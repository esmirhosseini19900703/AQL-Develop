<?php

namespace App\Base;

use App\Service\Agent\Agent;
use App\Service\OpenAI\OpenAIService;
use App\Service\Settings\SettingInterface;

class FileWriterSetting extends Agent implements SettingInterface
{
    public function __construct(
        private readonly string $projectDir,
        OpenAIService $openAIService
    ) {
        parent::__construct($openAIService);
    }

    public function getAgentName(): string
    {
        return "File Writer Settings";
    }

    public function getTargetToolName(): string
    {
        return "FileWriteTool";
    }

    public function getDescription(): string
    {
        return "Settings for configuring a file writer.";
    }

    /**
     * @return array<string, string|null>
     */
    public function getParameters(): array
    {
        return [
            "filePath" => $this->getFilePath(),
        ];
    }

    /**
     * @return string
     */
    public function getFilePath(): string
    {
        return $this->projectDir . '/src/Service/';
    }
}
