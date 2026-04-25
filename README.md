# Skill2Future

Plateforme intelligente d'évaluation des compétences.

## Stack Technique

- **Frontend** : React 18 + Vite + TypeScript + TailwindCSS
- **Backend** : Laravel 11 — API REST
- **Base de données** : MySQL 8
- **Authentification** : Laravel Sanctum
- **Automatisation** : n8n (Webhooks)
- **Qualité** : SonarQube (SonarCloud)
- **CI/CD** : GitHub Actions

## Structure du projet

```
skill2future/
├── frontend/          # React + Vite + TypeScript
├── backend/           # Laravel API REST
├── n8n-workflows/     # Exports JSON des workflows n8n
├── .github/workflows/ # Pipeline CI/CD GitHub Actions
├── sonar-project.properties
└── .env.example
```

## Démarrage local

### Backend (Laravel)

```bash
cd backend
cp ../.env.example .env
# Éditer .env avec tes infos MySQL locales
composer install
php artisan key:generate
php artisan migrate
php artisan serve   # http://localhost:8000
```

### Frontend (React)

```bash
cd frontend
cp ../.env.example .env.local
# Vérifier que VITE_API_URL=http://localhost:8000/api
npm install
npm run dev         # http://localhost:3000
```

## GitFlow

| Branche | Rôle |
|---|---|
| `main` | Production stable |
| `develop` | Intégration continue |
| `feature/*` | Développement de fonctionnalités |
| `release/*` | Préparation de release |
| `hotfix/*` | Correctifs urgents |

## Secrets GitHub Actions à configurer

| Secret | Description |
|---|---|
| `SONAR_TOKEN` | Token SonarCloud |
| `SONAR_HOST_URL` | `https://sonarcloud.io` |
