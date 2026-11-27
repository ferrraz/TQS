<?php

declare(strict_types=1);

namespace TQS\Aula07;

use InvalidArgumentException;

/**
 * Carrinho de compras simples.
 *
 * Guarda artigos (nome, preço, quantidade) e calcula o total a pagar.
 * E a classe usada nos exercicios P5.1 (primeiros testes) e P5.2 (excecoes).
 */
class Carrinho
{
    /** @var array<int, array{nome: string, preco: int|float, qt: int}> */
    private array $itens = [];

    /**
     * Adiciona um artigo ao carrinho.
     *
     * Regras:
     *  - o preço não pode ser negativo;
     *  - a quantidade tem de estar entre 1 e 20 (inclusive).
     *
     * @throws InvalidArgumentException se o preco ou a quantidade forem invalidos.
     */
    public function adicionar(string $nome, int|float $preco, int $qt): void
    {
        if ($preco < 0) {
            throw new InvalidArgumentException('O preço não pode ser negativo.');
        }
        if ($qt < 1 || $qt > 20) {
            throw new InvalidArgumentException('A quantidade tem de estar entre 1 e 20.');
        }

        $this->itens[] = ['nome' => $nome, 'preco' => $preco, 'qt' => $qt];
    }

    /**
     * Devolve o total a pagar: para cada artigo, preço vezes quantidade.
     */
    public function total(): int|float
    {
        $total = 0;
        foreach ($this->itens as $item) {
            $total += $item['preco'] * $item['qt'];
        }
        return $total;
    }

    /**
     * Devolve o numero de artigos (linhas) no carrinho.
     */
    public function numeroDeArtigos(): int
    {
        return array_sum(array_column($this->itens, 'qt'));
    }

    /**
     * Devolve os artigos guardados no carrinho.
     *
     * @return array<int, array{nome: string, preco: int|float, qt: int}>
     */
    public function itens(): array
    {
        return $this->itens;
    }

    /**
     * Indica se o carrinho esta vazio.
     */
    public function vazio(): bool
    {
        return $this->itens === [];
    }
}
