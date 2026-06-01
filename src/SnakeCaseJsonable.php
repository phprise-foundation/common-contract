<?php

declare(strict_types=1);

namespace Phprise\Common\Contract;

interface SnakeCaseJsonable
{
    public function toSnakeCaseJson(): string;
}
