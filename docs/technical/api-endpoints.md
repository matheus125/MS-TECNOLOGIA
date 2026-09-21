# Endpoints

## Segurança

- `GET /api/security-events`
- `GET /api/security-events/export`
- `GET /api/user-sessions`
- `POST /api/user-sessions/{id}/revoke`

## LGPD

- `GET /api/privacy-requests`
- `POST /api/privacy-requests`
- `PUT /api/privacy-requests/{id}`
- `GET /api/privacy-requests/{id}/export`
- `GET /api/user-consents`
- `POST /api/user-consents/accept`
- `POST /api/user-consents/revoke`

## SaaS

- `GET /api/public/plans`
- `POST /api/public/tenant-registration`
- `GET /api/superadmin/tenant-registrations`
- `POST /api/superadmin/checkout-sessions/{id}/mark-paid`
