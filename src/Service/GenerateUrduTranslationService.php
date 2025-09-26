<?php

namespace App\Service;

use App\Service\Function\FunctionInterface;

class GenerateUrduTranslationService implements FunctionInterface
{
    public function getFunctionName(): string
    {
        return 'generate_urdu_translation';
    }

    public function getTools(): array
    {
        return [
                'type' => 'function',
                'function' => [
                    'name' => 'translate',
                    'description' => 'this function work to generate translation for Urdu language',
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'translator' => [
                                'type' => 'string',
                                'description' => 'english words or sentences'
                            ],
                            'htmlPrompt' => [
                                'type' => 'string',
                                'description' => 'html prompt instruction for create html file'
                            ]
                        ],
                        'required' => ['translator', 'htmlPrompt'],
                        'additionalProperties' => false
                    ]
                ]
            ];
    }

    public function translate(string $translator, string $htmlPrompt)
    {
        return "
#trans:
  #with:
    @Urdu Translator: $translator
  #pipe:
    #with:
      @HTML and CSS Generator: $htmlPrompt  to show this urdu text
  #pipe:
    #with:
      @FileWriteTool: create an html file and named translation.html
";
    }
}
