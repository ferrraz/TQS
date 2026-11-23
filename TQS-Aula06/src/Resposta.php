<?php

declare(strict_types=1);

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
