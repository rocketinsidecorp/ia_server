# Fila de tarefas para a fábrica

Preparada em 26/12/2026, com leitura do código da `dev` de cada projeto. Nada foi colocado para rodar e nenhum projeto foi alterado.

São **100 tarefas**: **83 prontas** (`tasks.jsonl`) e **17 bloqueadas** (`tasks-bloqueadas.jsonl`). As bloqueadas ficaram em arquivo separado para não entrarem na fila por engano.

## Antes de ligar

1. **Imagens de teste.** A configuração que li (`config/worker/projects.json`, ramo `exec-profiles`, commit `a53f73a`) ainda está com as assinaturas das imagens zeradas. Já existem imagens montadas no servidor. Enquanto as assinaturas não forem registradas, toda tarefa para com `test_image_stale`.
2. **Sentrius está parado por ordem sua de 25/12.** As 21 tarefas dele estão em `tasks.jsonl`, mas só devem entrar com o seu ok.
3. **Ordem.** Uma tarefa que depende de outra traz a chave dela em `depends_on_keys`. Quem enfileirar segue a ordem do arquivo e troca essas chaves pelos números que a fábrica devolver (campo `depends_on`). Sem isso, tarefas do mesmo arquivo podem rodar juntas.
4. **CRM de crédito** aceita um escritor por vez. As três tarefas dele estão em sequência.

## Quantas por projeto e tipo (prontas)

| Projeto | Simples | Média | Difícil | Risco | Prontas | Bloqueadas |
|---|---|---|---|---|---|---|
| Aurea | 20 | 19 | 0 | 2 | 41 | 15 |
| Sentrius | 7 | 9 | 0 | 5 | 21 | 0 |
| Conecta Pro (servidor) | 1 | 0 | 0 | 8 | 9 | 1 |
| Pro Conexão (telas) | 5 | 0 | 0 | 1 | 6 | 1 |
| CRM de crédito | 2 | 1 | 0 | 0 | 3 | 0 |
| Fazivo (celular) | 2 | 1 | 0 | 0 | 3 | 0 |
| **Total** | 37 | 30 | 0 | 16 | **83** | **17** |

Simples vai primeiro para o Qwen. Média e difícil vão para o Claude. Risco (dinheiro, dados pessoais, imposto, segurança) vai só para o Claude, com revisão mais dura.

## As 20 primeiras, em ordem

1. **A-44** Busca por nome na tabela de classificação tributária (servidor) (risco)
2. **A-43** Alerta interno perde o identificador da conta por causa da máscara (risco)
3. **A-23** Tirar do texto ao cliente a referência interna à especificação (simples)
4. **A-40** Testes das referências legais reconhecidas pela Dra. Aurea (média)
5. **A-26** Testes diretos dos limites de alíquota do motor da reforma (média)
6. **A-22** Corrigir o registro que diz que a verificação de versão da calculadora não existe (simples)
7. **A-42** Teste instável do alerta de perda absorvida (média)
8. **A-01** Mostrar o motivo do erro nas listas de análises e documentos (simples)
9. **A-02** Mostrar o motivo do erro nas execuções fiscais e nos pareceres (simples)
10. **A-03** Mostrar o motivo do erro em chamados e petições (simples)
11. **A-04** Mostrar o motivo do erro em minutas e prescrição intercorrente (simples)
12. **A-05** Mostrar o motivo do erro em prazos e biblioteca (média)
13. **A-06** Mostrar o motivo do erro no monitoramento e no radar de transação (média)
14. **A-07** Mostrar o motivo do erro nos itens e resultados do lote (média)
15. **A-08** Mostrar o motivo do erro no PRDI e na decadência (média)
16. **A-09** Mostrar o motivo do erro na tela dos serviços contratados (média)
17. **A-10** Mostrar o motivo do erro no histórico de vínculos da execução fiscal (média)
18. **A-11** Mostrar o motivo do erro em chaves de API e webhooks (simples)
19. **A-12** Mostrar o motivo do erro em usuários e papéis da conta (simples)
20. **A-14** Mostrar o motivo do erro nas abas de plano, consumo e dados fiscais (simples)

A A-44 depende de a tabela oficial guardada no sistema trazer as descrições. Se não trouxer, a tarefa para e avisa, sem inventar texto.

