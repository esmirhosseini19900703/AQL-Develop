<?php

declare(strict_types=1);

namespace App\Service\Settings;

use App\Service\Agent\BaseAgentInterface;
use Symfony\Component\DependencyInjection\Attribute\Autoconfigure;

#[Autoconfigure(['app.agent.setting'])]
interface SettingInterface extends BaseAgentInterface
{
    public function getTargetToolName(): string;
}
