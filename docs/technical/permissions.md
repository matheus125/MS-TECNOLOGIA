# Permissões

O sistema mantém `role` no usuário e adiciona permissões granulares.

Perfis:

- `super_admin`
- `admin`
- `cliente`
- `suporte`
- `financeiro`
- `funcionario`

Middleware:

- `role:admin`
- `permission:clients.view`
- `active`
- `tenant`
- `tenant.active`
- `feature:nome_do_recurso`
