# Regras de Negócio — Documentos NexaPay

**Módulo:** Documentos
**Arquivo:** `docs/qa/business-rules/documents.md`
**Status geral:** Em definição
**Versão:** 0.1

---

## 1. Objetivo

Definir as regras de recebimento, armazenamento, leitura, extração, validação, correção e controle de documentos utilizados no processo de conciliação financeira do NexaPay.

O módulo deve permitir que documentos fiscais e boletos sejam processados com rastreabilidade, preservando os arquivos originais e garantindo que nenhuma decisão sobre a conciliação dependa exclusivamente de agentes de IA. O NexaPay valida e analisa obrigações representadas por esses documentos, mas não executa pagamentos.

## 2. Escopo

Documentos contemplados inicialmente:

- Nota Fiscal de Serviço Eletrônica (NFS-e).
- Boleto bancário.
- Documentos complementares em imagem, quando necessários para análise.

Formatos aceitos inicialmente:

- XML.
- PDF.
- JPG/JPEG.
- PNG.

O suporte efetivo a cada formato depende do tipo de documento e da capacidade de extração correspondente.

**Limite inicial:** 10 MB por arquivo, com possibilidade de configuração futura.

**Limite funcional:** o boleto é tratado como documento de uma obrigação financeira. A extração de linha digitável, código de barras, vencimento e instruções serve à identificação e validação documental; o sistema não utiliza esses dados para iniciar ou executar pagamentos.

## 3. Regras de negócio

### RN-DOC-001 — Recebimento de documentos

**Descrição:** O sistema deve permitir o envio de documentos para processamento.

**Atores:** Operador Financeiro.

**Pré-condições:**
- Usuário autenticado.
- Usuário ativo na empresa selecionada.
- Permissão para enviar documentos.

**Processamento esperado:**
- Receber o arquivo.
- Identificar o tipo e formato.
- Associar o documento à empresa responsável.
- Registrar usuário, data e hora do envio.
- Encaminhar o documento para validação inicial.

**Resultado esperado:** Documento registrado e disponível para processamento.

**Exceções:**
- Arquivo vazio ou inválido.
- Formato não permitido.
- Arquivo acima do limite configurado.
- Usuário sem permissão.
- Empresa inativa.

**Criticidade:** Alta.

### RN-DOC-002 — Validação de segurança do arquivo

**Descrição:** Todo arquivo deve passar por verificações de segurança antes de ser disponibilizado para processamento.

**Processamento esperado:**
- Validar extensão.
- Verificar o tipo real do arquivo, não apenas sua extensão.
- Validar tamanho.
- Executar verificação antimalware, quando disponível.
- Manter arquivos em quarentena até a conclusão das verificações necessárias.

**Resultado esperado:** Somente arquivos aprovados nas verificações podem seguir para processamento.

**Exceções:**
- Arquivo com conteúdo incompatível com o formato declarado.
- Arquivo suspeito ou identificado como malicioso.
- Falha na verificação de segurança.

**Criticidade:** Crítica.

### RN-DOC-003 — Preservação do documento original

**Descrição:** O NexaPay deve preservar o arquivo original recebido.

**Processamento esperado:**
- Armazenar o arquivo original.
- Registrar identificador, empresa, usuário, data e hora.
- Manter histórico de versões.
- Impedir que correções de dados extraídos sobrescrevam o arquivo original.

**Resultado esperado:** O documento original permanece disponível para consulta e auditoria.

**Criticidade:** Crítica.

### RN-DOC-004 — Extração de dados de NFS-e

**Descrição:** O sistema deve extrair os dados relevantes da NFS-e.

**Processamento esperado:**
- Para XML, realizar leitura estruturada.
- Para PDF, utilizar mecanismo de leitura/OCR e extração assistida por IA.
- Identificar os campos disponíveis.
- Registrar os dados extraídos e a origem de cada informação.
- Registrar confiança da extração quando o mecanismo fornecer essa informação.

**Dados a considerar:**
- Identificação da NFS-e.
- Número e série, quando aplicável.
- Código de verificação ou chave de acesso, quando disponível.
- Data de emissão.
- Prestador do serviço.
- Tomador do serviço.
- CNPJ ou CPF das partes.
- Descrição do serviço.
- Valores do serviço.
- Descontos e deduções, quando existentes.
- Retenções e tributos, quando aplicáveis.
- Valor líquido.
- Município e informações fiscais disponíveis.
- Situação fiscal, quando identificável por fonte confiável.

**Importante:** A lista acima representa os dados que o NexaPay deve considerar na extração. A obrigatoriedade legal de cada campo deverá ser definida por tipo de NFS-e, padrão e contexto fiscal suportado. Não se deve tratar todos os campos como universalmente obrigatórios.

**Resultado esperado:** Dados extraídos e disponíveis para validação.

**Exceções:**
- Documento ilegível.
- Campos ausentes.
- Dados inconsistentes.
- Baixa confiança de extração.
- Formato não reconhecido.

