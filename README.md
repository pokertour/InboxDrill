<div align="center">

# InboxDrill

**Des exercices de sensibilisation au phishing pour vos équipes.**

Créez des formations, attribuez-les à vos groupes et suivez leur progression dans une instance auto-hébergée.

[![Tests et image Docker](https://github.com/pokertour/InboxDrill/actions/workflows/ci.yml/badge.svg?branch=main)](https://github.com/pokertour/InboxDrill/actions/workflows/ci.yml)

[**Voir le site**](https://pokertour.github.io/InboxDrill/) · [**Installer**](#démarrage-rapide) · [**Configurer**](docs/configuration.md) · [**Image Docker**](https://github.com/pokertour/InboxDrill/pkgs/container/inboxdrill)

<img src="website/public/assets/dashboard.webp" width="1000" alt="Tableau de bord InboxDrill avec des données fictives, les campagnes récentes et les canaux d’envoi">

</div>

## Ce que permet InboxDrill

| Fonction | Dans InboxDrill |
| --- | --- |
| **Former** | 12 modules FR/EN sur Microsoft 365, Google Workspace, GitHub, GitLab, le MFA et les codes QR. Création de quiz avec trois réponses et un corrigé. |
| **Attribuer** | Import CSV ou Microsoft Entra, groupes locaux ou synchronisés. Une formation peut cibler plusieurs groupes en dédupliquant leurs membres. |
| **Inviter** | Invitations explicites vers l’espace authentifié **Mes formations**, envoyées via SMTP ou Microsoft Graph. |
| **Suivre** | Progression personnelle côté apprenant. Exercices commencés, réponses validées et bonnes réponses par campagne, formation, groupe et utilisateur côté administration. |
| **Rédiger** | Modèles de courriel en texte brut, avec génération de brouillon OpenAI en option. Campagnes d’envoi jusqu’à 500 adresses uniques. |

L’interface est responsive et disponible en français et en anglais. Elle utilise Laravel 13, PHP 8.5, Livewire 4 et Tailwind CSS 4.

## Démarrage rapide

Il faut Docker et Docker Compose sur le serveur. Pour un essai local, clonez le dépôt et préparez le fichier d’environnement.

```sh
git clone https://github.com/pokertour/InboxDrill.git
cd InboxDrill
cp .env.example .env
printf 'base64:%s\n' "$(openssl rand -base64 32)"
```

Copiez la valeur générée dans `APP_KEY`. Pour un essai en HTTP sur la même machine, définissez également les valeurs suivantes dans `.env`.

```dotenv
APP_URL=http://localhost:8080
SESSION_SECURE_COOKIE=false
INBOX_ADMIN_EMAIL=admin@inboxdrill.local
```

```sh
docker compose pull
docker compose up -d --wait
docker compose logs init
```

Ouvrez [localhost:8080](http://localhost:8080). Le service `init` applique les migrations et affiche dans ses logs le mot de passe temporaire du premier administrateur. La première connexion impose son remplacement.

En production, utilisez une URL HTTPS via un proxy inverse, conservez `SESSION_SECURE_COOKIE=true` et sauvegardez le volume de données et `APP_KEY`. Les réglages de sécurité, les mises à jour et PostgreSQL sont détaillés dans le guide. [Configuration du déploiement](docs/configuration.md#déploiement)

## Comptes et rôles

| Rôle | Accès |
| --- | --- |
| **Apprenant** | Exercices attribués, progression personnelle et compte. |
| **Lecteur** | Consultation du tableau de bord, des modèles et des campagnes. |
| **Éditeur** | Gestion des modèles et des campagnes de courriel, y compris le lancement. |
| **Administrateur** | Comptes, rôles, groupes, formations et rapports de formation. |

Pour lancer une formation, créez un groupe dans **Groupes**, attribuez un module depuis **Gérer les formations**, puis ouvrez la campagne dans **Rapports de formation** pour envoyer les invitations. L’ouverture correspond à l’ouverture explicite d’un exercice par l’apprenant dans InboxDrill.

## Configuration

- Le guide intégré **Microsoft Entra** détaille dans l’administration les inscriptions d’application pour le SSO et l’annuaire. [Import CSV et Microsoft Entra](docs/configuration.md#import-csv-et-microsoft-entra) · [SSO Entra ou OpenID Connect](docs/configuration.md#sso-microsoft-entra-id-ou-openid-connect)
- SMTP et Microsoft Graph se configurent indépendamment, avec une adresse d’expédition autorisée pour chaque canal activé. [Canaux d’envoi](docs/configuration.md#canaux-denvoi)
- La génération de brouillons se configure avec une clé OpenAI et reste facultative. [Modèles et génération assistée](docs/configuration.md#modèles-et-génération-assistée)

## Développer

Installez PHP 8.5, Composer, Node.js 24 et SQLite.

```sh
composer install
cp .env.example .env
touch database/database.sqlite
php artisan key:generate
php artisan migrate
php artisan inboxdrill:bootstrap
npm ci --ignore-scripts
composer dev
```

```sh
npm run build
php artisan test
vendor/bin/pint --test
```

La vitrine GitHub Pages se trouve dans [`website/`](website/). Construisez-la avec `npm run build:pages`. Le workflow [GitHub Pages](.github/workflows/pages.yml) publie les changements de la vitrine depuis `main`. Pour activer la publication sur un nouveau dépôt, choisissez **GitHub Actions** dans **Settings → Pages → Source**.
