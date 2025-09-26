<?php

namespace App\Service\OpenAI;

use App\Service\Function\FunctionProcessor;
use OpenAI;
use OpenAI\Responses\Chat\CreateResponse;

class OpenAIService
{
    private const int DEFAULT_INDEX = 0;

    public function __construct(
        private readonly FunctionProcessor $functionProcessor,
    ) {
    }

    public function sendMessage(string $message): ?string
    {
        $openAIKey = $_ENV['OPEN_AI'];
        $client = \OpenAI::client($openAIKey);
        $result = $client->chat()->create([
            'model' => 'gpt-4o-mini',
            'messages' => [
                ['role' => 'user', 'content' => $message],
            ],
        ]);

        return $result->choices[self::DEFAULT_INDEX]->message->content;
    }

    /**
     * Get a response from OpenAI while maintaining chat history.
     *
     * @param array<int, array<string, string>> $chatHistory The conversation history.
     * @param string $userMessage The user's input message.
     * @return array<int, array<string, string>> The updated chat history including the assistant's response.
     */
    public function getChatResponse(array $chatHistory, string $userMessage, array $tools): array
    {
        $openAIKey = $_ENV['OPEN_AI'];
        $client = \OpenAI::client($openAIKey);
        $toolsWithoutNames = array_values($tools);
        $chatHistory[] = ['role' => 'user', 'content' => $userMessage];
        try {
            if ($toolsWithoutNames !== []) {
                $response = $client->chat()->create([
                    'model' => 'gpt-4o-mini',
                    'messages' => $chatHistory,
                    'tools' => $toolsWithoutNames,
                ]);
            } else {
                $response = $client->chat()->create([
                    'model' => 'gpt-4o-mini',
                    'messages' => $chatHistory,
                ]);
            }
            $queries = [];
            if ($this->isFunction($response)) {
                foreach ($response->choices[self::DEFAULT_INDEX]->message->toolCalls as $toolCall) {
                    $functionName = $toolCall->function->name;
                    $arguments = json_decode($toolCall->function->arguments, true);
                    foreach ($this->functionProcessor->getFunctions() as $functionProcessor) {
                        try {
                            $queries[] = call_user_func_array([$functionProcessor, $functionName], $arguments);
                        } catch (\Throwable $e) {
                            continue;
                        }
                    }
                }
                $aiResponse = 'function called';
            } else {
                $aiResponse = $response->choices[self::DEFAULT_INDEX]->message->content ?? null;
            }

            if ($aiResponse) {
                $chatHistory[] = ['role' => 'assistant', 'content' => $aiResponse, 'queries' => $queries];
            }

            return $chatHistory;
        } catch (\Exception $e) {
            return $chatHistory;
        }
    }

    private function isFunction(CreateResponse $response): bool
    {
        return !($response->choices[self::DEFAULT_INDEX]->message->content !== null);
    }

    /**
     * @param string $message The user message to send.
     * @param array<int, array<string, mixed>> $tools The tools configuration array.
     * @return string|null The response content from OpenAI.
     */
    public function sendMessageWithFunction(string $message, array $tools): ?string
    {
        $openAIKey = $_ENV['OPEN_AI'];
        $client = \OpenAI::client($openAIKey);
        $result = $client->chat()->create([
            'model' => 'gpt-4o-mini',
            'messages' => [
                ['role' => 'user', 'content' => $message],
            ],
            'tools' => $tools,
        ]);

        return $result->choices[self::DEFAULT_INDEX]->message->content;
    }
}
