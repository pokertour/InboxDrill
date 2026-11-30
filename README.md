# InboxDrill

InboxDrill est un espace de travail FR/EN pour créer des modèles de courriel, préparer des campagnes internes et suivre chaque envoi. Il utilise Laravel 13, PHP 8.5, Livewire 4 et Tailwind CSS 4.

## Déploiement Docker

Copiez `.env.example` en `.env`, puis renseignez `APP_URL`, `INBOX_ADMIN_EMAIL` et une clé unique pour `APP_KEY`. Générez-la avec la commande suivante et conservez-la d’une mise à jour à l’autre.

```sh
printf 'base64:%s\n' "$(openssl rand -base64 32)"
docker compose pull
docker compose up -d --wait
docker compose logs init
```

Le service `init` applique les migrations et écrit l’identifiant et le mot de passe temporaire dans ses logs lors du premier démarrage. Le changement de mot de passe est obligatoire dès la première connexion. Réservez l’accès aux logs aux opérateurs. Le service `web` est exposé par défaut sur `127.0.0.1:8080`. En production, placez-le derrière un proxy HTTPS, définissez l’URL publique HTTPS dans `APP_URL` et conservez `SESSION_SECURE_COOKIE=true`. Pour un essai en HTTP local, utilisez `APP_URL=http://localhost:8080` et `SESSION_SECURE_COOKIE=false`.

Le volume `inboxdrill-data` contient la base SQLite, les sessions et la file d’envoi. Sauvegardez la base et `APP_KEY`. Pour PostgreSQL, configurez `DB_CONNECTION=pgsql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` et `DB_PASSWORD` vers une base externe. Le service `worker` traite la file de la même base.

La CI vérifie les tests et le démarrage Docker. Elle publie l’image vérifiée dans `ghcr.io/pokertour/inboxdrill`. Les commits de `main` alimentent `latest`, les tags `vX.Y.Z` produisent `X.Y.Z`. Utilisez `INBOXDRILL_IMAGE` pour sélectionner un tag. Si le package est privé, authentifiez le serveur de déploiement auprès de GHCR avec un accès en lecture.

Pour tester une image construite depuis un checkout local, utilisez les mêmes paramètres d’environnement et les commandes suivantes.

```sh
docker build -t inboxdrill:local .
INBOXDRILL_IMAGE=inboxdrill:local docker compose up -d --wait
```

## Comptes et accès

L’administrateur crée les comptes, attribue les rôles et peut désactiver les comptes lecteur et éditeur. L’éditeur gère les modèles, prépare les campagnes et confirme leur lancement. Le lecteur consulte le tableau de bord, les modèles et les campagnes. Les comptes créés reçoivent un mot de passe temporaire que l’administrateur transmet par un canal sécurisé.

### SSO Microsoft Entra ID ou OpenID Connect

Pour Microsoft Entra ID, créez une inscription d’application Web **mono-tenant**. Ajoutez l’URI `https://votre-domaine/sso/microsoft/callback`, créez un secret client, puis configurez `MICROSOFT_SSO_TENANT` avec le GUID du tenant, `MICROSOFT_SSO_CLIENT_ID` et `MICROSOFT_SSO_CLIENT_SECRET`.

Pour un autre fournisseur, créez un client confidentiel avec le flux Authorization Code, PKCE S256 et des jetons d’identité RS256. Enregistrez `https://votre-domaine/sso/oidc/callback`, puis configurez `OIDC_ISSUER`, `OIDC_CLIENT_ID` et `OIDC_CLIENT_SECRET`. L’issuer doit correspondre exactement à celui publié par le fournisseur.

Connectez-vous une première fois localement et associez votre identité dans **Mon compte**. Les connexions suivantes reconnaissent le couple fournisseur et identité OIDC. Les rôles sont attribués dans InboxDrill.

## Modèles et envoi

Un modèle contient un nom, un objet et un corps en texte brut. Rédigez-le manuellement ou configurez `OPENAI_API_KEY` et, si nécessaire, `OPENAI_MODEL` pour générer un brouillon à relire. Seules les consignes saisies dans le champ IA sont transmises depuis l’éditeur, avec la langue de génération.

Une campagne copie le contenu du modèle sélectionné. Elle accepte jusqu’à 500 adresses uniques. L’envoi démarre après confirmation et le statut est affiché par destinataire. « Accepté par le canal » indique l’acceptation par SMTP ou Graph. Les résultats incertains restent visibles pour vérification avant une éventuelle nouvelle campagne.

### SMTP

Activez `INBOX_SMTP_ENABLED=true`, puis renseignez `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS` et `MAIL_FROM_NAME`. Pour soumission SMTP avec STARTTLS, utilisez `MAIL_SCHEME=smtp` et, en production, `MAIL_REQUIRE_TLS=true`. Pour TLS implicite, utilisez `MAIL_SCHEME=smtps` avec le port indiqué par le fournisseur.

### Microsoft 365

Créez une inscription Entra ID dédiée à l’envoi et une boîte aux lettres Exchange Online dédiée. Configurez `GRAPH_TENANT_ID`, `GRAPH_CLIENT_ID`, `GRAPH_CLIENT_SECRET` et `GRAPH_SENDER` avec son adresse. L’application obtient un jeton en tant que service et utilise `POST /users/{sender}/sendMail`.

