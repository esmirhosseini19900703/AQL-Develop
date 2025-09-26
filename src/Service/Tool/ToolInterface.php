<?php

namespace App\Service\Tool;

use App\Service\Agent\BaseAgentInterface;
use Symfony\Component\DependencyInjection\Attribute\Autoconfigure;

#[Autoconfigure(['app.agent.tool'])]
interface ToolInterface extends BaseAgentInterface
{
    public function getAgentName(): string;
    public function getAgentStatus(): string;

    public function getDescription(): string;
}
