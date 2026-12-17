# Arquitetura de Software — NexaPay

## 1. Objetivo

Documentar a arquitetura técnica do NexaPay, suas responsabilidades,
organização interna, integrações e princípios de evolução.

O NexaPay é uma plataforma B2B para cadastro, recebimento, validação,
conciliação e análise de documentos e obrigações financeiras de pequenas empresas.

O sistema não tem como objetivo substituir um ERP.

### 1.1 Escopo funcional da PoC

A PoC contempla cadastros, pedidos de compra, documentos fiscais (NFS-e),
boletos, conciliação, identificação de divergências, análise e decisões
humanas de aprovação, rejeição ou devolução para correção.

O NexaPay **não executa pagamentos**. Não inicia, agenda, autoriza,
processa, confirma ou estorna transações financeiras e não realiza
integrações bancárias transacionais para esse fim. O boleto é tratado
como documento que representa uma obrigação financeira a ser validada
e conciliada, não como uma instrução executada pelo NexaPay.

A aprovação no NexaPay refere-se ao resultado da análise/conciliação
da obrigação dentro do fluxo interno. Ela não representa autorização
ou execução de uma transação bancária.

## 2. Estilo arquitetural

A aplicação utilizará uma arquitetura de monólito modular
(Modular Monolith), implementada com Laravel.

Características:

- Uma aplicação Laravel.
- Módulos organizados por domínio de negócio.
- Responsabilidades e limites bem definidos.
- Regras de negócio centralizadas no backend.
- Banco de dados MySQL compartilhado.
- API como fonte oficial dos dados.
- Preparação para integrações futuras.
- Possibilidade de evolução sem adoção prematura de microserviços.

## 3. Arquitetura geral

Os consumidores do sistema serão:

- Front-end web NexaPay.
- Integrações externas autorizadas.
- Futuros adaptadores de ERP.

Todos deverão consumir a API Laravel.

A API será responsável por autenticação, autorização,
validação, execução das regras de negócio e comunicação
com a camada de persistência.

O MySQL será utilizado para persistência dos dados.

## 4. Organização modular

A organização interna aprovada para o Laravel será:

app/
├── Modules/
│   ├── Companies/
│   ├── Users/
│   ├── Suppliers/
│   ├── PurchaseOrders/
│   ├── Documents/
│   ├── Reconciliation/
│   ├── Approvals/
│   └── AI/
├── Shared/
│   └── Tenancy/
│       ├── Contracts/
│       ├── Context/
│       ├── Middleware/
│       ├── Exceptions/
│       └── Support/
└── Providers/

Essa estrutura representa a organização arquitetural aprovada.
Sua implementação física será realizada posteriormente.

### 4.1 Responsabilidades dos módulos

| Módulo | Responsabilidade |
|---|---|
| Companies | Empresas e seus dados cadastrais |
| Users | Usuários, vínculos, papéis e permissões |
| Suppliers | Cadastro e gestão de fornecedores |
| PurchaseOrders | Pedidos de compra e itens |
| Documents | Recebimento, armazenamento e processamento documental |
| Reconciliation | Conciliação e identificação de divergências |
| Approvals | Fluxos e decisões de aprovação |
| AI | Agentes, avaliações e orquestração |

Auditoria, notificações, relatórios e integrações terão
responsabilidades próprias. Sua localização modular será
detalhada durante o refinamento da implementação.

### 4.2 Componentes compartilhados

O diretório app/Shared/ conterá componentes utilizados
por mais de um módulo.

O componente Tenancy será responsável por:

- Resolver a empresa ativa.
- Validar o vínculo do usuário com a empresa.
- Verificar se a empresa está ativa.
- Disponibilizar o contexto aos módulos.
- Impedir alterações indevidas de contexto durante uma requisição.

Os módulos não deverão implementar mecanismos próprios
e divergentes de resolução do contexto da empresa.

## 5. Limites e comunicação entre módulos

Cada módulo será proprietário dos seus dados, modelos,
tabelas e regras de negócio.

Diretrizes:

- Não acessar diretamente detalhes internos de outros módulos.
- Expor operações por serviços e contratos públicos.
- Utilizar identificadores e validar relacionamentos.
- Coordenar explicitamente operações que envolvam vários módulos.
- Utilizar transações quando necessário.
- Utilizar eventos para comunicação assíncrona quando adequado.
- Evitar duplicação de regras de negócio.

