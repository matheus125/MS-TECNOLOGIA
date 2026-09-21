# Instalação

## Requisitos

- PHP 8.3+
- Composer
- Node.js 20+
- NPM
- MySQL/MariaDB ou PostgreSQL
- Extensões PHP comuns do Laravel: mbstring, openssl, pdo, tokenizer, xml, ctype, json, fileinfo

## Passos

1. Copie `backend/laravel/.env.example` para `backend/laravel/.env`.
2. Configure banco, SMTP, APP_URL, CORS e Sanctum.
3. Rode `cd backend/laravel && composer install`.
4. Rode `php artisan key:generate`.
5. Rode `php artisan ms:install`.
6. Rode `cd ../../frontend/quasar && npm install`.
7. Configure `VITE_API_BASE_URL`.
8. Rode `npm run build` para produção.

## Produção

- `APP_ENV=production`
- `APP_DEBUG=false`
- Configure SSL no domínio.
- Configure permissões de `storage` e `bootstrap/cache`.
- Configure cron:

```bash
* * * * * php /caminho/backend/laravel/artisan schedule:run >> /dev/null 2>&1
```

- Configure worker:

```bash
php artisan queue:work
```
