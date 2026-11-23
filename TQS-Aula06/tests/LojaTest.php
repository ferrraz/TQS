<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/Loja.php';

final class LojaTest extends TestCase
{
    public function testCambioComRespostaValida(): void
    {
        $http = $this->createStub(ClienteHttp::class);
        $http->method('get')->willReturn(new Resposta('{"valor": 1.10}'));
        $loja = new Loja($http);

        $this->assertSame(110.0, $loja->precoComCambio(100));
    }

    public function testErroHttpEhTratado(): void
    {
        $erroHttp = new RuntimeException('HTTP 503');
        $http = $this->createStub(ClienteHttp::class);
        $http->method('get')->willThrowException($erroHttp);
        $loja = new Loja($http);

        try {
            $loja->precoComCambio(100);
            self::fail('Era esperada uma exceção para a falha HTTP.');
        } catch (RuntimeException $erro) {
            $this->assertSame('Não foi possível obter a taxa de câmbio.', $erro->getMessage());
            $this->assertSame($erroHttp, $erro->getPrevious());
        }
    }

    public function testRespostaSemValorLancaExcecao(): void
    {
        $http = $this->createStub(ClienteHttp::class);
        $http->method('get')->willReturn(new Resposta('{"outra_chave": 1.10}'));
        $loja = new Loja($http);

        $this->expectException(UnexpectedValueException::class);
        $loja->precoComCambio(100);
    }
}
