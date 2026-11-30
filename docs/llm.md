# Diário de uso de LLM
 
Ferramenta principal: **Claude (Anthropic), pelo chat do claude.ai.**
 
> Como ler este diário: o campo **Prompt** reproduz o que eu escrevi. O campo **Como eu pediria hoje** é uma reformulação mais clara do mesmo pedido, escrita depois, com o aperfeiçoamento do uso e implementação da IA como ferramenta de suporte integral. `git log --date=short --pretty=format:"%ad  %s"`.
 
## Interação 1: escolha do tema
 
- **Ferramenta e data:** Claude, [3/11/26]
- **Objetivo:** identificar o tema mais viável para concluir o trabalho dentro do prazo, entre os ainda disponíveis.
- **Prompt:** "Qual o melhor tema pra eu realizar tudo o que se pede e entregar amanhã às 11am" (com o enunciado em PDF anexado), seguido da lista de temas já escolhidos pelos colegas.
- **Como eu pediria hoje:** "Considerando o enunciado em anexo e o prazo de 24 horas, qual dos temas ainda disponíveis permite cumprir todos os requisitos (hierarquia, composição, regras de negócio e camada web) com o menor esforço? Justifique."
- **Resumo da resposta:** comparou os temas pela viabilidade no prazo e recomendou o que tinha hierarquia e composição mais diretas.
- **O que aceitei, modifiquei ou rejeitei, e por quê:** Aceitei o tema Restaurante pela praticidade: a hierarquia (item do cardápio) e a composição (comanda com itens) são diretas e o fluxo é simples de implementar e de explicar.
## Interação 2: modelagem
 
- **Ferramenta e data:** Claude, [03/11/26]
- **Objetivo:** obter o diagrama de classes em Mermaid no formato pedido no enunciado.
- **Prompt:** "faça o digrama em mermaid como se pede"
- **Como eu pediria hoje:** "Com base na modelagem do sistema de restaurante, gere o diagrama de classes em Mermaid seguindo a notação do enunciado (herança, composição e visibilidade dos membros)."
- **Resumo da resposta:** propôs a estrutura de classes e o diagrama em Mermaid, com a validação da sintaxe.
- **O que aceitei, modifiquei ou rejeitei, e por quê:** Costumo utilizar o draw.io, na verdade, sempre o utilizei mas como a atividade pedia a versão mermaid, a geração para fazer alguns ajustes pareceu mais prática.
## Interação 3: classes e roteiro de testes
 
- **Ferramenta e data:** Claude, [04/11/26]
- **Objetivo:** obter a implementação das classes e do roteiro de testes a partir da modelagem.
- **Prompt:** "sim", em resposta à pergunta "Quer que eu escreva agora as classes de `src/` e o `teste.php`?" 
- **Como eu pediria hoje:** "Implemente em PHP 8 as classes da modelagem, uma por arquivo, com construtor, atributos tipados, encapsulamento e exceções para as regras de negócio, e um `teste.php` que exercite cada regra aceita e recusada."
- **Resumo da resposta:** gerou o código das classes e do roteiro de testes e verificou o funcionamento.
- **O que aceitei, modifiquei ou rejeitei, e por quê:** De primeira, achei confuso, verifiquei o fluxo e se de fato todas seriam necessárias, além da compatibilidade de acordo com o diagrama de classes.
## Interação 4: camada web
 
- **Ferramenta e data:** Claude, [04/11/26]
- **Objetivo:** obter a camada web (páginas, rota JSON e formulário) integrada às classes.
- **Prompt:** "sim", em resposta a "Quer que eu monte o `public/index.php`...?"
- **Como eu pediria hoje:** "Implemente o `public/index.php` com páginas por query string, resposta 404, rota JSON, formulário POST com recusa por exceção e `htmlspecialchars`, atendendo aos requisitos W1 a W5."
- **Resumo da resposta:** gerou as páginas, o estilo e a rota JSON, organizados em etapas.
- **O que aceitei, modifiquei ou rejeitei, e por quê:** Não alterei o design, apesar de ser bem chata para isso, mas não contava como nota no trabalho então deixei de lado pois não seria tão necessária, além do que as cores estavam boas e aceitáveis (não estava tão ruim).
## Interação 5: revisão do diagrama e das justificativas
 
- **Ferramenta e data:** Claude, [04/11/26]
- **Objetivo:** verificar a coerência entre o diagrama, as justificativas e o código.
- **Prompt:** Ajustes importantes para as relações no diagrama e a regras de negócio.
- **Como eu pediria hoje:** "Revise o diagrama e as justificativas em relação ao código e aponte inconsistências de relações, multiplicidades, nomes e visibilidade."
- **Resumo da resposta:** a revisão sugeriu ajustes de coerência entre diagrama, código e justificativas, e o Claude conferiu os pontos e aplicou os que procediam.
- **O que aceitei, modifiquei ou rejeitei, e por quê:** Aceitei a nova correção que fazia a relação correta.
## Interação 6: documentação e relatório
 
- **Ferramenta e data:** Claude, [03/11/26]
- **Objetivo:** obter rascunhos da documentação e do relatório a partir do modelo fornecido.
- **Prompt:** "sim" (para o rascunho do README e dos documentos) e, com o modelo LaTeX diponibilizado anexado.
- **Como eu pediria hoje:** "Preencha o modelo de relatório em LaTeX com os requisitos, as regras de negócio, os trechos de código e as saídas reais do projeto, mantendo de 8 a 12 páginas."
- **Resumo da resposta:** produziu rascunhos da documentação e do relatório a partir dos materiais do projeto.
- **O que aceitei, modifiquei ou rejeitei, e por quê:** Utilizei o modelo disponibilizado, modificado minhas informações pessoais, pois parecia mais prático.
## Erro ou sugestão ruim da LLM que percebi e corrigi
 
A modelagem, haviam erros nas relações como agregações e regras de negócio. Além de algumas coisinhas no versionamento e estruturação das pastas.
 
## O que aprendi usando LLM
 
Na geração de códigos, acho que LLMs como o CLAUDE são boas, com aplicação de boas práticas torne-o ainda melhor. Eu com certeza aplicaria prompts mais específicos e completos, além conferir absolutamente tudo com cuidado para evitar erros como nomes e duplicação. Uma coisa que eu aprendi foi que nem sempre, a LLM vai te ajudar com o versionamento, na maioria das vezes vai mais atrapalhar, então seria algo que eu veria com mais atenção, senão sequer cogitaria o uso. 