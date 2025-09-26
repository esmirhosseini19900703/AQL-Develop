<?php

namespace App\Service\Parser;

interface ParserInterface
{
    /**
     * @param string $query The query string to parse.
     * @return array<string, mixed> The parsed YAML as an associative array.
     */
    public function parse(string $query): array;
}
