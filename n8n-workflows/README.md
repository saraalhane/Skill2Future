# n8n Workflows — Skill2Future

Ce dossier contient les exports JSON des workflows n8n.

## Workflows disponibles

| Fichier                        | Description                                      |
|-------------------------------|--------------------------------------------------|
| `quiz-completed-notify.json`  | Notification email après complétion d'un quiz    |
| `module-enrolled-welcome.json`| Email de bienvenue lors d'une inscription        |
| `weekly-progress-report.json` | Rapport hebdomadaire de progression (cron)       |

## Import dans n8n

1. Ouvrir n8n sur `http://localhost:5678`
2. Menu → Workflows → Import from file
3. Sélectionner le fichier JSON souhaité

## Endpoints Webhook (Laravel)

- `POST /api/webhooks/quiz-completed`
- `POST /api/webhooks/module-enrolled`

Les webhooks sont sécurisés par signature HMAC-SHA256 via le header `X-Webhook-Signature`.