**Criticidade:** Alta.

### RN-DOC-005 — Extração de dados de boletos

**Descrição:** O sistema deve extrair os dados relevantes dos boletos enviados.

**Processamento esperado:**
- Realizar leitura do PDF ou imagem.
- Identificar linha digitável e/ou código de barras, quando disponíveis.
- Extrair os dados financeiros e de identificação.
- Registrar a origem dos dados e a confiança da extração.

**Dados a considerar:**
- Beneficiário.
- CNPJ ou CPF do beneficiário, quando disponível.
- Pagador.
- CNPJ ou CPF do pagador, quando disponível.
- Banco emissor, quando identificável.
- Linha digitável.
- Código de barras.
- Nosso número, quando disponível.
- Número do documento, quando disponível.
- Valor original.
- Data de emissão, quando disponível.
- Data de vencimento.
- Juros e multa, quando informados.
- Descontos e abatimentos, quando informados.
- Instruções e condições financeiras descritas no boleto.

**Importante:** A obrigatoriedade e a disponibilidade dos campos podem variar conforme o tipo de boleto e o padrão utilizado. A especificação definitiva deverá considerar os padrões bancários aplicáveis.

**Resultado esperado:** Dados extraídos e disponíveis para validação.

**Exceções:**
- Linha digitável ilegível.
- Código de barras inválido.
- Dados financeiros ausentes.
- Documento incompleto.
- Baixa confiança de extração.

**Criticidade:** Alta.

### RN-DOC-006 — Validação dos dados extraídos

**Descrição:** Os dados extraídos devem passar por validações antes de serem utilizados na conciliação.

**Processamento esperado:**
- Validar consistência dos campos.
- Verificar formatos de documentos e identificadores.
- Identificar campos obrigatórios ainda não definidos ou ausentes.
- Comparar dados extraídos com os dados cadastrais e financeiros disponíveis.
- Encaminhar inconsistências para análise humana.

**Resultado esperado:** Documento classificado como válido para continuidade, pendente de revisão ou bloqueado.

**Princípio:** A IA pode auxiliar na extração e identificação de inconsistências, mas as regras determinísticas de validação pertencem ao backend Laravel.

**Criticidade:** Crítica.

### RN-DOC-007 — Revisão manual dos dados extraídos

**Descrição:** O Operador Financeiro deve poder revisar e corrigir dados extraídos incorretamente.

**Processamento esperado:**
- Exibir os dados extraídos.
- Permitir correção dos campos autorizados.
- Registrar valor anterior e novo valor.
- Registrar usuário, data, hora e justificativa.
- Manter referência ao documento original.
- Executar novamente as validações após a correção.

**Resultado esperado:** Dados corrigidos, com histórico preservado e validações atualizadas.

**Exceções:**
- Usuário sem permissão.
- Campo não editável.
- Correção que não atende às validações.

**Criticidade:** Alta.

### RN-DOC-008 — Substituição de documento

**Descrição:** O Operador Financeiro poderá enviar um novo arquivo para substituir um documento anteriormente registrado.

**Processamento esperado:**
- Preservar o arquivo anterior.
- Registrar o novo arquivo como nova versão.
- Registrar usuário, data, hora e justificativa.
- Reexecutar extração e validação.
- Preservar o histórico de processamento anterior.

**Resultado esperado:** Nova versão disponível sem perda das informações anteriores.

**Criticidade:** Alta.

### RN-DOC-009 — Identificação de documentos duplicados

**Descrição:** O sistema deve identificar documentos potencialmente duplicados.

**NFS-e:**
- Identificador principal: chave de acesso, quando disponível.
- Identificadores auxiliares: número, série, prestador e tomador.

**Boleto:**
- Identificador principal: código de barras ou linha digitável.
- Identificadores auxiliares: beneficiário, nosso número, valor e vencimento.

**Processamento esperado:**
- Comparar documentos dentro do contexto da empresa.
- Classificar duplicidade confirmada ou suspeita.
- Bloquear a continuidade de duplicidade confirmada.
- Encaminhar suspeitas para análise.

**Exceção:** Um boleto atualizado, reemitido ou renegociado não deve ser considerado automaticamente duplicado sem análise dos identificadores e do contexto.

**Criticidade:** Crítica.

### RN-DOC-010 — Verificação da situação fiscal da NFS-e

**Descrição:** O sistema deve considerar a situação fiscal da NFS-e quando houver informação confiável disponível.

**Processamento esperado:**
- Identificar situação fiscal informada no documento ou obtida por integração confiável.
- Impedir a utilização de documento identificado como cancelado na conciliação e aprovação.
- Encaminhar situação desconhecida ou inconclusiva para análise humana.
- Preservar o histórico caso seja enviada uma nova versão ou documento substituto.

**Princípio:** A IA não pode declarar, por conta própria, a validade jurídica ou fiscal de uma nota.

**Criticidade:** Crítica.

### RN-DOC-011 — Documentos ilegíveis ou com falha de processamento