Exemplo de fluxo documental:

1. Documents registra o documento.
2. Documents solicita o processamento.
3. AI executa a extração.
4. Reconciliation recebe os dados para análise.
5. Approvals disponibiliza o resultado para decisão humana.

O módulo AI não poderá alterar diretamente registros financeiros
pertencentes a outros módulos.

Componentes compartilhados deverão ficar em app/Shared/
somente quando forem realmente utilizados por mais de um módulo.

## 6. API e fonte oficial dos dados

A API Laravel será a fonte oficial dos cadastros e operações
do NexaPay.

A comunicação utilizará HTTP e JSON.

O backend será responsável por:

- Validar os dados recebidos.
- Aplicar as regras de negócio.
- Verificar permissões.
- Garantir integridade dos dados.
- Persistir as alterações.
- Retornar respostas padronizadas.

O front-end não deverá duplicar regras de negócio como
autoridade independente.

Os dados recebidos de integrações externas deverão passar
pelas mesmas validações e regras de negócio.

## 7. Arquitetura multiempresa

O NexaPay utilizará banco de dados compartilhado,
com isolamento lógico por empresa através de company_id.

Um usuário poderá estar associado a várias empresas.

### 7.1 Contexto ativo da empresa

Após autenticação, o usuário deverá selecionar uma empresa
entre aquelas às quais possui vínculo ativo.

Regras:

- Somente empresas ativas e autorizadas poderão ser selecionadas.
- O backend validará o vínculo do usuário.
- Todas as operações deverão respeitar a empresa ativa.
- A troca de empresa será explícita.
- A troca invalidará o contexto anterior e estabelecerá o novo.
- O backend nunca confiará exclusivamente no company_id
  enviado pelo frontend.

O contexto ativo não substitui a autorização específica
de cada operação.

### 7.2 Usuários e vínculos

A situação global do usuário será independente dos vínculos
com as empresas.

- Usuário desativado perde acesso a todas as empresas.
- Suas sessões e tokens ativos deverão ser invalidados.
- Revogação de um vínculo bloqueia somente aquela empresa.
- Os demais vínculos ativos permanecem válidos.
- A reativação global não restaura automaticamente vínculos revogados.
- A reativação de um vínculo exige que o usuário esteja ativo.

### 7.3 Proteção do último administrador

Cada empresa deverá possuir pelo menos um Administrador ativo,
com usuário globalmente ativo e vínculo ativo naquela empresa.

O backend deverá impedir:

- Desativação do último Administrador ativo.
- Revogação do vínculo do último Administrador ativo.
- Rebaixamento do último Administrador ativo.

A proteção deverá ser transacional e segura contra concorrência.

### 7.4 Isolamento em camadas

O isolamento será implementado por defesa em camadas:

- Global Scopes Eloquent para escopo padrão das consultas.
- Policies para autorização por recurso e operação.
- Validação dos relacionamentos entre registros.
- Chaves e restrições no banco de dados.
- Validação explícita em consultas SQL diretas.
- Testes automatizados de isolamento entre empresas.

Global Scopes não serão considerados a única barreira
de segurança, pois existem caminhos de acesso que podem
não passar por eles.

### 7.5 Jobs e processamento assíncrono

Cada Job que opere sobre dados de uma empresa deverá
receber explicitamente company_id.

Antes da execução deverá:

- Validar a existência e situação da empresa.
- Resolver o contexto correto.
- Validar a propriedade dos registros envolvidos.
- Verificar as condições de autorização aplicáveis.
- Interromper operações quando as validações falharem.

A revogação de acesso deverá ser respeitada também
nas operações assíncronas.

O identificador da empresa não será considerado prova
suficiente de autorização.

## 8. Integração futura com ERP

A integração com ERP não fará parte da implementação inicial
da PoC.

A arquitetura deverá permitir futura integração por adaptadores
e uma camada de normalização.

Os registros deverão permitir identificar, quando aplicável:

- source_system
- external_id
- company_id
- Metadados de sincronização
- Origem e histórico das atualizações

