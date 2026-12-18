# Padrão de Datasets de QA — NexaPay

## 1. Objetivo

Definir um padrão único para criação, organização, versionamento,
reutilização e manutenção das massas de dados utilizadas nos testes
automatizados e nas avaliações dos agentes de IA.

Os datasets devem permitir reproduzir cenários de negócio e comparar
resultados entre diferentes versões do sistema e dos agentes.

## 2. Formato oficial

JSON será o formato principal para dados estruturados.

Será utilizado para representar:

- Empresas.
- Fornecedores.
- Pedidos de compra.
- Notas fiscais.
- Boletos.
- Pagamentos.
- Relacionamentos e alocações.
- Cenários de teste.
- Resultados esperados.
- Dados de entrada e saída dos agentes de IA.

Arquivos PDF, XML, JPG e PNG poderão ser utilizados como documentos
de entrada, vinculados aos respectivos datasets.

## 3. Consumidores dos datasets

Os mesmos dados de referência poderão ser utilizados por:

### Pest
Testes unitários, funcionais, validações de domínio e integração
do backend Laravel.

### Playwright
Testes de API, interface, workflows e jornadas completas.

### Agentes de IA
Avaliações de extração documental, identificação de divergências,
detecção de duplicidades, classificação e análise.

Nenhum consumidor deve manter uma cópia independente dos mesmos
dados esperados.

## 4. Organização

- AI/: datasets destinados à avaliação dos agentes.
- Documents/: documentos e dados para testes documentais.
- Reconciliation/: dados para testes de conciliação financeira.

Documentos físicos de teste devem ficar organizados junto ao
contexto correspondente e referenciados por caminhos relativos
ou identificadores estáveis.

## 5. Identificação

Cada dataset deve possuir um identificador único.

Padrão:

DS-MOD-001

Exemplos de módulos:

- DOC: documentos.
- REC: reconciliação.
- AI: inteligência artificial.
- PAG: pagamentos.
- PED: pedidos de compra.

Identificadores não devem ser reutilizados.

## 6. Estrutura mínima de um dataset

Cada dataset estruturado deve documentar, conforme aplicável:

- ID do dataset.
- Nome e objetivo.
- Regra de negócio relacionada.
- Cenários relacionados.
- Dados de entrada.
- Resultado esperado.
- Documentos de referência.
- Consumidores previstos.
- Observações e limitações.

## 7. Regras de qualidade

Os datasets devem:

- Utilizar dados fictícios ou devidamente anonimizados.
- Ser determinísticos e reproduzíveis.
- Possuir estrutura JSON válida.
- Representar cenários positivos, negativos, limites e exceções.
- Preservar consistência entre entidades relacionadas.
- Possuir resultados esperados documentados.
- Ser versionados no Git.
- Evitar credenciais, dados pessoais reais e informações sensíveis.

## 8. Dados financeiros

Valores monetários devem utilizar representação decimal
com precisão definida, evitando cálculos baseados em ponto
flutuante sem controle de precisão.

Datas devem utilizar formato ISO 8601.

Moedas devem utilizar códigos ISO 4217, como BRL.

## 9. Reutilização

Pest, Playwright e os agentes de IA devem consumir os mesmos
datasets de referência.

Cada ferramenta poderá realizar adaptações técnicas de leitura,
sem alterar os dados originais ou seus resultados esperados.

## 10. Versionamento e manutenção

Alterações em regras de negócio devem provocar avaliação dos
datasets relacionados.

Toda alteração deve preservar a rastreabilidade entre:

- Dataset.
- Regra de negócio.
- Cenário de teste.
- Teste automatizado.
- Avaliação de IA.
- Evidência de execução.

## 11. Segurança e integridade

Os datasets não devem conter dados reais de clientes, documentos
financeiros reais, credenciais ou segredos.

Documentos de teste devem ser fictícios e destinados exclusivamente
ao ambiente de QA.

## 12. Separação entre referência e execução

Os dados de referência e os resultados produzidos durante os testes
devem permanecer separados.

### Dataset de referência

Armazenado em `tests/Datasets/`, versionado no Git e revisado por QA.

Contém:
- Dados de entrada.
- Documento original fictício.
- Ground truth.
- Regras e cenários relacionados.
- Resultados esperados.

O dataset original não deve ser alterado durante uma execução.

### Resultados de execução

Armazenados separadamente em:

`storage/app/qa/ai-evaluations/`

Contêm:
- Identificação da execução.
- Versão do dataset.
- Agente e modelo utilizados.
- Prompt e versão.
- Saída produzida pelo agente.
- Resultado da comparação com o ground truth.
- Métricas, divergências e evidências.

Cada execução deve possuir identificação própria para permitir
reprodução e comparação histórica.

Os resultados não podem sobrescrever o dataset de referência.
Dados sensíveis devem ser protegidos e não devem ser registrados
indevidamente nos resultados ou logs.
