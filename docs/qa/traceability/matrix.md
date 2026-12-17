# Matriz de Rastreabilidade — NexaPay

## 1. Objetivo

Registrar o relacionamento entre regras de negócio, cenários,
testes automatizados, datasets e evidências de execução.

Cada linha representa um cenário de teste relacionado a uma regra.

O escopo de QA contempla cadastro, documentos, conciliação,
divergências e decisões internas de aprovação, rejeição ou
devolução, realizadas exclusivamente pelo Aprovador Financeiro.

Testes de iniciação, execução, confirmação ou estorno de pagamentos
estão fora do escopo da PoC.

## 2. Matriz

| ID Regra | ID Cenário | Categoria | Descrição do cenário | Teste automatizado | Camada | Dataset | Resultado esperado | Status |
|---|---|---|---|---|---|---|---|---|
| A definir | A definir | A definir | A definir | A definir | A definir | A definir | A definir | Não implementado |

## 3. Avaliação dos agentes de IA

| ID Regra | ID Cenário | Agente | Dataset | Critério de avaliação | Resultado esperado | Resultado obtido | Versão do agente | Status |
|---|---|---|---|---|---|---|---|---|
| A definir | A definir | A definir | A definir | A definir | A definir | A definir | A definir | Não implementado |

## 4. Histórico de execução

| Data | Commit | ID Cenário | Resultado | Evidência | Observações |
|---|---|---|---|---|---|
| A preencher | A preencher | A preencher | A preencher | A preencher | A preencher |

## 5. Status permitidos

- Não implementado: cenário documentado, mas ainda sem automação.
- Aprovado: execução concluída com resultado esperado.
- Reprovado: execução apresentou resultado diferente do esperado.
- Bloqueado: não foi possível executar devido a uma dependência ou impedimento.

## 6. Regras de preenchimento

1. Não criar identificadores fictícios para testes ainda não definidos.
2. Não marcar cenários como aprovados sem evidência de execução.
3. Uma regra pode possuir vários cenários.
4. Um cenário pode exigir mais de um teste automatizado.
5. Datasets devem ser identificados e versionados.
6. Avaliações de IA devem registrar a versão do agente e os critérios utilizados.
7. Alterações nas regras devem provocar revisão dos cenários relacionados.
