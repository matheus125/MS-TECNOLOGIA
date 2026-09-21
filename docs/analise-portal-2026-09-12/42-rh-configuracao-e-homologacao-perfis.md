# RH: configuração e homologação de perfis

## Tela de configuração

A aba `RH e folha` foi adicionada à tela administrativa de Configurações. Ela usa o endpoint existente `/api/settings`, com o grupo `hr`, e permite cadastrar os parâmetros aprovados sem criar outra fonte de dados:

- jurisdição;
- regime contábil;
- jornada semanal;
- aquisição de férias;
- multiplicador de hora extra;
- perfil de encargos;
- indicador de habilitação do cálculo oficial.

A tela exibe aviso de que salvar parâmetros não ativa automaticamente uma folha oficial. O backend passou a aceitar o grupo `hr` na validação.

## Homologação mobile local

Foram autenticados e capturados em viewport 390x844 os perfis existentes no MySQL local:

- admin;
- comercial;
- suporte;
- cliente.

As capturas temporárias ficaram em `/tmp/ms-profile-mobile/` e não foram incluídas no repositório.

## Produção

A repetição de migrations, backup e restore exige acesso ao servidor de produção. O procedimento local já foi validado; não foi executado remotamente por falta de endpoint/credenciais de produção.
