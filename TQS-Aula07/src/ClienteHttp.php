<?php

declare(strict_types=1);

namespace TQS\Aula07;

interface ClienteHttp
{
    public function get(): Resposta;
}
