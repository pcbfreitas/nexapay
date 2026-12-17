# Metodologia de Desenvolvimento e Engenharia — NexaPay

## 1. Objetivo

Este documento define as metodologias, práticas e princípios de engenharia adotados no desenvolvimento do NexaPay.

O objetivo é orientar a evolução do projeto com foco em:

- Organização e manutenção do código.
- Separação de responsabilidades e domínios.
- Segurança e integridade dos dados.
- Qualidade funcional e não funcional.
- Rastreabilidade das regras de negócio.
- Confiabilidade das automações e dos agentes de IA.
- Capacidade de evolução para cenários reais de uso B2B.

A adoção das práticas deve ser proporcional à necessidade do produto. O projeto não deve incorporar complexidade arquitetural sem uma justificativa concreta.

## 2. Princípios metodológicos

O desenvolvimento seguirá os seguintes princípios:

- Entender o problema de negócio antes de definir a solução técnica.
- Manter as regras de negócio independentes de fornecedores de tecnologia sempre que possível.
- Priorizar soluções simples, explícitas, testáveis e sustentáveis.
- Aplicar segurança e isolamento de dados desde a concepção.
- Garantir que decisões críticas sejam determinísticas e verificáveis.
- Utilizar IA como recurso auxiliar, nunca como autoridade final sobre validação, conciliação ou decisões humanas relacionadas às obrigações financeiras.
- Manter rastreabilidade entre requisitos, regras, cenários, testes e resultados.
- Evoluir a arquitetura conforme necessidades reais forem identificadas.

## 3. Metodologias e práticas adotadas

### 3.1. Domain-Driven Design (DDD)

Será utilizado de forma pragmática para compreender e organizar o domínio de negócio.

Práticas adotadas:

- Identificação dos domínios e subdomínios.
- Definição de uma linguagem ubíqua para os conceitos do negócio.
- Organização dos módulos conforme responsabilidades de negócio.
- Delimitação das responsabilidades e dos limites entre módulos.
- Separação entre regras de negócio e detalhes de infraestrutura.

O objetivo não é implementar todos os padrões táticos de DDD, mas preservar a clareza do domínio e evitar dependências indevidas entre módulos.

### 3.2. Clean Architecture e Ports and Adapters

Os princípios dessas abordagens serão aplicados de maneira proporcional à complexidade do projeto.

Diretrizes:

- Regras de negócio não devem depender diretamente de fornecedores externos.
- Integrações devem possuir contratos e pontos de adaptação.
- Persistência, serviços externos e provedores de IA devem permanecer substituíveis.
- Dependências devem respeitar as responsabilidades de cada camada.
- A lógica de negócio não deve ficar concentrada em controllers ou componentes de infraestrutura.

Não será criada uma camada ou abstração sem necessidade demonstrável.

### 3.3. Arquitetura modular

O NexaPay será desenvolvido inicialmente como um monólito modular em Laravel.

Cada módulo terá responsabilidades próprias e limites definidos.

A comunicação entre módulos deverá ocorrer por interfaces, contratos ou mecanismos explícitos de integração, evitando dependência direta de implementações internas de outros módulos.

A divisão inicial dos módulos está documentada em `README.md`, neste diretório.

### 3.4. Modelagem e documentação arquitetural

Serão utilizadas práticas de documentação para facilitar a compreensão e a evolução do sistema.

Adotaremos:

- Diagramas C4, inicialmente nos níveis de contexto e contêiner.
- Diagramas de domínio e relacionamentos quando necessários.
- ADRs (Architecture Decision Records) para registrar decisões arquiteturais relevantes.
- Documentação de contratos e responsabilidades dos módulos.

As decisões devem registrar, quando aplicável:

- Contexto e problema.
- Alternativas consideradas.
- Decisão tomada.
- Justificativa.
- Consequências e limitações.

### 3.5. Requisitos não funcionais

Além dos requisitos funcionais, serão considerados requisitos não funcionais desde o planejamento.

Principais dimensões:

- Segurança e controle de acesso.
- Isolamento entre empresas.
- Integridade e consistência dos dados.
- Desempenho e escalabilidade.
- Disponibilidade e recuperação de falhas.
- Observabilidade e rastreabilidade.
- Manutenibilidade e testabilidade.

Metas quantitativas serão definidas conforme os cenários de uso e os resultados dos testes.

### 3.6. Threat Modeling

A análise de ameaças será aplicada aos fluxos críticos do sistema.

A atenção inicial será direcionada a:

- Acesso indevido a dados de outra empresa.
- Escalada de privilégios.
- Manipulação de documentos e informações financeiras.
- Exposição de arquivos e dados sensíveis.
- Abuso de APIs e operações.
- Prompt injection em documentos ou entradas processadas por IA.
- Uso indevido de ferramentas pelos agentes.
- Falhas de autorização em operações assíncronas.

