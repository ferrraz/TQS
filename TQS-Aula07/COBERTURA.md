# Cobertura da camada de domínio

O relatório em `cobertura/index.html` foi gerado com PCOV e PHPUnit. A cobertura de linhas do código em `src/` é **93,55% (29/31)**, acima do mínimo de 80%; todas as classes e métodos executáveis estão cobertos.

## Linhas sem cobertura

- `src/ClienteHttp.php:5` e `src/ClienteHttp.php:7` são a declaração da interface e a assinatura abstrata de `get()`. Não têm corpo executável para testar. O contrato é exercitado indiretamente pelos stubs usados nos testes de `Loja`, sem pedidos de rede.

Não há linhas de lógica executável deliberadamente deixadas sem teste. A lacuna encontrada no método `Carrinho::vazio()` foi coberta com testes para o carrinho vazio e não vazio.
