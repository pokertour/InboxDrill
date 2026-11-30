<div align="center">

# InboxDrill

**Phishing-awareness training for your team.**

Build exercises, assign them to groups, and track progress on your own instance.

[![Tests and Docker image](https://github.com/pokertour/InboxDrill/actions/workflows/ci.yml/badge.svg?branch=main)](https://github.com/pokertour/InboxDrill/actions/workflows/ci.yml)

[**Website**](https://pokertour.github.io/InboxDrill/) · [**Quick start**](#quick-start) · [**Configuration**](docs/configuration.md) · [**Docker image**](https://github.com/pokertour/InboxDrill/pkgs/container/inboxdrill)

<img src="website/public/assets/dashboard.webp" width="1000" alt="InboxDrill dashboard with sample campaigns and delivery channels">

</div>

## What you can do with InboxDrill

| Feature | In InboxDrill |
| --- | --- |
| **Build training** | Start with 12 French and English modules covering Microsoft 365, Google Workspace, GitHub, GitLab, MFA, and QR codes. Create your own quizzes with three answer choices and an explanation. |
| **Assign exercises** | Import accounts from a CSV file or Microsoft Entra. Create local or synchronized groups and assign training across groups. Each learner receives one assignment per campaign, even when they belong to multiple selected groups. |
| **Invite learners** | Send clearly labeled invitations via SMTP or Microsoft Graph, with a link to the signed-in **My training** workspace. |
| **Track progress** | Learners see their own results. Administrators can review exercises opened, answers submitted, and correct answers by campaign, module, group, or user. |
| **Write emails** | Create plain-text templates and optionally draft them with OpenAI. Email campaigns support up to 500 unique addresses. |

The responsive interface is available in English and French. InboxDrill runs on Laravel 13, PHP 8.5, Livewire 4, and Tailwind CSS 4.

<a name="démarrage-rapide"></a>

## Quick start

Install Docker and Docker Compose on the host. For a local trial, clone the repository and prepare your environment file.

```sh
git clone https://github.com/pokertour/InboxDrill.git
cd InboxDrill
cp .env.example .env
printf 'base64:%s\n' "$(openssl rand -base64 32)"
```

Copy the generated value into `APP_KEY`. For a local HTTP trial on the same machine, set these values in `.env`.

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

Open [localhost:8080](http://localhost:8080). The `init` service runs migrations and logs the first administrator’s temporary password. The administrator must change it at first sign-in.

In production, serve InboxDrill over HTTPS through a reverse proxy, keep `SESSION_SECURE_COOKIE=true`, and back up the data volume and `APP_KEY`. See the guide for deployment settings, upgrades, and PostgreSQL. [Deployment configuration](docs/configuration.md#deployment)

## Accounts and roles

| Role | Access |
| --- | --- |
| **Learner** | Assigned exercises, personal progress, and account settings. |
| **Viewer** | Read-only access to the dashboard, templates, and campaigns. |
| **Editor** | Manage templates and email campaigns, including launching campaigns. |
| **Administrator** | Manage accounts, roles, groups, training, and training reports. |

To start a training campaign, create a group in **Groups**, assign a module in **Manage training**, and open its campaign in **Training reports** to send invitations. An exercise is marked as opened when the learner explicitly opens it in InboxDrill.

<a name="import-csv-et-microsoft-entra"></a>

## Configuration

- The built-in **Microsoft Entra guide** explains how to register separate applications for SSO and directory import. [CSV and Microsoft Entra import](docs/configuration.md#csv-and-microsoft-entra-import) · [Microsoft Entra or OpenID Connect SSO](docs/configuration.md#microsoft-entra-id-or-openid-connect-sso)
- Set up SMTP and Microsoft Graph independently, with an authorized sender address for each enabled channel. [Delivery channels](docs/configuration.md#delivery-channels)
- AI-assisted drafting is optional and uses an OpenAI API key. [Templates and assisted drafting](docs/configuration.md#templates-and-assisted-drafting)

## Development

Install PHP 8.5, Composer, Node.js 24, and SQLite.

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

The GitHub Pages site lives in [`website/`](website/). Build it with `npm run build:pages`. The [GitHub Pages workflow](.github/workflows/pages.yml) publishes site changes from `main`. On a new repository, enable **GitHub Actions** in **Settings → Pages → Source**.
