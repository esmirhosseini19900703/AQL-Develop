<?php

namespace App\Service\Function;

use App\Service\DTO\PayloadDTO;

readonly class FunctionToolService extends BaseFunction
{
    public function getDescription(): string
    {
        return "This agent parses strings to create function calls for ChatGPT.";
    }

    public function getTools(PayloadDTO $prompt): ?string
    {
        $promptString = $prompt->getPrompt();
        $context = '
You are a PHP developer and you/’r role is write a code for function calling for chat GPT like this example:

$tools = [
[
\'type\' => \'function\',
\'function\' => [
\'name\' => \'get_weather\',
\'parameters\' => [
\'type\' => \'object\',
\'properties\' => [
\'location\' => [\'type\' => \'string\']
]
]
]
]
];

You will see the string query from user, based of this string create php chat GPT function calling, here is an example of that query string:

\"
#trans:
#with:
@Persian Translator: $param the name of parameter is translator, it is String and Require
#pipe:
#with:
@HTML and CSS Generator: create an page to show my translated messages
#pipe:
#with:
@FileWriteTool: create an html file with name translation
#fun: the name of function is Persian translator, description Generate translation based on the user\'s input
\"

As you can see in this string when you see $param, it means you need to create parameter for function with that description.
You find function information\'s from #fun, for example what is the function name, and what is the description and so an.

You must create function like this:
$tools = [
    [
        \'type\' => \'function\',
        \'function\' => [
            \'name\' => \'persian_translator\',
            \"description\" => \"Generate translation based on the user\'s input\",
            \'parameters\' => [
                \'type\' => \'object\',
                \'properties\' => [
                    \'translator\' => [
                    \'type\' => \'string\',
                    \'description\' => \'getting the english message\'
                    ]
                ],
                \"required\" => [\"translator\"],
                \"additionalProperties\" => false
            ]
        ]
    ]
];


Note: you only must write php code and don\’t explain anything else, you only need to create one function.

User:
        ' .
            $promptString;

        return $this->sentMessage($context);
    }

    public function getFunction(PayloadDTO $prompt): ?string
    {
        $promptString = $prompt->getPrompt();
        $context = '
You are a PHP developer and you/’r role is write a function code,
You will see the string query from user, based of this string create php function calling, here is an example of that query string:

\"
#trans:
#with:
@Persian Translator: $param the name of parameter is translator, it is String and Require
#pipe:
#with:
@HTML and CSS Generator: create an page to show my translated messages
#pipe:
#with:
@FileWriteTool: create an html file with name translation
#fun: the name of function is Persian translator, description Generate translation based on the user\'s input
\"

As you can see in this string when you see $param, it means you need to create parameter for function with that description.
You find function information\'s from #fun, for example what is the function name, and what is the description and so an.

You must create function like this:

public function persianTranslator(string $translator)
{
	return \”
#trans:
  #with:
    @Persian Translator: $translator
  #pipe:
    #with:
      @HTML and CSS Generator: create an page to show my translated messages
  #pipe:
    #with:
      @FileWriteTool: create an html file with name translation
\”;
}


Note: you only must write php code and don\’t explain anything else, you only need to create one function.

User:
        ' .
            $promptString;

        return $this->sentMessage($context);
    }

    public function getClass(PayloadDTO $prompt): ?string
    {
        $promptString = $prompt->getPrompt();
        $context = '
        you are a php code generator and you must generate an class like this example:

<?php

namespace App\Service;

use App\Service\Function\FunctionInterface;

class AmirFunctionFunction implements FunctionInterface
{
    public function getFunctionName(): string
    {
        return \'amir\';
    }

    public function getTools(): array
    {
        return [
                \'type\' => \'function\',
                \'function\' => [
                    \'name\' => \'amir\',
                    \'description\' => \'This function works to generate translation for Urdu language\',
                    \'parameters\' => [
                        \'type\' => \'object\',
                        \'properties\' => [
                            \'this_field\' => [
                                \'type\' => \'string\',
                                \'description\' => \'This field is required, string and must be about English words only\'
                            ]
                        ],
                        \'required\' => [\'this_field\'],
                        \'additionalProperties\' => false
                    ]
                ]
            ];
    }

    public function amir(string $this_field): string
    {
        $prompt = "
#trans:
  #with:
    @Urdu Translator: $this_field
  #pipe:
    #with:
      @HTML and CSS Generator: generate single page bootstrap
  #pipe:
    #with:
      @FileWriteTool: create an html file and named amir.html
";
        return \'test\';
    }
}


user will send you $tools you must put it in getTools function and user also will send you php function wich you need to write in that function class, also you must genere an good name for getFunctionName function

Note: you only must write php code and don\’t explain anything else.

here is the user info:

' . $promptString;

        return $this->sentMessage($context);
    }
}