Dans Exchange Online, enregistrez le principal de service de l’application et attribuez-lui le rôle **Application Mail.Send** via **RBAC for Applications**, avec une portée limitée à la boîte d’envoi. Utilisez l’ID d’objet du **principal de service de l’application d’entreprise** pour l’enregistrement Exchange. Vérifiez la portée avec `Test-ServicePrincipalAuthorization`. Évitez une permission Entra `Mail.Send` à l’échelle du tenant, qui s’ajouterait à la portée Exchange. L’inscription SSO reste indépendante de cette identité d’envoi.

[Documentation Microsoft sur Exchange RBAC for Applications](https://learn.microsoft.com/exchange/permissions-exo/application-rbac)

## Développement

Installez les dépendances avec PHP 8.5, Composer, Node.js 24 et SQLite.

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

## Formations de sensibilisation

L’espace **Mes formations** affiche les exercices attribués, les exercices terminés et les bonnes réponses de la personne connectée. Le rôle **Apprenant** donne accès à cet espace et au compte personnel. Les rôles existants Lecteur, Éditeur et Administrateur conservent leurs accès à l’espace de travail.

Les administrateurs disposent de douze modules FR/EN couvrant Microsoft 365, Google Workspace, GitHub, GitLab, les demandes MFA inattendues et les codes QR. Dans **Gérer les formations**, ils peuvent créer un scénario, trois réponses et un corrigé, puis l’attribuer à un ou plusieurs groupes. La campagne conserve une copie de l’exercice et des appartenances ciblées. Un compte présent dans plusieurs groupes reçoit une seule attribution.

Les rapports présentent les attributions, exercices commencés et terminés, et bonnes réponses par campagne, formation, groupe et utilisateur. Une ouverture apparaît lorsqu’une personne connectée choisit d’ouvrir son exercice. La validation enregistre la date et le résultat du quiz.

Depuis le détail d’une campagne de formation, l’administrateur peut envoyer une invitation explicite via SMTP ou Graph. Le message utilise l’URL configurée dans `APP_URL` et dirige vers l’espace authentifié **Mes formations**.

### Import CSV et Microsoft Entra

Le **Guide Microsoft Entra** est disponible dans l’administration depuis **Utilisateurs**, **Groupes** ou **Gérer les formations**. Il présente les étapes pour l’annuaire et le SSO, ainsi que l’URI de redirection calculée pour votre instance.

Dans **Utilisateurs → Importer des comptes**, choisissez un CSV UTF-8 contenant les en-têtes `name,email` ou `name;email`. L’import accepte jusqu’à 500 lignes et peut ajouter les comptes au groupe local sélectionné. Il conserve les rôles et les mots de passe des comptes existants.

Pour Microsoft Entra, configurez une inscription d’application dédiée avec les permissions **Application** `User.Read.All` et, pour la synchronisation des groupes, `GroupMember.Read.All`. Accordez le consentement administrateur du tenant si nécessaire. Renseignez `ENTRA_DIRECTORY_TENANT_ID`, `ENTRA_DIRECTORY_CLIENT_ID` et `ENTRA_DIRECTORY_CLIENT_SECRET`. Ces paramètres sont indépendants du SSO et du canal Graph d’envoi.

L’import Entra retient les comptes membres actifs et accepte jusqu’à 500 comptes par import. Pour limiter le périmètre, associez l’ID objet d’un groupe Entra à un groupe InboxDrill dans **Groupes**, puis lancez **Synchroniser**. InboxDrill reprend les membres utilisateurs directs et conserve les appartenances ajoutées manuellement.

L’administrateur peut générer un mot de passe temporaire depuis la fiche d’un compte importé et le transmettre par un canal sécurisé. L’utilisateur le remplace à sa première connexion. Il peut ensuite associer son identité SSO dans **Mon compte**.

### Domaine d’expédition des invitations

Pour les invitations de formation internes, configurez une boîte dédiée dans votre domaine d’entreprise vérifié. Avec Microsoft 365, indiquez son adresse dans `GRAPH_SENDER`. Avec un relais SMTP authentifié, indiquez l’adresse approuvée par le relais dans `MAIL_FROM_ADDRESS`. Chaque canal utilise l’identité configurée pour l’instance.

Publiez les enregistrements SPF et DKIM prescrits par le service d’envoi. Configurez DMARC pour le domaine visible dans le champ De et vérifiez qu’au moins un résultat SPF ou DKIM valide est aligné sur ce domaine. Un sous-domaine dédié demande sa propre configuration selon le service.

Envoyez une invitation clairement identifiée à une boîte pilote. Vérifiez les résultats SPF, DKIM et DMARC dans les en-têtes du message, puis consultez le suivi des messages Exchange si la boîte est dans Microsoft 365. Le statut **Accepté par le canal** dans InboxDrill confirme la remise au service d’envoi. Le placement final dépend des règles et filtres appliqués par la messagerie destinataire.

[Authentification du courrier Microsoft 365](https://learn.microsoft.com/defender-office-365/email-authentication-about) · [Suivi des messages Exchange Online](https://learn.microsoft.com/exchange/monitoring/trace-an-email-message/message-trace-modern-eac)
