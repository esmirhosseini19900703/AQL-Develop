<?php

namespace App\Service\Parser;

use Symfony\Component\Yaml\Yaml;

class QueryParserService implements ParserInterface
{
    /**
     * @param string $query The query string to parse.
     * @return array<string, mixed> The parsed YAML as an associative array.
     */
    public function parse(string $query): array
    {
        $addOperator = str_replace('#', '- ', $query);
        $addAgent = str_replace('@', ' -  ', $addOperator);

        return Yaml::parse($addAgent);
    }
}
