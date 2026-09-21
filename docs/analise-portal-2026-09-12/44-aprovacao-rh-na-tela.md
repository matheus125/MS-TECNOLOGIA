# Aprovação de política de RH na tela

Foi adicionada à aba **Configurações → RH e folha** uma área visível de status e o botão **Aprovar política**.

A aprovação chama `POST /api/settings/hr/approve`, exige os seis parâmetros obrigatórios preenchidos e registra:

- status `approved`;
- usuário aprovador;
- data/hora;
- observações;
- auditoria da operação.

O endpoint é autorizado para `admin`, `rh` e `financeiro`. Com parâmetros vazios, responde HTTP 422 e não altera o status.

O cálculo oficial continua desativado até ativação deliberada após aprovação.
