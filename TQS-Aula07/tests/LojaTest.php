<?php

declare(strict_types=1);

namespace TQS\Aula07\Tests;

use RuntimeException;
use UnexpectedValueException;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use TQS\Aula07\ClienteHttp;
use TQS\Aula07\Loja;
use TQS\Aula07\Resposta;

#[Group('loja')]
final class LojaTest extends TestCase
{
    private ClienteHttp $http;

    private Loja $loja;

    private string $corpoResposta;

    private ?RuntimeException $erroHttp = null;

    protected function setUp(): void
    {
        $this->corpoResposta = '{"valor": 1.10}';
        $this->http = $this->createStub(ClienteHttp::class);
        $this->http->method('get')->willReturnCallback(function (): Resposta {
            if ($this->erroHttp !== null) {
                throw $this->erroHttp;
            }

            return new Resposta($this->corpoResposta);
        });
        $this->loja = new Loja($this->http);
    }

    public function testCambioComRespostaValida(): void
    {
        $this->assertSame(110.0, $this->loja->precoComCambio(100));
    }

    public function testErroHttpEhTratado(): void
    {
        $this->erroHttp = new RuntimeException('HTTP 503');

        try {
            $this->loja->precoComCambio(100);
            self::fail('Era esperada uma exceção para a falha HTTP.');
        } catch (RuntimeException $erro) {
            $this->assertSame('Não foi possível obter a taxa de câmbio.', $erro->getMessage());
            $this->assertSame($this->erroHttp, $erro->getPrevious());
        }
    }

    public function testRespostaSemValorLancaExcecao(): void
    {
        $this->corpoResposta = '{"outra_chave": 1.10}';

        $this->expectException(UnexpectedValueException::class);
        $this->loja->precoComCambio(100);
    }
}
