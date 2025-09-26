<?php

declare(strict_types=1);

namespace App\Service\Agent;

use App\Service\DTO\PayloadDTO;
use Symfony\Component\DependencyInjection\Attribute\Autoconfigure;

#[Autoconfigure(['app.agent'])]
interface AgentInterface extends BaseAgentInterface
{
    public function getAgentName(): string;
    public function execute(PayloadDTO $prompt): ?string;
}
