<?php

declare(strict_types=1);

namespace Phprise\Common\Contract;

use InvalidArgumentException;

interface ArrayHydratable
{
    /**
     * Instancia a classe a partir de um array de dados.
     *
     * @param array<string, mixed> $data
     * @return static
     * @throws InvalidArgumentException Se faltarem chaves obrigatórias ou os tipos forem inválidos.
     */
    public static function fromArray(array $data): static;
}
