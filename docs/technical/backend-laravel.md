# Backend Laravel

Comandos principais:

```bash
cd backend/laravel
composer install
php artisan migrate
php artisan db:seed
php artisan test
php artisan queue:work
php artisan schedule:run
```

Endpoints novos:

- `/api/security-events`
- `/api/permissions`
- `/api/user-sessions`
- `/api/privacy-requests`
- `/api/user-consents`
- `/api/system/health`
- `/api/maintenance/status`
- `/api/public/plans`
- `/api/public/tenant-registration`
- `/api/superadmin/*`
