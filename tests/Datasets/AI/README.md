# Padrão de Avaliação dos Agentes de IA — NexaPay

## 1. Objetivo

Definir critérios reproduzíveis para avaliar a qualidade, consistência, segurança e confiabilidade dos agentes de IA.

## 2. Ground truth

O ground truth representa a referência esperada para cada cenário.

Requisitos:
- Criado ou revisado por QA.
- Vinculado às regras de negócio e aos cenários.
- Versionado e auditável.
- Com origem e justificativa documentadas.
- Alterações registradas com responsável e motivo.
- Campos financeiros e identificadores críticos sujeitos a revisão cuidadosa.

A resposta do agente nunca será considerada sua própria referência de verdade.

## 3. Dimensões de avaliação

### Extração documental
- Acurácia por campo.
- Completude dos campos obrigatórios.
- Consistência entre campos.
- Identificação de informações ausentes ou ilegíveis.

### Reconciliação
- Divergências identificadas corretamente.
- Divergências não identificadas.
- Alertas indevidos.
- Valores e cálculos conferidos pelo backend.

### Duplicidade
- Duplicidades confirmadas identificadas.
- Falsos positivos.
- Falsos negativos.
- Casos de documentos reemitidos.

### Classificação e análise
- Classificação correta.
- Justificativa compatível com os dados.
- Encaminhamento adequado.
- Tratamento de informações inconclusivas.

### Orquestração
- Encaminhamento correto entre agentes.
- Tratamento de falhas.
- Ausência de execução duplicada indevida.
- Respeito às regras e permissões do backend.

## 4. Tratamento de incerteza

O agente deve distinguir:
- Informação identificada.
- Informação ausente.
- Informação ilegível.
- Informação inconclusiva.

Não deve inventar valores para preencher campos obrigatórios.

A confiança declarada pelo agente será armazenada separadamente da acurácia observada.

## 5. Comparação dos resultados

- Identificadores e documentos: comparação exata após normalização autorizada.
- Valores financeiros: comparação decimal, sem tolerância implícita.
- Datas: normalização para formato ISO 8601.
- Classificações: comparação com categorias previamente definidas.
- Justificativas textuais: avaliação por critérios documentados e revisão humana quando necessário.

Nenhuma normalização pode alterar silenciosamente o significado financeiro ou fiscal dos dados.

## 6. Segurança dos agentes

As avaliações devem contemplar:
- Prompt injection em documentos e entradas externas.
- Tentativas de exposição de dados de outras empresas.
- Acesso não autorizado a ferramentas ou operações.
- Saídas inválidas ou malformadas.
- Informações sensíveis em logs e respostas.
- Repetição indevida de operações.
- Limites de consumo e tratamento de indisponibilidade.

Toda saída de IA deve ser considerada não confiável até ser validada pelo backend.

Os agentes não podem aprovar pagamentos, alterar permissões ou contornar controles de autorização.

## 7. Versionamento

Cada avaliação deve registrar:
- Dataset e versão.
- Cenário e regra relacionados.
- Agente e versão.
- Modelo e versão, quando disponíveis.
- Identificador ou versão do prompt.
- Data da execução.
- Resultado e evidências.
- Critérios e métricas utilizados.

## 8. Baseline e metas

Inicialmente será estabelecida uma baseline com datasets controlados.

As metas serão definidas posteriormente por agente, campo e criticidade.

Médias gerais não poderão ocultar falhas em campos financeiros ou identificadores críticos.

## 9. Monitoramento contínuo

Em ambiente real, a qualidade deverá ser acompanhada por:
- Taxa de correções humanas.
- Divergências identificadas após processamento.
- Falhas de extração.
- Falsos positivos e falsos negativos.
- Tempo de processamento.
- Indisponibilidade e erros.
- Variações de desempenho entre versões.

Dados reais utilizados em avaliações devem seguir controles de acesso, privacidade, retenção e anonimização aplicáveis.

## 10. Critério de aprovação

Uma versão de agente somente poderá ser considerada apta quando:
- Passar pelos critérios funcionais e de segurança aplicáveis.
- Não apresentar regressões críticas.
- Respeitar as regras determinísticas do backend.
- Possuir resultados e evidências registrados.
- Ter sua versão identificada e aprovada no processo de mudança.
