<?php

declare(strict_types=1);

namespace Phprise\Common\Contract;

interface TemplateFormattable
{
    /**
     * @param array<string>|string $queries
     * @param array<string> $aliases
     */
    public function format(
        array|string $queries,
        array $aliases = [],
        string $separator = PHP_EOL,
        string $marker = ':'
    ): string;
}
