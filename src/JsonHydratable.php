<?php

declare(strict_types=1);

namespace Phprise\Common\Contract;

use JsonException;
use InvalidArgumentException;

interface JsonHydratable
{
    /**
     * Instancia a classe a partir de uma string JSON válida.
     *
     * @param string $jsonString
     * @return static
     * @throws JsonException Se o JSON for sintaticamente inválido.
     * @throws InvalidArgumentException Se os dados do JSON não forem os esperados pela classe.
     */
    public static function fromJson(string $jsonString): static;
}
