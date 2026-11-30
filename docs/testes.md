## Testes no terminal

```bash
php teste.php
```

Cada seção do roteiro mostra uma regra funcionando e, depois, as recusas. Linhas que começam com `OK, recusado` indicam que a regra lançou uma `Exception` e o `try/catch` a tratou. Uma linha que começasse com `ERRO` indicaria que uma regra falhou.

### 1. Cardápio e polimorfismo

```text
Prato: Baião de dois | 3 unidades: R$ 84,00
Prato: Carne de sol executivo | 3 unidades: R$ 117,00
Bebida: Suco de caju | 3 unidades: R$ 27,00
Bebida: Água de coco | 3 unidades: R$ 18,00
Sobremesa: Doce de leite | 3 unidades: R$ 24,30
```

**O que comprova (OO3, sobrescrita de OO2):** o mesmo `foreach` chama `calcularPreco(3)` em objetos de classes diferentes, e cada classe responde do seu jeito:

- Baião de dois (`Prato` simples): 3 x 28,00 = 84,00.
- Carne de sol executivo (`Prato` executivo): 3 x 35,00 + 3 x 4,00 de acompanhamento = 117,00.
- Suco de caju (`Bebida` gelada): 3 x 8,00 + 3 x 1,00 de gelo = 27,00.
- Água de coco (`Bebida` natural): 3 x 6,00 = 18,00, sem taxa.
- Doce de leite (`Sobremesa`): 3 x 9,00 = 27,00, com 10% de desconto por levar 3 unidades = 24,30.

### 2. Comanda: composição

```text
2 x Carne de sol executivo: R$ 78,00
2 x Suco de caju: R$ 18,00
3 x Doce de leite: R$ 24,30
Total da mesa 5: R$ 120,30
```

**O que comprova (OO6):** a `Comanda` guarda uma lista de `ItemComanda`. `adicionarItem()` coloca cada linha na lista e `calcularTotal()` soma os subtotais: 78,00 + 18,00 + 24,30 = 120,30.

### 3. Regras de negócio recusadas

```text
OK, recusado (prato com preço zero): O preço deve ser maior que zero.
OK, recusado (item com nome vazio): O nome do item não pode ser vazio.
OK, recusado (alterar o preço para valor negativo): O preço deve ser maior que zero.
OK, recusado (item de cardápio repetido): Já existe um item chamado "baião de dois" no cardápio.
OK, recusado (item repetido, com maiúsculas e acento): Já existe um item chamado "BAIÃO DE DOIS" no cardápio.
OK, recusado (item repetido, sem o acento): Já existe um item chamado "baiao de dois" no cardápio.
OK, recusado (quantidade zero na comanda): A quantidade deve ser pelo menos 1.
OK, recusado (cálculo de preço com quantidade negativa): A quantidade deve ser pelo menos 1.
OK, recusado (mesa número zero): O número da mesa deve ser pelo menos 1.
OK, recusado (fechar comanda vazia): Não é possível fechar uma comanda vazia.
```

**O que comprova (OO5):** cada linha é uma regra que recusou o dado com `throw new Exception(...)`:

| Tentativa | Regra | Onde está |
|---|---|---|
| prato com preço zero | o preço deve ser maior que zero | `ItemCardapio::setPreco()` |
| item com nome vazio | o nome não pode ser vazio | `ItemCardapio::setNome()` |
| alterar o preço para valor negativo | o preço deve ser maior que zero | `ItemCardapio::setPreco()` |
| item de cardápio repetido | não pode haver dois itens com o mesmo nome | `Cardapio::adicionarItem()` |
| item repetido, com maiúsculas e acento | a comparação ignora maiúsculas, minúsculas e acentos | `Cardapio::normalizarNome()` |
| item repetido, sem o acento | a comparação ignora maiúsculas, minúsculas e acentos | `Cardapio::normalizarNome()` |
| quantidade zero na comanda | a quantidade deve ser pelo menos 1 | `ItemComanda::__construct()` |
| cálculo com quantidade negativa | a quantidade deve ser pelo menos 1 | `ItemCardapio::validarQuantidade()` |
| mesa número zero | a mesa deve ser pelo menos 1 | `Comanda::__construct()` |
| fechar comanda vazia | a comanda precisa ter itens | `Comanda::fechar()` |

### 4. Fechar a comanda e tentar usar depois

```text
Comanda fechada? sim
OK, recusado (adicionar item em comanda fechada): A comanda está fechada e não aceita novos itens.
OK, recusado (fechar a comanda duas vezes): A comanda já está fechada.
```

**O que comprova (OO5):** depois de `fechar()`, a comanda recusa novos itens e recusa ser fechada de novo.

### 5. paraArray() e json_encode

```text
{
    "mesa": 5,
    "fechada": true,
    "itens": [
        {
            "item": {
                "tipo": "Prato",
                "nome": "Carne de sol executivo",
                "preco": 35,
                "executivo": true
            },
            "quantidade": 2,
            "subtotal": 78
        },
        {
            "item": {
                "tipo": "Bebida",
                "nome": "Suco de caju",
                "preco": 8,
                "gelada": true
            },
            "quantidade": 2,
            "subtotal": 18
        },
        {
            "item": {
                "tipo": "Sobremesa",
                "nome": "Doce de leite",
                "preco": 9,
                "diet": false
            },
            "quantidade": 3,
            "subtotal": 24.3
        }
    ],
    "total": 120.3
}

Busca de item inexistente: null (a página vai responder 404)
```

**O que comprova (OO7, W2):** `paraArray()` transforma a comanda, e os objetos dentro dela, em arrays, e `json_encode` os converte no JSON que a rota `?formato=json` devolve. A última linha mostra que `buscarPorNumero(99)` devolve `null`, que é o que faz a página de item responder 404.

### 6. Regras de preço conferidas com o valor esperado

```text
OK, prato simples, 3 unidades (3 x 28,00): R$ 84,00
OK, prato executivo, 1 unidade (35,00 + 4,00): R$ 39,00
OK, prato executivo, 3 unidades (3 x 35,00 + 3 x 4,00): R$ 117,00
OK, bebida gelada, 1 unidade (8,00 + 1,00): R$ 9,00
OK, bebida gelada, 3 unidades (3 x 8,00 + 3 x 1,00): R$ 27,00
OK, bebida natural, 3 unidades (3 x 6,00, sem taxa): R$ 18,00
OK, sobremesa, 2 unidades (sem desconto): R$ 18,00
OK, sobremesa, 3 unidades (10% de desconto): R$ 24,30
OK, sobremesa, 5 unidades (10% de desconto): R$ 40,50
```

**O que comprova (OO2, OO3):** cada regra de preço implementada em `calcularPreco()` é comparada com um valor calculado à mão. A função `conferirValor()` imprime `OK` quando o valor bate e `ERRO` quando diverge. Os casos incluem os limites de cada regra:

| Classe | Regra | Casos conferidos |
|---|---|---|
| `Prato` | executivo soma R$ 4,00 de acompanhamento por unidade | simples (84,00) contra executivo (39,00 com 1 unidade e 117,00 com 3) |
| `Bebida` | gelada soma R$ 1,00 por unidade | gelada (9,00 e 27,00) contra natural (18,00, sem taxa) |
| `Sobremesa` | 10% de desconto a partir de 3 unidades | 2 unidades sem desconto (18,00), 3 com desconto (24,30) e 5 com desconto (40,50) |

Assim a modelagem, o código e as saídas do `teste.php` descrevem as mesmas regras.