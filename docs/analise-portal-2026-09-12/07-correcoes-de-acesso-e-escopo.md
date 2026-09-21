# Correções de acesso e escopo

## Bloco executado

Este bloco tratou duas falhas de autorização que eram independentes da decisão sobre operação interna ou SaaS:

1. Mensagens internas de chamados não devem ser exibidas ao cliente.
2. Funcionário não pode registrar ponto informando outro funcionário.

## Alterações

Em `SupportTicketController::show`, a resposta agora é carregada normalmente para a equipe interna. Quando o solicitante é `cliente`, mensagens com `is_internal=true` são removidas da relação retornada. Anexos vinculados a mensagens internas também são removidos; anexos públicos do chamado continuam disponíveis conforme a autorização existente.

Em `TimeEntryController::store`, o perfil `funcionario` só pode gravar ponto se o `employee_id` enviado pertencer ao próprio usuário. Administradores continuam podendo registrar ponto para qualquer funcionário autorizado pela rota.

## Testes

`AccessScopeTest` cobre os dois caminhos: cliente recebe mensagem pública, não recebe nota interna; funcionário recebe 403 para outro funcionário e 201 para o próprio cadastro.

Resultado atual do backend: 20 testes, 59 assertions, todos passando.

## Ainda não resolvido neste bloco

O isolamento completo por tenant, a matriz de permissões e a propriedade dos demais recursos exigem decisão de produto e uma implementação transversal. Não foram aplicados middlewares globais nem migrations para evitar bloquear os usuários locais sem `tenant_id` ou criar um modelo de associação sem aprovação.