**Descrição:** Falhas de leitura não podem causar perda do documento.

**Processamento esperado:**
- Preservar o arquivo recebido.
- Registrar motivo da falha.
- Manter o documento pendente.
- Permitir reprocessamento controlado.
- Encaminhar para revisão manual quando necessário.

**Resultado esperado:** Falhas rastreáveis e possibilidade de recuperação.

**Criticidade:** Alta.

### RN-DOC-012 — Controle de acesso aos documentos

**Descrição:** O acesso aos documentos deve respeitar empresa, usuário e permissões.

**Processamento esperado:**
- Garantir isolamento entre empresas.
- Restringir visualização, envio e correção conforme o papel do usuário.
- Registrar acessos e alterações relevantes.
- Impedir acesso por usuários inativos ou sem vínculo ativo com a empresa.

**Criticidade:** Crítica.

### RN-DOC-013 — Retenção e histórico dos documentos

**Descrição:** Documentos e seus históricos não devem ser excluídos permanentemente por usuários comuns.

**Processamento esperado:**
- Preservar originais e versões.
- Preservar extrações e correções.
- Preservar histórico de associações, análises e aprovações.
- Permitir arquivamento ou inativação conforme permissões.
- Aplicar política de retenção configurável, respeitando obrigações legais e contratuais.

**Criticidade:** Crítica.

---

## 4. Integração com outros módulos

| Módulo | Relação |
|---|---|
| Empresas e fornecedores | Identificação das partes envolvidas |
| Pedidos de compra | Associação entre NFS-e e pedido |
| Conciliação | Comparação de dados e valores |
| Aprovações | Decisão humana sobre o resultado da conciliação e suas divergências |
| Agentes de IA | Extração, classificação e identificação de inconsistências |
| Auditoria | Registro de operações e histórico |

## 5. Cenários obrigatórios de QA

Cada regra deverá possuir, quando aplicável:

1. Caminho feliz.
2. Cenários negativos.
3. Limites e fronteiras.
4. Exceções e falhas.

Os testes devem contemplar, entre outros:

- Envio de NFS-e XML válida.
- Envio de NFS-e PDF legível.
- Envio de boleto válido.
- Arquivo acima do limite.
- Formato não permitido.
- Arquivo suspeito.
- Documento duplicado.
- Documento cancelado.
- Extração incompleta.
- Baixa confiança de extração.
- Correção manual.
- Substituição de arquivo.
- Reprocessamento após falha.
- Tentativa de acesso entre empresas.
- Tentativa de alteração sem permissão.

## 6. Datasets de QA e agentes

Os datasets deverão conter documentos fictícios ou devidamente anonimizados, contemplando:

- NFS-e XML.
- NFS-e PDF.
- Boletos PDF.
- Documentos legíveis e ilegíveis.
- Campos ausentes.
- Valores divergentes.
- Documentos duplicados.
- Documentos cancelados.
- Documentos com juros, multas, descontos e abatimentos.
- Casos de baixa confiança de extração.

Cada arquivo deverá possuir identificação, cenário, resultado esperado e regras relacionadas.

Nenhum dado financeiro real ou documento pessoal de terceiros deverá ser utilizado sem autorização e proteção adequada.

## 7. Agentes de IA relacionados

- **Agente de Documentos:** extração e classificação.
- **Agente de Duplicidade:** identificação de possíveis documentos repetidos.
- **Orquestrador:** coordenação, validação de respostas e encaminhamento de falhas.

Os agentes não podem:
- Decidir pela aprovação, rejeição ou devolução de conciliações,
  responsabilidade exclusiva do Aprovador Financeiro.
- Alterar regras determinísticas do backend.
- Ignorar falhas de validação.
- Excluir ou sobrescrever documentos originais.
- Transformar baixa confiança em validação automática.

## 8. Pontos pendentes de definição

1. Matriz definitiva de campos obrigatórios de NFS-e por padrão e tipo suportado.
2. Matriz definitiva de campos obrigatórios de boleto por padrão suportado.
3. Critérios e limites de confiança para extração por IA.
4. Critérios para encaminhamento automático à revisão manual.
5. Política de retenção documental e prazos aplicáveis.
6. Estratégia de verificação fiscal e fontes oficiais disponíveis.
7. Política de tamanho máximo configurável por tipo de arquivo.
8. Critérios para diferenciar boleto atualizado, reemitido e duplicado.

## 9. Critério de validação

Uma regra somente poderá ser considerada VALIDADA quando:

- Estiver implementada no backend.
- Possuir testes automatizados adequados.
- Possuir dataset relacionado, quando aplicável.
- Possuir evidências dos resultados.
- Não apresentar falhas críticas conhecidas.
- Tiver passado pela regressão dos módulos impactados.

**Princípio final:** O documento original é a evidência de origem. A extração por IA é uma interpretação dos dados. A validação determinística do backend e as decisões dos usuários autorizados controlam a análise e a conciliação da obrigação. A aprovação interna não executa nem confirma pagamento.
