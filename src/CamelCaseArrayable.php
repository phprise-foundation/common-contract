<?php

declare(strict_types=1);

namespace Phprise\Common\Contract;

interface CamelCaseArrayable
{
    /** @psalm-return array<string, mixed> */
    public function toCamelCaseArray(): array;
}
