# Roteiros UAT — ETAPA 21/24

| ID | Cenário | Pré-condição | Passos | Resultado esperado | Evidência | Tester/data | Status |
|---|---|---|---|---|---|---|---|
| UAT-COM-01 | Site até contrato | API pública e usuário comercial ativos | Enviar contato, criar oportunidade, orçamento, proposta, converter cliente e criar contrato | Cada entidade mantém vínculo, tenant e histórico | IDs e screenshot | A preencher | Pendente |
| UAT-SUP-01 | Suporte até aceite | Cliente, SLA, fila, OS e item de estoque cadastrados | Abrir request, triar, atribuir, executar OS, consumir material e registrar aceite | SLA, estoque, OS e aceite permanecem rastreáveis | Ticket/OS/movimento | A preencher | Pendente |
| UAT-FIN-01 | Pagamento parcial | Fatura emitida | Registrar dois pagamentos e quitar | Saldo derivado, sem overpayment ou quitação duplicada | Fatura e pagamentos | A preencher | Pendente |
| UAT-SAA-01 | Ativação por webhook | Registro aprovado, checkout e segredo configurados | Enviar evento assinado e repetir o mesmo evento | Uma ativação, uma assinatura e um pagamento | Evento e tenant | A preencher | Pendente |
| UAT-PORT-01 | Isolamento do portal | Dois clientes e usuários distintos | Acessar ID e anexo do outro cliente | API responde 403/404 e não retorna nota interna | Resposta HTTP | A preencher | Pendente |
| UAT-RH-01 | Autoatendimento funcionário | Dois funcionários | Registrar ponto/férias usando ID do outro | Operação é recusada; próprio vínculo funciona | Resposta HTTP | A preencher | Pendente |
| UAT-LGPD-01 | Solicitação de privacidade | Titular autenticado e solicitação criada | Verificar identidade, exportar e concluir execução | Somente dados autorizados são exportados, com evidência | Arquivo/log | A preencher | Pendente |