## O que está bloqueado e por quê

**Cálculo da comparação e importação das notas (RunItems), os dois em andamento. Além disso, o texto do briefing precisa ser copiado para dentro das tarefas A-60 e A-61, e a A-60 precisa ser dividida.**

- A-60 Cálculo anual a partir das notas importadas (E3-1c)

**Cálculo anual (A-60). O painel também precisa da prévia aprovada descrita na tarefa.**

- A-61 Confirmação da classificação pelo cliente (E3-5 mínimo): tabela e proteção
- A-62 Mapa de fornecedores: cálculo no servidor
- A-63 Painel do resultado do Aurea 360 com dados reais
- A-64 PDF do resultado do Aurea 360

**Mudança de cobrança em andamento, nos mesmos arquivos.**

- A-70 Avisos internos de nota fiscal cancelada ou devolvida que não se conclui
- A-71 Chave da emissora recusada: parar de reenviar a mesma nota

**Lote 14 da Dra. Aurea, que mexe nos mesmos arquivos.**

- A-54 Custo registrado em resposta interrompida
- A-50 Limite de esperas quando outra execução da mensagem está ativa
- A-53 Descartar a resposta ao vivo quando a conversa foi encerrada
- A-51 Teste que prova o tipo da trava da mensagem
- A-52 Mutação que só morre por tempo esgotado

**Importação das notas (RunItems), na mesma pasta.**

- A-55 Texto do evento sem confirmação da Sefaz
- A-56 Testes para os códigos de protocolo que a nota pode trazer
- A-57 Arquivo recusado pelo antivírus conta como arquivo da entrada

**Decisão sua (pergunta 2).**

- C-10 Desligar rotas antigas de pagamento de contrato

**O servidor precisa mudar antes (C-05 e C-07).**

- X-08 Telas: chave do estorno e acordo cancelado

## Perguntas para você

1. A fábrica pode começar no Sentrius? Seis tarefas dele estão marcadas na lista do projeto como necessárias antes do piloto: S-01, S-03, S-04, S-05, S-11 e S-12.
2. No Conecta Pro, posso desligar já as rotas antigas de pagamento do contrato (C-10)? Elas ainda aceitam cobrança por fora do fluxo novo.
3. O Conecta Pro tem dois defeitos graves de dinheiro confirmados na leitura: o aviso de pagamento da Asaas não é processado (C-01), e uma contestação com estorno em andamento pode devolver duas vezes (C-02). Quer que passem na frente do Sentrius?
4. Na Aurea, continuam sem resposta: quem cobra faturas em aberto depois do cancelamento; a frase da 6ª faixa do Simples; e o CPF que pode aparecer em texto livre das notas importadas.
5. Excluir os dados de quem tem assinatura ativa (aceito por você em 26/12) ainda precisa da prévia de tela. Deixei fora da fila até lá.

## O que ainda não foi provado

- Conferi cada item **lendo o código**; não rodei os testes dos projetos. Os defeitos que dependem de duas ações ao mesmo tempo (S-01, S-02, C-02) pedem que a tarefa reproduza o problema antes de corrigir.
- Os testes instáveis (A-42, K-02) foram relatados por revisores; não medi de novo.
- O formato das tarefas passou nas regras da própria fábrica (campos, tamanhos e testes permitidos). Não testei o envio pela API.
- As pastas de trabalho em andamento mudam rápido. Antes de soltar as bloqueadas, confira de novo a `dev`.

## 26/12, 15h: nove tarefas juntadas na `dev` (ok do dono: "Juntar as nove", só local)
C-07 e C-09 (conecta-pro c659721), X-01 a X-04 e X-06 (pro-conexao dca6522), F-01 (fazivo-mobile 7bded70), K-01 (credit_crm 40835a0). Mac, servidor e espelhos da fábrica iguais; sem push.
Faltam ajustes, com a versão nova da fábrica: C-01 (teste que falhe se o Asaas aceitar token errado; ampliar `allowed` para internal/integrations/adapters), F-02 e F-03 (lint `react-hooks/set-state-in-effect`: limpar o erro no botão de tentar de novo). X-07 volta como `fila-2612-X-07b`, com MarketplacePaymentSection liberado. No painel, C-07, F-01, X-01, X-03 e X-04 ainda aparecem esperando revisão.
