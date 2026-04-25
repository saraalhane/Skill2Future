# Stratégie GitFlow — Skill2Future

## Structure des branches

```
main          ← Production stable (tags de version)
  └── develop ← Intégration continue
        ├── feature/sprint-1-auth
        ├── feature/sprint-2-modules
        ├── feature/sprint-3-quiz
        └── ...
release/1.0.0 ← Préparation release (depuis develop)
hotfix/fix-*  ← Correctifs urgents (depuis main)
```

## Conventions de commit (Conventional Commits)

| Préfixe    | Usage                                      |
|------------|--------------------------------------------|
| `feat:`    | Nouvelle fonctionnalité                    |
| `fix:`     | Correction de bug                          |
| `docs:`    | Documentation uniquement                  |
| `style:`   | Formatage, pas de changement logique       |
| `refactor:`| Refactoring sans nouvelle feature/fix      |
| `test:`    | Ajout ou modification de tests             |
| `chore:`   | Maintenance, dépendances, config           |
| `ci:`      | Modifications CI/CD                        |
| `perf:`    | Amélioration de performance                |

## Workflow par Sprint

### Démarrer une feature

```bash
git checkout develop
git pull origin develop
git checkout -b feature/sprint-1-auth
```

### Committer pendant le développement

```bash
git add .
git commit -m "feat(auth): add JWT authentication with Sanctum"
git push origin feature/sprint-1-auth
```

### Merger via Pull Request

```bash
# Créer une PR sur GitHub : feature/sprint-1-auth → develop
# Après review et merge :
git checkout develop
git pull origin develop
git branch -d feature/sprint-1-auth
```

### Release

```bash
git checkout develop
git checkout -b release/1.0.0
# Corrections mineures, bump de version
git commit -m "chore(release): bump version to 1.0.0"
git checkout main
git merge --no-ff release/1.0.0
git tag -a v1.0.0 -m "Release version 1.0.0"
git push origin main --tags
git checkout develop
git merge --no-ff release/1.0.0
git push origin develop
```

### Hotfix

```bash
git checkout main
git checkout -b hotfix/fix-auth-token-expiry
git commit -m "fix(auth): correct JWT token expiry calculation"
git checkout main
git merge --no-ff hotfix/fix-auth-token-expiry
git tag -a v1.0.1 -m "Hotfix 1.0.1"
git checkout develop
git merge --no-ff hotfix/fix-auth-token-expiry
git push origin main develop --tags
```

## Secrets GitHub à configurer

Dans Settings → Secrets and variables → Actions :

| Secret              | Description                        |
|---------------------|------------------------------------|
| `SONAR_TOKEN`       | Token d'accès SonarQube            |
| `SONAR_HOST_URL`    | URL du serveur SonarQube           |
| `STAGING_HOST`      | IP/hostname du serveur staging     |
| `STAGING_USER`      | Utilisateur SSH staging            |
| `STAGING_SSH_KEY`   | Clé privée SSH staging             |
| `PROD_HOST`         | IP/hostname du serveur production  |
| `PROD_USER`         | Utilisateur SSH production         |
| `PROD_SSH_KEY`      | Clé privée SSH production          |
