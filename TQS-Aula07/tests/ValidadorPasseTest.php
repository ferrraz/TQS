<?php

declare(strict_types=1);

namespace TQS\Aula07\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use TQS\Aula07\ValidadorPasse;

/**
 * Exercicio P5.3  ·  Ciclo TDD  ·  Validador de palavra-passe
 *
 * Aqui vais trabalhar ao contrario do habitual: escreves o TESTE PRIMEIRO,
 * ve-lo falhar (vermelho), depois escreves o codigo para ele passar (verde).
 *
 * Uma palavra-passe e valida quando cumpre, ao mesmo tempo:
 *   1. tem no minimo 8 caracteres;
 *   2. tem pelo menos uma letra maiuscula;
 *   3. tem pelo menos um digito.
 *
 * Como fazer, um requisito de cada vez:
 *   a) Escreve UM teste para o requisito 1 (ex.: 'Ab1' deve ser invalida).
 *   b) Corre o php phpunit e confirma que FALHA (ainda nao ha codigo).
 *   c) Cria a classe ValidadorPasse com o metodo valida() e faz o teste passar.
 *   d) So depois avanca para o requisito 2, e por fim o requisito 3.
 *
 * Confirma sempre a conta a mao antes de escrever o resultado esperado.
 */
#[Group('validacao')]
class ValidadorPasseTest extends TestCase
{
    private ValidadorPasse $validador;

    protected function setUp(): void
    {
        $this->validador = new ValidadorPasse();
    }

    #[DataProvider('casosPasseInvalida')]
    public function testPasseInvalida(string $passe): void
    {
        $this->assertFalse($this->validador->valida($passe));
    }

    public static function casosPasseInvalida(): array
    {
        return [
            'abaixo do limite de caracteres' => ['Ab1'],
            'sem letra maiuscula' => ['abcd1234'],
            'sem digitos' => ['aBcdeFgh'],
        ];
    }

    public function testPasseValidaEhAceite(): void
    {
        $this->assertTrue($this->validador->valida('Abcdef12'));
    }
}
