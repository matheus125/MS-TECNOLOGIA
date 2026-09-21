# Plano de Qualidade — MS Tecnologia

## Níveis de evidência

1. **Implementado:** código presente e revisado.
2. **Integrado:** dependências e rotas conectadas.
3. **Testado:** teste automatizado ou verificação técnica reproduzível passou.
4. **Homologado:** roteiro UAT executado por tester com evidência e resultado registrado.
5. **Production Ready:** homologação aprovada, provider/ambiente configurados, backup e rollback verificados.

Um recurso só pode ser chamado de production ready depois de atender todos os níveis. Build, migration ou teste isolado não substituem UAT e homologação.

## Comandos de verificação

```bash
cd backend/laravel
php artisan migrate:fresh --env=testing --force
php artisan test

cd ../../frontend/quasar
npm run lint
npm run build
```

O banco de testes usa SQLite em memória. A validação de upgrade deve ser executada em cópia isolada de um banco já migrado, aplicando apenas `php artisan migrate --force` e comparando schema/dados antes e depois.

## Cobertura automatizada atual

As suítes Feature cobrem autenticação, tenant/IDOR, comercial, contratos, financeiro, estoque, suporte/SLA, SaaS, portal do cliente, RH, privacidade, Customer Success, entradas públicas, webhooks, paginação e mass assignment. Concorrência real com múltiplos workers ainda exige execução em ambiente de integração com MySQL/queue worker.

## Classificação de defeitos

- **Blocker:** impede login, isolamento, migração, pagamento ou operação essencial.
- **Critical:** risco de perda financeira, vazamento de dados ou corrupção de histórico.
- **Major:** fluxo essencial indisponível sem alternativa segura.
- **Minor:** problema limitado de usabilidade ou apresentação.

Todo defeito corrigido deve apontar para um teste de regressão quando houver caminho técnico viável.