As ameaças identificadas deverão gerar medidas de proteção e cenários de testes verificáveis.

## 4. Metodologia de Qualidade e Testes

### 4.1. Qualidade desde o desenvolvimento

A qualidade será incorporada ao ciclo de desenvolvimento, e não tratada somente como uma etapa final.

Cada regra de negócio deverá possuir:

- Identificação única.
- Descrição e critérios de aceitação.
- Cenários de comportamento esperado.
- Testes automatizados correspondentes, proporcionais à natureza e ao risco da regra.
- Dataset quando necessário para reproduzir o cenário.
- Rastreabilidade entre regra, cenário e teste.

### 4.2. Estratégia de testes

Serão utilizadas as seguintes ferramentas e abordagens:

- Pest: testes unitários, funcionais e de integração no backend.
- Playwright: testes de API, interface e fluxos completos.
- Grafana k6: testes de carga, desempenho e comportamento sob concorrência.

A estratégia deverá contemplar cenários positivos, negativos, limites, exceções, segurança e concorrência.

### 4.3. Fitness Functions

Sempre que viável, regras arquiteturais importantes serão verificadas automaticamente.

Exemplos:

- Impedir dependências não autorizadas entre módulos.
- Verificar padrões de organização do código.
- Garantir presença de testes para regras críticas.
- Validar convenções de segurança e isolamento multiempresa.

A automação dessas verificações será introduzida conforme a estrutura do projeto evoluir.

## 5. Metodologia de Engenharia de IA

### 5.1. Responsabilidade dos agentes

Os agentes de IA serão componentes especializados, com responsabilidades e limites explícitos.

Cada agente deverá possuir:

- Objetivo definido.
- Contrato de entrada e saída.
- Dados e ferramentas autorizados.
- Limites de execução.
- Tratamento de falhas.
- Registro de execução e versão.
- Testes e datasets correspondentes.

Os agentes não poderão substituir as regras determinísticas
do backend nem tomar decisões de aprovação, rejeição ou
devolução de conciliações, responsabilidades exclusivas
do Aprovador Financeiro.

### 5.2. Contratos e validação de respostas

As respostas dos agentes deverão seguir formatos estruturados e ser validadas pelo backend.

Saídas incompletas, inválidas ou inconsistentes deverão ser identificadas e encaminhadas para tratamento adequado.

A confiança informada pelo modelo não será suficiente para aprovar documentos ou liberar operações.

### 5.3. Testes de IA e avaliação contínua

Será adotada uma abordagem de avaliação contínua dos agentes, baseada em datasets versionados e resultados esperados.

O processo deverá contemplar:

1. Preparar datasets com cenários representativos.
2. Executar o agente sobre os dados.
3. Comparar as respostas com os resultados esperados.
4. Medir qualidade, erros, latência e custo.
5. Comparar resultados entre versões.
6. Identificar regressões.
7. Bloquear a evolução de uma versão quando critérios críticos de qualidade não forem atendidos.

Também serão avaliados cenários de segurança, permissões, indisponibilidade de provedores, respostas inválidas e tentativas de manipulação das entradas.

A avaliação de IA deverá permanecer separada da validação determinística das regras de negócio:

- A avaliação de IA verifica a qualidade da extração, classificação, interpretação e respostas dos agentes.
- A validação determinística verifica se os dados e resultados atendem às regras de negócio implementadas no backend.
- Um resultado satisfatório na avaliação de IA não substitui nem dispensa as validações determinísticas.
- Os resultados das duas avaliações deverão ser rastreáveis e analisados de forma independente.

### 5.4. Testes sem dependência de provedores reais

Sempre que possível, serão utilizados mocks, fakes e provedores simulados para testar os fluxos sem depender de serviços externos.

Isso permitirá verificar:

- Comportamento em falhas.
- Respostas inválidas.
- Timeouts.
- Retentativas.
- Idempotência.
- Tratamento de indisponibilidade.

Essas simulações não substituem completamente os testes de integração com provedores reais. Testes reais deverão ser executados de forma controlada quando necessário para verificar compatibilidade, autenticação, contratos, formatos de resposta e comportamento da integração.

### 5.5. Autonomia controlada

Os agentes deverão possuir limites explícitos de execução.

Serão considerados:

- Ferramentas autorizadas.
- Permissões por agente.
- Quantidade máxima de etapas.
- Timeouts.
- Limites de retentativas.
- Controle de acesso aos dados.
- Princípio do menor privilégio: cada agente terá acesso somente aos dados e recursos necessários à sua responsabilidade.
- Registro das ações executadas.

