<?php

declare(strict_types=1);

namespace Phprise\Common\Contract;

interface SnakeCaseArrayable
{
    /** @psalm-return array<string, mixed> */
    public function toSnakeCaseArray(): array;
}
