<?php

namespace App\Service\Function;

use Symfony\Component\DependencyInjection\Attribute\Autoconfigure;

#[Autoconfigure(['app.aql.function'])]
interface FunctionInterface
{
    public function getFunctionName(): string;
    public function getTools(): array;
}
