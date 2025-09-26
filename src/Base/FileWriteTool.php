<?php

namespace App\Base;

use App\Service\Agent\Agent;
use App\Service\Agent\AgentInterface;
use App\Service\DTO\PayloadDTO;
use App\Service\OpenAI\OpenAIService;
use App\Service\Tool\ToolInterface;

class FileWriteTool extends Agent implements ToolInterface, AgentInterface
{
    public function getAgentName(): string
    {
        return "FileWriteTool";
    }

    public function getDescription(): string
    {
        return "This tool writes the provided content to a specified text file.";
    }

    public function execute(PayloadDTO $prompt): ?string
    {
        if (!$prompt->getSettings()) {
            return null;
        }

        $path = '/';
        foreach ($prompt->getSettings() as $tool) {
            if ($tool instanceof FileWriterSetting) {
                $path = $tool->getFilePath();
            }
        }

        $content = $prompt->getPrompt();
        $payload = $prompt->getPayload();

        $prompt = '
        based of this content you must generate file name with file extension only print file name and file extension:
        content "' . $content . '"
        ';

        $filePath = $path . $this->openAIService->sendMessage($prompt);
        $fileContent = $payload;

        if (file_put_contents($filePath, $fileContent) === false) {
            return "Error: Unable to write to the file.";
        }

        return "File written successfully.";
    }
}
