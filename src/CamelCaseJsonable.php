<?php

declare(strict_types=1);

namespace Phprise\Common\Contract;

interface CamelCaseJsonable
{
    public function toCamelCaseJson(): string;
}
