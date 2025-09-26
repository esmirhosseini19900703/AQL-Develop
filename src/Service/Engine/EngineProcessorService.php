<?php

namespace App\Service\Engine;

use App\Service\Agent\AgentInterface;
use App\Service\Agent\AgentProcessor;
use App\Service\DTO\PayloadDTO;
use App\Service\Function\FunctionToolService;
use App\Service\Settings\SettingInterface;
use App\Service\Settings\SettingProcessor;
use App\Service\Writer\SmartWriter;

readonly class EngineProcessorService
{
    public function __construct(
        private AgentProcessor $agentProcessor,
        private SettingProcessor $settingProcessor,
        private FunctionToolService $functionToolService,
        private readonly SmartWriter $smartWriter,
    ) {
    }

    /**
     * @param array<string, mixed> $data The parsed YAML as an associative array.
     */
    public function execute(array $data): void
    {
        foreach ($data as $item) {
            $this->fetchWith($item);
            $this->fetchTransActions($item);
        }
    }

    public function executeFunction(PayloadDTO $data): void
    {
        $tools = $this->functionToolService->getTools($data);
        $function = $this->functionToolService->getFunction($data);
        $payloadDto = new PayloadDTO(
            $tools.' --- '. $function,
            $data->getPayload(),
            $data->getSettings()
        );
        $class = $this->functionToolService->getClass($payloadDto);
        $this->smartWriter->writeFile($class);
    }

    /**
     * @param array<string, mixed> $data The parsed YAML as an associative array.
     */
    private function fetchTransActions(array $data): void
    {
        if (isset($data['trans'])) {
            $payload = [];
            foreach ($data['trans'] as $trans) {
                $payload[] = $this->fetchWith($trans);
            }
            $payload = $this->flattenArray($payload);
            $pipePayload =  $payload;
            foreach ($data['trans'] as $trans) {
                if (isset($trans['pipe'])) {
                    $pipePayload = $this->flattenArray(
                        $this->fetchWith($trans['pipe'][0], implode('|', $pipePayload))
                    );
                }
            }
        }
    }

    /**
     * @param array<int|string, mixed>|null $array The potentially nested array to flatten.
     * @return array<int, mixed> The flattened array.
     */
    private function flattenArray(?array $array): array
    {
        $result = [];

        foreach ($array ?? [] as $item) {
            if (is_array($item)) {
                if (!empty($item)) {
                    $result = array_merge($result, $this->flattenArray($item));
                }
            } else {
                $result[] = $item;
            }
        }

        return $result;
    }

    /**
     * @param array<string, mixed> $data The parsed YAML as an associative array.
     * @return array<int, mixed> The executed array.
     */
    private function fetchWith(array $data, ?string $payload = null): array
    {
        $output = [];
        if (isset($data['with'])) {
            $output[] = $this->agentFinder($data['with'], $payload);
        }

        return array_filter($output, fn ($item) => $item !== []);
    }

    /**
     * @param array<string, mixed> $data an associative array.
     * @return array<int, mixed> The executed array.
     */
    private function agentFinder(array $data, ?string $payload = null): array
    {
        $agentOutput = [];

        foreach ($data as $elements) {
            /**
             * @var AgentInterface $agent
             */
            foreach ($this->agentProcessor->getAgents() as $agent) {
                if (isset($elements[$agent->getAgentName()])) {
                    $agentOutput[] = $agent->execute(new PayloadDTO(
                        prompt: $elements[$agent->getAgentName()],
                        payload: $payload,
                        settings: $this->matchAgentSettings($agent),
                    ));
                }
            }
        }

        return $agentOutput;
    }

    /**
     * @return list<SettingInterface> The executed array.
    */
    private function matchAgentSettings(AgentInterface $agent): array
    {
        $settings = $this->settingProcessor->getSettings();
        $matchedSettings = [];
        foreach ($settings as $setting) {
            if ($agent->getAgentName() === $setting->getTargetToolName()) {
                $matchedSettings[] = $setting;
            }
        }

        return $matchedSettings;
    }
}
