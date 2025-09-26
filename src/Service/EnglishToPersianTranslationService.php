<?php

namespace App\Service;

use App\Service\Function\FunctionInterface;

class EnglishToPersianTranslationService implements FunctionInterface
{
    public function getFunctionName(): string
    {
        return 'english_to_persian_translation';
    }

    public function getTools(): array
    {
        return [
                'type' => 'function',
                'function' => [
                    'name' => 'englishToPersianTranslator',
                    'description' => "Generate translation based on the user's input",
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'translator' => [
                                'type' => 'string',
                                'description' => 'english words or sentences'
                            ]
                        ],
                        'required' => ['translator'],
                        'additionalProperties' => false
                    ]
                ]
            ];
    }

    public function englishToPersianTranslator(string $translator): string
    {
        return "
#trans:
  #with:
    @English to Persian Translator: $translator
  #pipe:
    #with:
      @HTML and CSS Generator: with html and css and boot strap witch very good and nice design create page to show this persian text
  #pipe:
    #with:
      @FileWriteTool: create an file names persian.html for html web site
";
    }
}
