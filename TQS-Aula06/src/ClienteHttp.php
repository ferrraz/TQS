<?php

declare(strict_types=1);

interface ClienteHttp
{
    public function get(): Resposta;
}
