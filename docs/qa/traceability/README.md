# Matriz de Rastreabilidade de QA — NexaPay

## 1. Objetivo

Estabelecer a rastreabilidade entre requisitos, regras de negócio,
cenários de teste, testes automatizados, massas de dados e evidências
de execução do NexaPay.

A rastreabilidade deve permitir identificar o que precisa ser validado,
como será validado, quais dados serão utilizados e quais resultados
foram obtidos.

## 2. Escopo

A rastreabilidade contempla:

- Requisitos funcionais e não funcionais.
- Regras de negócio identificadas no catálogo oficial.
- Cenários positivos, negativos, limites e exceções.
- Testes unitários com Pest.
- Testes de API e integração.
- Testes de interface e workflows com Playwright.
- Massas de dados controladas e reproduzíveis.
- Avaliações dos agentes de IA.
- Evidências, resultados e histórico das execuções.

## 3. Identificação e relacionamento

Cada artefato deve possuir um identificador rastreável.

| Artefato | Padrão | Exemplo |
|---|---|---|
| Regra de negócio | RN-MOD-001 | RN-DOC-001 |
| Cenário de teste | CT-MOD-001 | CT-DOC-001 |
| Teste automatizado | QA-MOD-001 | QA-DOC-001 |
| Massa de dados | DS-MOD-001 | DS-DOC-001 |
| Avaliação de IA | AI-MOD-001 | AI-DOC-001 |

Os identificadores devem ser únicos e não devem ser reutilizados.

## 4. Categorias obrigatórias de cenários

Cada regra de negócio deve ser analisada considerando:

1. Caminho feliz: comportamento válido e esperado.
2. Cenários negativos: entradas ou operações inválidas.
3. Limites: valores mínimos, máximos e fronteiras.
4. Exceções: falhas técnicas, condições inesperadas e situações
   excepcionais do processo.

Nem toda categoria necessariamente terá um cenário aplicável.
A justificativa deve ser documentada.

## 5. Estrutura da matriz

Cada relacionamento deve registrar:

| Campo | Descrição |
|---|---|
| ID da regra | Identificador no catálogo oficial |
| Requisito | Necessidade funcional ou não funcional relacionada |
| ID do cenário | Identificador do cenário de teste |
| Categoria | Positivo, negativo, limite ou exceção |
| Teste automatizado | Referência do teste implementado |
| Camada | Unitário, API, integração, UI ou workflow |
| Dataset | Identificador da massa de dados |
| Resultado esperado | Comportamento definido pela regra |
| Resultado obtido | Resultado observado na execução |
| Agente de IA | Agente envolvido, quando aplicável |
| Avaliação de IA | Referência da avaliação, quando aplicável |
| Evidência | Relatório, log, trace ou outra evidência |
| Status | Não implementado, aprovado, reprovado ou bloqueado |

## 6. Estratégia de automação

### 6.1 Backend e regras determinísticas

As regras de negócio devem ser validadas no backend Laravel.

- Pest: testes unitários e testes de funcionalidades.
- Testes de API: contratos, validações, autenticação e respostas.
- Testes de integração: banco de dados, filas, armazenamento e serviços.

### 6.2 Interface e workflows

Playwright será utilizado para validar:

- Jornadas completas dos usuários.
- Integração entre interface e API.
- Permissões por perfil.
- Fluxos de correção e conciliação.
- Decisões humanas de aprovação, rejeição e devolução para ajuste,
  realizadas exclusivamente pelo Aprovador Financeiro.

### 6.3 Agentes de IA

Os agentes devem ser avaliados utilizando datasets versionados e
cenários reproduzíveis.

As avaliações devem considerar, conforme aplicável:

- Correção dos dados extraídos.
- Identificação de divergências.
- Detecção de duplicidades.
- Classificação e encaminhamento correto.
- Tratamento de informações ausentes ou inconsistentes.
- Consistência e estrutura da resposta.
- Comportamento diante de falhas e entradas inesperadas.

A IA não substitui as regras determinísticas do backend e não possui
autoridade para decidir pela aprovação, rejeição ou devolução de uma conciliação.
Essas decisões são responsabilidade exclusiva do Aprovador Financeiro.

## 7. Massas de dados

Os datasets devem:

- Possuir identificadores únicos.
- Ser versionados junto ao projeto.
- Ser reproduzíveis.
- Utilizar dados fictícios ou devidamente anonimizados.
- Conter resultados esperados quando aplicável.
- Permitir reutilização nos testes automatizados e avaliações de IA.

Os arquivos e metadados das massas devem ficar organizados em
`tests/Datasets/`.

## 8. Critérios de rastreabilidade

Uma regra somente poderá ser considerada coberta quando possuir:

- Cenários aplicáveis identificados.
- Testes automatizados relacionados.
- Massas de dados necessárias.
- Resultados esperados documentados.
- Evidências de execução.

A existência de um teste, isoladamente, não comprova cobertura
completa da regra.

## 9. Gestão de mudanças

Quando uma regra for criada ou alterada, QA deverá avaliar:

1. Cenários impactados.
2. Testes automatizados relacionados.
3. Datasets que precisam ser atualizados.
4. Avaliações dos agentes de IA afetados.
5. Testes de integração e regressão necessários.

Alterações não podem invalidar silenciosamente a rastreabilidade
existente.

## 10. Histórico e evidências

Os resultados das execuções devem preservar:

- Identificação da versão do código.
- Identificação da regra e do cenário.
- Data da execução.
- Resultado obtido.
- Evidências disponíveis.
- Versão do agente, modelo e prompt, quando aplicável.

Os relatórios de execução devem permitir comparar resultados
entre versões do sistema e dos agentes.
