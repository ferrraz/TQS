<?php

declare(strict_types=1);

namespace TQS\Aula07;

final class Resposta
{
    public function __construct(private string $corpo)
    {
    }

    public function corpo(): string
    {
        return $this->corpo;
    }
}
