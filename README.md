# Sabor do Sertão: sistema web orientado a objetos em PHP

Trabalho individual de **Programação Web I**, Tecnologia em Análise e Desenvolvimento de Sistemas, IFCE Campus Boa Viagem.   
Professor: Prof. Dr. Renato William Rodrigues de Souza.

**Aluno:** Letícia R Silva

## Apresentação

Sistema web para um restaurante, feito em PHP e organizado em classes. O cardápio tem pratos, bebidas e sobremesas, e cada mesa tem uma comanda com os itens pedidos. Cada tipo de item calcula o preço do seu jeito:

- **Prato:** se for executivo, cobra R$ 4,00 de acompanhamento por unidade.
- **Bebida:** se for gelada, cobra R$ 1,00 por unidade.
- **Sobremesa:** 10% de desconto a partir de 3 unidades.

O sistema serve para quem atende no salão: consultar o cardápio, ver a comanda de uma mesa com o total e cadastrar novos itens.

## Como executar

Requisito: PHP 8.0 ou superior (desenvolvido e testado com PHP 8.3). Dentro da pasta do repositório:

```bash
php -S localhost:8000 -t public -d display_errors=1 -d output_buffering=0
```

Depois, abra <http://localhost:8000> no navegador.

Para rodar o roteiro de testes no terminal:

```bash
php teste.php
```

## Rotas

| Rota | O que mostra |
|---|---|
| `/` ou `?pagina=inicio` | Página inicial |
| `?pagina=cardapio` | Cardápio, com o preço de 3 unidades de cada item |
| `?pagina=item&numero=2` | Detalhes de um item e calculadora de preço por quantidade |
| `?pagina=comanda` | Comanda da mesa 5, com subtotais e total |
| `?pagina=cadastrar` | Formulário (POST) para cadastrar um item |
| `?formato=json` | Cardápio em JSON |
| `?pagina=comanda&formato=json` | Comanda em JSON |
| `?pagina=item&numero=2&formato=json` | Um item em JSON |

Página ou item inexistente responde **404** (em HTML ou em JSON). Dados recusados pelo formulário ou pela calculadora respondem **422** com a mensagem da regra na página.

## Telas

| Cardápio | Comanda |
|---|---|
| ![Cardápio](docs/img/cardapio.png) | ![Comanda](docs/img/comanda.png) |

| Formulário com recusa | JSON |
|---|---|
| ![Formulário](docs/img/formulsrio-recusa.png) | ![JSON](docs/img/comanda-json.png) |

## Onde está cada requisito

| Requisito | Onde |
|---|---|
| OO1: classes, construtor, atributos tipados, `strict_types` | as 7 classes de `src/` |
| OO2: hierarquia e sobrescrita | `ItemCardapio` → `Prato`, `Bebida`, `Sobremesa` (`parent::__construct`, `calcularPreco()` sobrescrito) |
| OO3: polimorfismo | `foreach` em `teste.php` (seção 1) e na página do cardápio |
| OO4: encapsulamento | atributos `private` ou `protected`, getters, `setPreco()` com validação |
| OO5: exceções | `throw new Exception` nas classes, `try/catch` em `teste.php` e `public/index.php` |
| OO6: composição | `Comanda` tem `ItemComanda` (composição); `Cardapio` reúne `ItemCardapio` (agregação) |
| OO7: `paraArray()` | em todas as 7 classes |
| OO8: uma classe por arquivo | `src/`, carregadas com `require_once` |
| W1: páginas e 404 | `public/index.php` |
| W2: rota JSON | `?formato=json` |
| W3: formulário POST com recusa | `?pagina=cadastrar` |
| W4: `htmlspecialchars` | função `e()` em `public/index.php` |
| W5: lógica no topo | `public/index.php` |

## Estrutura do repositório

```text
pweb1-trabalho-oo/
├── README.md
├── teste.php            roteiro de testes no terminal
├── docs/
│   ├── modelagem.md     diagrama de classes e justificativas
│   ├── testes.md        saídas do teste.php e o que cada uma comprova
│   ├── llm.md           diário de uso de LLM
│   └── relatorio.pdf    relatório final
├── src/                 uma classe por arquivo
└── public/
    ├── index.php        páginas, formulário e rota JSON
    └── estilo.css
```

## Documentação

- [Modelagem](docs/modelagem.md)
- [Testes](docs/testes.md)
- [Diário de uso de LLM](docs/llm.md)
- [Relatório (PDF)](docs/relatorio.pdf)

## Uso de LLM

Usei o Claude (Anthropic) como ferramenta de apoio. O registro completo, com o que aceitei, modifiquei ou rejeitei, está em [docs/llm.md](docs/llm.md).
