# Catálogo de Regras de Negócio — NexaPay

## 1. Objetivo

Centralizar as regras de negócio do NexaPay, garantindo rastreabilidade entre requisitos, implementação, testes automatizados, massas de dados e avaliações dos agentes de IA.

## 2. Identificação das regras

Cada regra deve possuir um identificador único e permanente.

Padrões:

- RN-DOC: Documentos
- RN-PED: Pedidos de compra
- RN-CON: Conciliação
- RN-PAG: Pagamentos
- RN-APR: Aprovações
- RN-EMP: Empresas e fornecedores
- RN-SEG: Segurança e permissões
- RN-AI: Inteligência artificial
- RN-INT: Integrações

Exemplo: RN-PAG-001.

## 3. Estrutura obrigatória de cada regra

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

## 4. Cenários obrigatórios de QA

Toda regra deve possuir, quando aplicável:

1. Caminho feliz: comportamento válido.
2. Negativo: comportamento inválido.
3. Limites: valores mínimos, máximos e fronteiras.
4. Exceções: falhas, inconsistências e situações especiais.

## 5. Rastreabilidade

Cada regra deve estar vinculada a:

- Requisito funcional correspondente.
- Implementação no backend.
- Testes unitários e/ou de integração.
- Testes de API ou workflow, quando aplicável.
- Dataset utilizado.
- Avaliação do agente de IA, quando aplicável.
- Evidências dos resultados.

## 6. Ciclo de vida

Status permitidos:

- PLANEJADA
- EM_DESENVOLVIMENTO
- IMPLEMENTADA
- EM_VALIDACAO
- VALIDADA
- BLOQUEADA
- DESCONTINUADA

## 7. Controle de alterações

Toda alteração deve registrar:

- Regra modificada.
- Motivo da alteração.
- Responsável.
- Data.
- Testes impactados.
- Datasets impactados.
- Agentes que precisam de nova avaliação.

Alterações de regras devem passar pela suíte de testes de regressão antes da promoção para produção.

## 8. Princípios

- Nenhuma regra financeira deve depender exclusivamente de decisão de IA.
- O backend Laravel é responsável pela aplicação determinística das regras.
- Agentes de IA não possuem autoridade para aprovar pagamentos.
- Toda decisão financeira relevante deve possuir rastreabilidade.
- Nenhuma regra deve ser considerada validada sem evidências de QA.