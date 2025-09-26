<?php

namespace App\Service\Writer;

use App\Service\OpenAI\OpenAIService;
use Symfony\Component\Filesystem\Filesystem;

class SmartWriter
{
    private string $projectDir;

    public function __construct(string $projectDir, protected readonly OpenAIService $openAIService,)
    {
        $this->projectDir = $projectDir;
    }

    public function writeFile(string $context): void
    {
        $context = str_replace("```php", '', $context);
        $context = str_replace("```", '', $context);
        $filesystem = new Filesystem();
        $prompt = '
        based of this content you must generate php file name and only print php file name:
        content "' . $context . '"
        ';
        $phpFileName = $this->openAIService->sendMessage($prompt);
        $filePath = $this->projectDir . '/src/Service/' . $phpFileName;
        $content = $context;

        $filesystem->mkdir(dirname($filePath));

        $filesystem->dumpFile($filePath, $content);
    }
}
