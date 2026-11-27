<?php

declare(strict_types=1);

namespace TQS\Aula07;

use Exception;
use RuntimeException;
use UnexpectedValueException;

final class Loja
{
    public function __construct(private ClienteHttp $http)
    {
    }

    public function precoComCambio(float $preco): float
    {
        try {
            $resposta = $this->http->get();
        } catch (Exception $erro) {
            throw new RuntimeException('Não foi possível obter a taxa de câmbio.', 0, $erro);
        }

        $dados = json_decode($resposta->corpo(), true);
        if (!is_array($dados) || !isset($dados['valor']) || !is_numeric($dados['valor'])) {
            throw new UnexpectedValueException('A resposta da API não contém um valor de câmbio válido.');
        }

        return round($preco * (float) $dados['valor'], 2);
    }
}
