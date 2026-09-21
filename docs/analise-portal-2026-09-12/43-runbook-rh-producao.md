# Runbook — parâmetros oficiais e release de produção

## Cadastro de RH

A tela administrativa **Configurações → RH e folha** grava no grupo `hr` do endpoint `/api/settings`.

O backend rejeita HTTP 422 quando `hr_official_calculation_enabled=true` e qualquer parâmetro obrigatório estiver vazio. São necessários: jurisdição, regime contábil, jornada semanal, aquisição de férias, multiplicador de hora extra e perfil de encargos.

A ativação só deve ocorrer após aprovação formal de RH/contabilidade e testes com casos reais anonimizados.

## Pré-requisitos de produção

Fornecer um acesso operacional seguro (SSH ou pipeline) e confirmar:

- host/porta do MySQL;
- banco, usuário e método de segredo;
- diretório da aplicação;
- storage de arquivos;
- worker da fila e scheduler;
- destino externo de backup;
- janela de manutenção;
- responsável pelo rollback.

Não registrar senhas no repositório ou neste documento.

## Procedimento

1. Colocar a aplicação em manutenção.
2. Executar backup FULL do banco e arquivos.
3. Verificar checksum e existência do artefato fora do host da aplicação.
4. Executar `php artisan migrate --force`.
5. Executar `php artisan ms:release-check`.
6. Executar restore dry-run em ambiente isolado.
7. Rodar smoke test de login, permissões, tenant, financeiro e portal cliente.
8. Retirar manutenção e monitorar filas, erros e banco.

Se migration, checksum, restore ou smoke test falhar, interromper o release e restaurar o backup conforme o procedimento operacional do provedor.

## Estado atual

O fluxo foi validado no MySQL local. A execução em produção permanece bloqueada até receber os parâmetros aprovados e o acesso operacional do ambiente.