A integração futura não deverá alterar as regras de negócio
ou os critérios de validação do NexaPay.

## 9. Processamento assíncrono

Operações demoradas deverão utilizar processamento assíncrono
quando apropriado.

Filas planejadas:

- documents
- ai-agents
- reconciliation
- notifications
- reports

Diretrizes:

- Iniciar com driver de fila baseado em banco de dados.
- Preparar evolução para Redis.
- Trabalhar com prioridades alta, normal e baixa.
- Implementar retentativas e backoff.
- Garantir idempotência.
- Controlar concorrência e evitar favorecimento indevido
  de uma única empresa.
- Avaliar Circuit Breaker para provedores externos.
- Registrar falhas e permitir reprocessamento controlado.

Laravel Pulse será utilizado para observabilidade desde a PoC.
Laravel Horizon será considerado quando Redis for adotado.
Octane dependerá de necessidade comprovada por medições.

## 10. Armazenamento documental

Na PoC, o armazenamento será local, utilizando abstração
que permita futura migração para armazenamento compatível
com S3.

Estrutura lógica:

storage/app/private/companies/{company_id}/

Diretrizes:

- Preservar documentos originais.
- Manter histórico de versões.
- Separar arquivos originais e processados.
- Controlar acesso por empresa e permissões.
- Não armazenar documentos financeiros em diretórios públicos.
- Não expor caminhos físicos ou URLs públicas permanentes.
- Disponibilizar arquivos por rotas autenticadas do backend,
  com autorização específica para cada documento.
- Validar arquivos recebidos.
- Prever verificação antimalware e quarentena.
- Não sobrescrever silenciosamente documentos anteriores.

O acesso a arquivos deverá validar novamente o contexto
da empresa e a autorização do usuário.

## 11. Arquitetura de IA

Agentes planejados:

- Document Agent.
- Reconciliation Agent.
- Discrepancy Agent.
- Duplicate Agent.
- Analysis Agent.
- Orchestrator.

Princípios:

- A IA auxilia na extração e análise.
- O backend valida as regras determinísticas.
- O Aprovador humano decide pela aprovação, rejeição ou devolução da conciliação e da obrigação analisada.
- Saídas de IA são consideradas não confiáveis até validação.
- Execuções e versões deverão ser rastreáveis.
- Falhas não poderão ser ocultadas pelo Orchestrator.
- Agentes deverão respeitar o isolamento multi-tenant.

Nenhum agente poderá decidir pela aprovação, rejeição ou devolução de conciliações,
alterar permissões ou contornar controles de autorização.

## 12. Autenticação e autorização

### 12.1 Autenticação

Laravel Sanctum será utilizado como padrão de autenticação.

Mecanismos:

- Frontend web próprio: sessões e cookies seguros.
- Clientes externos: tokens de API Sanctum.

A estratégia deverá considerar revogação de tokens,
expiração e proteção das sessões.

### 12.2 Autorização

Laravel Policies serão o mecanismo principal de autorização,
organizadas por módulo e recurso.

Exemplos:

- CompanyPolicy
- SupplierPolicy
- PurchaseOrderPolicy
- DocumentPolicy

Policies deverão verificar usuário ativo, vínculo ativo,
contexto da empresa, papel e permissão da operação.

Global Scopes, validação de relacionamentos e Policies
terão responsabilidades complementares.

### 12.3 RBAC

O NexaPay utilizará RBAC (Role-Based Access Control)
com tabelas próprias, sem dependência inicial de pacote
externo de permissões.

Estruturas conceituais:

- users: identidade global do usuário.
- memberships: vínculo e papel do usuário por empresa.
- roles: papéis.
- permissions: permissões.
- role_permissions: associação entre papéis e permissões.

Perfis iniciais:

- Administrador.
- Operador Financeiro.
- Aprovador Financeiro.

Um usuário poderá ter papéis diferentes em empresas distintas.

Administradores poderão gerenciar papéis e permissões dentro
da própria empresa, respeitando permissões reservadas ao sistema
e limites de segurança definidos pela aplicação.

Administrador não receberá automaticamente poderes
de aprovação ou rejeição de conciliações.

### 12.4 MFA

MFA será:

