# Matriz de segurança — referência de homologação

| Perfil | Recursos principais | Ações esperadas | Testes obrigatórios |
|---|---|---|---|
| super_admin | tenants, planos, assinaturas, auditoria global | operar global explicitamente | tenant cruzado permitido somente neste escopo |
| admin | gestão do tenant | CRUD permitido pelo módulo | 401, 403, tenant e mass assignment |
| cliente | próprios clientes, contratos, chamados, faturas e documentos autorizados | consultar e ações do portal | IDOR, notas internas e arquivos |
| suporte | tickets, SLA, filas, OS | triagem, atribuição e atendimento | owner/tenant e transições |
| financeiro | faturas, pagamentos e despesas | registrar, estornar conforme regra | duplicidade, overpayment e tenant |
| funcionario | tarefas, ponto e recursos próprios | autoatendimento autorizado | employee_id arbitrário |
| rh | funcionários, férias e folha | operações de RH | privacidade e tenant |
| comercial | leads, pipeline, orçamentos e propostas | fluxo comercial | permissões e histórico |
| customer_success | contas CS, saúde e renovação | acompanhar, agir e criar oportunidade | owner, tenant e separação de venda |
| compliance | auditoria, segurança e privacidade | consulta necessária | acesso mínimo e dados internos |

Cada rota crítica deve ser validada com ausência de token (401), perfil autenticado sem permissão (403), ID de outro tenant, ID de outro proprietário, arquivo privado e tentativa de enviar campos internos.
