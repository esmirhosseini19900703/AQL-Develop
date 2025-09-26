<?php

namespace App\Service\Function;

use Symfony\Component\DependencyInjection\Attribute\TaggedIterator;

readonly class FunctionProcessor
{
    /**
     * @param iterable<FunctionInterface> $functionItems
     */
    public function __construct(
        #[TaggedIterator('app.aql.function')] private iterable $functionItems
    ) {
    }

    /**
     * @return array<string> An array of agent names.
     */
    public function getFunctionNames(): array
    {
        $names = [];
        foreach ($this->functionItems as $functionItem) {
            $names[] = $functionItem->getFunctionName();
        }

        return $names;
    }

    public function getFunctionByName(string $name): ?FunctionInterface
    {
        if ($this->getFunctions()[$name] !== null)
        {
            return $this->getFunctions()[$name];
        }

        return null;
    }

    public function getFunctions(): array
    {
        $functions = [];

        foreach ($this->functionItems as $functionItem) {
            $functions[$functionItem->getFunctionName()] = $functionItem;
        }

        return $functions;
    }
}
