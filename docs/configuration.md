# Configuration d’InboxDrill

[Retour au README](../README.md)

## Déploiement

Le [démarrage rapide](../README.md#démarrage-rapide) installe les trois services Docker Compose. `init` applique les migrations et crée le premier administrateur au besoin. `web` sert l’application, et `worker` traite la file d’envoi dans la même base.

| Variable ou ressource | Configuration |
| --- | --- |
| `APP_URL` | Adresse publique exacte de l’instance. Utilisez HTTPS derrière un proxy inverse en production. |
| `APP_KEY` | Clé unique en base64, à conserver lors des mises à jour et des restaurations. |
| `INBOX_ADMIN_EMAIL` | Adresse du premier administrateur, lue lors de l’initialisation. Réservez l’accès aux logs du service `init` aux opérateurs. |
| `SESSION_SECURE_COOKIE` | Laissez `true` en production. Utilisez `false` pour un essai en HTTP local. |
| `INBOXDRILL_BIND` | Adresse et port hôtes, par défaut `127.0.0.1:8080`. |
| `inboxdrill-data` | Volume SQLite qui contient les données, les sessions et la file d’envoi. Sauvegardez la base et `APP_KEY`. |

Pour utiliser PostgreSQL, renseignez `DB_CONNECTION=pgsql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` et `DB_PASSWORD` pour une instance PostgreSQL accessible depuis les conteneurs.

GitHub Actions vérifie les tests et le démarrage Docker avant de publier `ghcr.io/pokertour/inboxdrill`. Les commits de `main` alimentent `latest` et les tags `vX.Y.Z` produisent `X.Y.Z`. Avec une image privée, authentifiez le serveur auprès de GHCR avec un accès en lecture. Sélectionnez une version avec `INBOXDRILL_IMAGE`.

Pour mettre à jour une installation existante, actualisez votre checkout, sauvegardez la base, puis tirez l’image et relancez Compose avec le même fichier `.env`.

```sh
docker compose pull
docker compose up -d --wait
```

Pour démarrer une image compilée localement, utilisez le même fichier d’environnement.

```sh
docker build -t inboxdrill:local .
INBOXDRILL_IMAGE=inboxdrill:local docker compose up -d --wait
```

## SSO Microsoft Entra ID ou OpenID Connect

Depuis **Utilisateurs**, **Groupes** ou **Gérer les formations**, ouvrez le **Guide Microsoft Entra**. Il affiche l’URI de redirection calculée à partir de `APP_URL` et détaille les inscriptions pour le SSO et l’annuaire.

- **Entra ID** — Créez une inscription Web mono-tenant. Enregistrez l’URI `https://votre-domaine/sso/microsoft/callback`. Configurez `MICROSOFT_SSO_TENANT` avec le GUID du tenant, `MICROSOFT_SSO_CLIENT_ID` et `MICROSOFT_SSO_CLIENT_SECRET`.
- **Autre fournisseur OIDC** — Créez un client confidentiel avec le flux Authorization Code, PKCE S256 et des jetons d’identité RS256. Enregistrez `https://votre-domaine/sso/oidc/callback`, puis renseignez `OIDC_ISSUER`, `OIDC_CLIENT_ID` et `OIDC_CLIENT_SECRET`. L’issuer doit correspondre exactement à celui publié par le fournisseur.

Connectez-vous d’abord localement et associez l’identité dans **Mon compte**. Les connexions suivantes reconnaissent le couple fournisseur et identité OIDC. Les rôles sont gérés dans InboxDrill.

## Import CSV et Microsoft Entra

### CSV

Dans **Utilisateurs → Importer des comptes**, choisissez un fichier UTF-8 contenant les en-têtes `name,email` ou `name;email`. L’import accepte jusqu’à 500 lignes et peut ajouter les comptes au groupe sélectionné. Les rôles et mots de passe existants sont conservés.

```csv
name,email
Équipe exemple,apprenant@example.test
```

### Microsoft Entra

1. Créez une inscription d’application dédiée à l’annuaire.
2. Dans Microsoft Graph, ajoutez l’autorisation **Application** `User.Read.All` et, pour synchroniser les groupes, `GroupMember.Read.All`. Faites accorder le consentement administrateur du tenant.
3. Configurez `ENTRA_DIRECTORY_TENANT_ID`, `ENTRA_DIRECTORY_CLIENT_ID` et `ENTRA_DIRECTORY_CLIENT_SECRET`. Appliquez cette configuration sur le serveur.
4. Pour importer un groupe, enregistrez son ID objet sur un groupe InboxDrill et choisissez **Synchroniser**. L’import global est accessible depuis **Importer des comptes**.

L’annuaire retient les comptes membres actifs, jusqu’à 500 par opération. La synchronisation concerne les membres utilisateurs directs et conserve les appartenances ajoutées manuellement.

Depuis la fiche d’un compte importé, générez un mot de passe temporaire et transmettez-le par un canal sécurisé. À sa première connexion, l’utilisateur le remplace et peut ensuite associer son compte SSO.

## Canaux d’envoi

Les trois usages d’Entra sont indépendants. L’annuaire, le SSO et l’envoi Graph utilisent leurs propres inscriptions d’application.

### SMTP

Renseignez `INBOX_SMTP_ENABLED=true`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS` et `MAIL_FROM_NAME`. Pour STARTTLS, configurez `MAIL_SCHEME=smtp` et, en production, `MAIL_REQUIRE_TLS=true`. Pour TLS implicite, utilisez `MAIL_SCHEME=smtps` avec le port indiqué par le fournisseur.

### Microsoft Graph et Exchange Online

Créez une inscription Entra dédiée à l’envoi et une boîte aux lettres Exchange Online dédiée. Indiquez `GRAPH_TENANT_ID`, `GRAPH_CLIENT_ID`, `GRAPH_CLIENT_SECRET` et l’adresse de la boîte dans `GRAPH_SENDER`. InboxDrill obtient un jeton applicatif et utilise `POST /users/{sender}/sendMail`.

Enregistrez le principal de service dans Exchange avec l’ID d’objet du **principal de service de l’application d’entreprise**. Dans **RBAC for Applications**, attribuez le rôle **Application Mail.Send** avec une portée limitée à la boîte dédiée. Vérifiez cette portée avec `Test-ServicePrincipalAuthorization`. Les autorisations Entra tenant-wide de type `Mail.Send` s’ajoutent à celles d’Exchange. [Documentation RBAC for Applications](https://learn.microsoft.com/exchange/permissions-exo/application-rbac)

### Domaine d’expédition et vérification

Choisissez une boîte dédiée sur un domaine d’entreprise vérifié. Avec Graph, l’identité est `GRAPH_SENDER`. Avec SMTP, l’identité est l’adresse approuvée par le relais dans `MAIL_FROM_ADDRESS`.

Publiez les enregistrements SPF et DKIM prescrits par le service d’envoi. Configurez DMARC pour le domaine visible dans le champ **De** et vérifiez l’alignement d’au moins un résultat SPF ou DKIM valide. Appliquez la configuration prévue par votre service si vous utilisez un sous-domaine. [Authentification du courrier Microsoft 365](https://learn.microsoft.com/defender-office-365/email-authentication-about)

Envoyez une invitation à une boîte pilote et vérifiez ses en-têtes et l’emplacement du message. Le statut **Accepté par le canal** signifie que Graph ou SMTP a pris en charge l’envoi. Le placement final dépend des règles et filtres de la boîte destinataire. [Suivi des messages Exchange Online](https://learn.microsoft.com/exchange/monitoring/trace-an-email-message/message-trace-modern-eac)

## Modèles et génération assistée

Les modèles comportent un nom, un objet et un corps en texte brut. Pour générer un brouillon, configurez `OPENAI_API_KEY` et, si nécessaire, `OPENAI_MODEL`. L’éditeur envoie à OpenAI les consignes saisies dans le champ IA et la langue choisie. Relisez le brouillon avant de l’enregistrer.

Une campagne de courriel copie son modèle. Elle accepte jusqu’à 500 adresses uniques et démarre après confirmation. Les statuts sont disponibles par destinataire, y compris les résultats incertains à vérifier avant un nouvel envoi.

## Formations et invitations

Une campagne pédagogique conserve une copie de l’exercice et des groupes ciblés. Une personne présente dans plusieurs groupes reçoit une seule attribution. Les rapports indiquent les attributions, ouvertures d’exercices, validations et bonnes réponses. La validation conserve sa date et le résultat du quiz.

Depuis le détail d’une campagne de formation, envoyez une invitation par SMTP ou Graph. Le message utilise `APP_URL` pour orienter les participants vers **Mes formations**.