- Obrigatório para Administradores.
- Obrigatório para Aprovadores Financeiros.
- Opcional para Operadores Financeiros.

O padrão inicial será TOTP, compatível com aplicativos
autenticadores.

Diretrizes:

- Segredo TOTP armazenado criptografado.
- Códigos de recuperação de uso único.
- Proteção contra tentativas repetidas.
- Nova validação para desativar ou substituir autenticador.
- MFA associado à identidade global do usuário.

### 12.5 Auditoria

A auditoria será centralizada e compartilhada pelos módulos,
registrando eventos de negócio e de segurança.

Os eventos deverão registrar, quando aplicável:

- company_id.
- Usuário responsável.
- Módulo e entidade afetada.
- Ação executada.
- Data e hora.
- Valores anteriores e posteriores.
- Justificativa.
- Identificador de correlação da operação.

Os registros de auditoria não poderão ser editados ou excluídos
por usuários comuns, inclusive Administradores das empresas.

A arquitetura deverá preservar rastreabilidade e integridade
dos registros.

## 13. Integridade e persistência de dados

O banco MySQL será compartilhado entre as empresas.

Diretrizes:

- Tabelas pertencentes a empresas deverão possuir company_id.
- Utilizar chaves estrangeiras para integridade referencial.
- Utilizar chaves únicas compostas quando a unicidade depender
  da empresa.
- Utilizar chaves e restrições compostas quando aplicável
  para impedir relacionamentos entre empresas diferentes.
- Criar índices compostos adequados às consultas multi-tenant,
  considerando company_id como parte inicial dos índices
  quando apropriado.
- Utilizar transações nas operações que exigem atomicidade.
- Utilizar bloqueios de registros quando houver risco
  de concorrência.
- Preservar a consistência dos dados financeiros e das obrigações conciliadas.

As validações da aplicação e as restrições do banco deverão
atuar de forma complementar.

## 14. Qualidade e testes

Ferramentas e responsabilidades planejadas:

| Ferramenta | Aplicação |
|---|---|
| Pest | Testes unitários e funcionais do Laravel |
| Pest/Laravel | Testes de integração do backend |
| Playwright | Testes de API, interface e workflows |
| Grafana k6 | Testes de desempenho |
| Datasets QA | Massas de referência reproduzíveis |
| Avaliações de IA | Qualidade, segurança e regressão dos agentes |

Os testes deverão cobrir especialmente:

- Isolamento entre empresas.
- Revogação de usuários e vínculos.
- Proteção do último Administrador.
- Integridade de relacionamentos.
- Autorização por papel e permissão.
- Concorrência e idempotência.
- Auditoria de operações críticas.
- Processamento assíncrono.
- Segurança documental.

As regras de negócio deverão possuir rastreabilidade
para cenários, testes e datasets aplicáveis.

## 15. Estratégia de branches e entrega

Branches principais:

- develop: desenvolvimento e integração.
- homolog: validação de mudanças.
- main: versão estável aprovada.

Promoções ocorrerão por Pull Requests, com testes e
revisões conforme as regras do repositório.

As branches não representam ambientes de execução diferentes.

## 16. Decisões a detalhar durante a implementação

Os seguintes assuntos não impedem o início da modelagem
e serão detalhados conforme a necessidade:

- Organização interna completa de cada módulo.
- Contratos e versionamento da API.
- Política detalhada de expiração e revogação de tokens.
- Implementação técnica dos eventos e serviços de auditoria.
- Retenção e descarte de documentos.
- Estratégia de cache.
- Backup e recuperação.
- Observabilidade e alertas.
- Limites de desempenho e capacidade.
- Estratégia de evolução e migração do banco.
- Contratos específicos da futura integração com ERP.

Esses itens não representam ausência de decisões arquiteturais
já aprovadas. São detalhamentos técnicos e operacionais.

## 17. Controle de alterações

Decisões arquiteturais deverão ser documentadas e revisadas
quando houver mudanças relevantes.

Alterações deverão considerar impacto em:

- Módulos envolvidos.
- Modelo de dados.
- Contratos da API.
- Segurança.
- Testes.
- Integrações.
- Operação e escalabilidade.

As decisões aprovadas deverão ser diferenciadas de decisões
pendentes e funcionalidades efetivamente implementadas.