O agente orquestrador poderá monitorar e avaliar outros agentes, mas não poderá ignorar falhas, alterar regras de negócio ou decidir pela aprovação, rejeição ou devolução de conciliações.

### 5.6. Rastreabilidade e versionamento de IA

As execuções deverão permitir identificar, conforme aplicável:

- Agente responsável.
- Modelo utilizado.
- Versão do prompt.
- Versão do agente.
- Dataset utilizado.
- Resultado da execução.
- Erros e retentativas.
- Tempo de processamento.
- Indicadores de qualidade.

Alterações relevantes deverão ser avaliadas antes de serem disponibilizadas.

## 6. Práticas adiadas

As práticas abaixo poderão ser adotadas futuramente, caso a necessidade técnica ou de negócio justifique sua introdução.

| Prática | Motivo para adiar |
|---|---|
| RAG e bancos vetoriais | Não são necessários para iniciar a extração estruturada e validação determinística de documentos. |
| CQRS | A separação entre leitura e escrita ainda não justifica a complexidade adicional. |
| Outbox Pattern | Será avaliado quando a confiabilidade de publicação de eventos exigir esse mecanismo. |
| Workflows duráveis | Poderão ser necessários quando os processos assíncronos tiverem maior complexidade e duração. |
| AI Gateway próprio | Será avaliado conforme crescer a quantidade de provedores e a necessidade de governança centralizada. |
| OpenTelemetry | Será considerado quando a observabilidade distribuída exigir rastreamento mais detalhado. |
| SLI, SLO e SLA | Metas formais serão definidas quando houver dados operacionais e compromissos de serviço. |
| RPO e RTO | Serão detalhados conforme os requisitos de continuidade e recuperação do produto. |
| Red Team automatizado para IA | Será ampliado conforme os agentes e os riscos forem evoluindo. |
| Deploy canário e blue-green | Serão considerados quando a infraestrutura e o processo de publicação justificarem essas estratégias. |

Adiar não significa descartar. A necessidade deverá ser reavaliada com base em evidências.

## 7. Práticas fora do escopo inicial

As seguintes abordagens não serão adotadas na arquitetura inicial do PoC:

- Arquitetura de microserviços.
- Kubernetes.
- Service Mesh.
- Kafka ou infraestrutura distribuída de mensageria.
- Event Sourcing.
- Saga como padrão arquitetural geral.
- Banco vetorial dedicado.
- Arquitetura A2A.
- Infraestrutura própria de inferência com GPU.
- Estratégia multi-cloud ou multi-região.
- Plataforma interna de desenvolvimento.

Essas tecnologias adicionariam complexidade operacional sem benefício proporcional ao escopo atual.

Sua adoção futura exigirá justificativa técnica e de negócio.

## 8. Fluxo de desenvolvimento

O desenvolvimento seguirá uma sequência orientativa:

1. **Entendimento do negócio:** requisitos, processos, conceitos e regras.
2. **Modelagem do domínio:** entidades, relacionamentos, responsabilidades e limites.
3. **Definição arquitetural:** módulos, contratos, segurança e decisões técnicas.
4. **Implementação backend:** APIs, persistência, serviços e regras determinísticas.
5. **Qualidade funcional:** testes unitários, integração, API e fluxos completos.
6. **Qualidade não funcional:** segurança, isolamento, concorrência e desempenho.
7. **Implementação dos agentes:** contratos, permissões, limites e tratamento de falhas.
8. **Avaliação de IA:** datasets, métricas, regressões e rastreabilidade.
9. **Observabilidade:** logs, métricas, alertas e acompanhamento operacional.
10. **Evolução:** revisão contínua da arquitetura e das práticas conforme a necessidade.

A sequência poderá ser ajustada conforme as dependências e prioridades de cada funcionalidade.

A implementação dos agentes não encerra o ciclo de qualidade. Eles também deverão passar por testes funcionais, de integração, segurança, permissões e tratamento de falhas, além das avaliações específicas de qualidade de IA.

## 9. Critérios para evolução da arquitetura

Uma nova tecnologia, padrão ou componente arquitetural deverá ser considerado quando existir:

- Problema concreto que a solução pretende resolver.
- Benefício técnico ou de negócio identificável.
- Avaliação dos custos e da complexidade introduzida.
- Compatibilidade com os princípios de segurança e integridade.
- Estratégia de testes e operação.
- Justificativa documentada quando a decisão for relevante.

A arquitetura deverá evoluir por necessidade comprovada, evitando complexidade prematura.

## 10. Controle de alterações

Este documento é uma referência metodológica do projeto.

Alterações relevantes deverão ser revisadas e alinhadas com a arquitetura geral do NexaPay.

A adoção de novas práticas não implica implementação automática. Cada prática deverá ser introduzida no momento adequado, com escopo e critérios de validação definidos.
