# Catálogo de Regras de Negócio — NexaPay

## 1. Objetivo

Centralizar as regras de negócio do NexaPay, garantindo rastreabilidade entre requisitos, implementação, testes automatizados, massas de dados e avaliações dos agentes de IA.

## 2. Identificação das regras

Cada regra deve possuir um identificador único e permanente.

Padrões:

- RN-DOC: Documentos
- RN-PED: Pedidos de compra
- RN-CON: Conciliação
- RN-APR: Aprovações
- RN-EMP: Empresas e fornecedores
- RN-SEG: Segurança e permissões
- RN-AI: Inteligência artificial
- RN-INT: Integrações

Exemplo: RN-DOC-001.

## 3. Limites do escopo

O catálogo cobre cadastros, documentos fiscais (NFS-e), boletos, pedidos de compra,
conciliação, divergências, aprovações e segurança. O NexaPay valida e analisa
obrigações financeiras, mas não inicia, agenda, autoriza, executa, confirma ou
estorna pagamentos. Não há módulo de execução de pagamentos nem integração
bancária transacional no escopo da PoC.

A aprovação registrada no sistema é uma decisão interna sobre a conciliação
e a obrigação analisada; não equivale à autorização ou liquidação bancária.

## 4. Estrutura obrigatória de cada regra

- Identificador:
- Nome:
- Módulo:
- Descrição:
- Objetivo:
- Atores envolvidos:
- Pré-condições:
- Dados de entrada:
- Processamento esperado:
- Resultado esperado:
- Exceções:
- Permissões:
- Impacto financeiro:
- Dependências:
- Cenários de teste:
- Dataset relacionado:
- Agente de IA relacionado:
- Criticidade:
- Status:
- Histórico de alterações:

## 5. Cenários obrigatórios de QA

Toda regra deve possuir, quando aplicável:

1. Caminho feliz: comportamento válido.
2. Negativo: comportamento inválido.
3. Limites: valores mínimos, máximos e fronteiras.
4. Exceções: falhas, inconsistências e situações especiais.

## 6. Rastreabilidade

Cada regra deve estar vinculada a:

- Requisito funcional correspondente.
- Implementação no backend.
- Testes unitários e/ou de integração.
- Testes de API ou workflow, quando aplicável.
- Dataset utilizado.
- Avaliação do agente de IA, quando aplicável.
- Evidências dos resultados.

## 7. Ciclo de vida

Status permitidos:

- PLANEJADA
- EM_DESENVOLVIMENTO
- IMPLEMENTADA
- EM_VALIDACAO
- VALIDADA
- BLOQUEADA
- DESCONTINUADA

## 8. Controle de alterações

Toda alteração deve registrar:

- Regra modificada.
- Motivo da alteração.
- Responsável.
- Data.
- Testes impactados.
- Datasets impactados.
- Agentes que precisam de nova avaliação.

Alterações de regras devem passar pela suíte de testes de regressão antes da promoção para produção.

## 9. Princípios

- Nenhuma regra financeira deve depender exclusivamente de decisão de IA.
- O backend Laravel é responsável pela aplicação determinística das regras.
- Somente o Aprovador Financeiro possui autoridade para aprovar,
  rejeitar ou devolver conciliações.
- Toda decisão financeira relevante deve possuir rastreabilidade.
- Nenhuma regra deve ser considerada validada sem evidências de QA.