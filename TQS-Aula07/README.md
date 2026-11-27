# TQS — Aula 7: Fixtures, Data Providers e Composer

Projeto de testes unitários em PHP com PHPUnit. O código de produção está em
`src/` e os testes em `tests/`.

## Instalar e executar

Requer PHP 8.4 ou superior e Composer.

```sh
composer install
./vendor/bin/phpunit
./vendor/bin/phpunit --testdox
```

Também estão disponíveis `composer test` e `composer testdox`.

## Organização da suite

- As fixtures partilhadas são inicializadas em `setUp()`. Os testes são
  unitários e não abrem recursos que exijam `tearDown()`.
- Os casos de palavra-passe inválida usam um Data Provider com nomes, incluindo
  o caso abaixo do limite mínimo.
- Os testes estão agrupados por área: `carrinho`, `loja` e `validacao`. Não há
  testes lentos na suite atual.
- O autoload PSR-4 carrega as classes de `src/` e os testes usam o namespace
  `TQS\Aula07\Tests`.

O câmbio da loja é testado com um stub HTTP, sem pedidos de rede.
