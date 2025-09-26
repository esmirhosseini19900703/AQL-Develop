<?php

namespace App\Service\Histories;

use App\Service\Agent\BaseAgentInterface;
use Symfony\Component\DependencyInjection\Attribute\Autoconfigure;

#[Autoconfigure(['app.agent.history'])]
interface HistoryInterface extends BaseAgentInterface
{
}
