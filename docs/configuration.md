# InboxDrill configuration

[Back to the README](../README.md)

<a name="déploiement"></a>

## Deployment

The [quick start](../README.md#quick-start) runs three Docker Compose services. `init` runs migrations and creates the first administrator as needed. `web` serves the application. `worker` processes the delivery queue using the same database.

| Setting or resource | Configuration |
| --- | --- |
| `APP_URL` | The exact public address of the instance. Use HTTPS through a reverse proxy in production. |
| `APP_KEY` | A unique base64 key. Keep it across upgrades and restores. |
| `INBOX_ADMIN_EMAIL` | The first administrator’s email address, read at initialization. Restrict access to the `init` service logs to operators. |
| `SESSION_SECURE_COOKIE` | Keep it set to `true` in production. Use `false` for a local HTTP trial. |
| `INBOXDRILL_BIND` | Host address and port. The default is `127.0.0.1:8080`. |
| `inboxdrill-data` | SQLite volume containing data, sessions, and the delivery queue. Back up the database and `APP_KEY`. |

For PostgreSQL, set `DB_CONNECTION=pgsql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` to a PostgreSQL instance the containers can reach.

GitHub Actions runs the tests and checks Docker startup before publishing `ghcr.io/pokertour/inboxdrill`. Commits on `main` update the `latest` tag. Git tags such as `vX.Y.Z` produce image tags such as `X.Y.Z`. For a private image, authenticate the deployment host to GHCR with read access. Use `INBOXDRILL_IMAGE` to pin an image version.

To upgrade an existing installation, update your checkout, back up the database, pull the image, and restart Compose with the same `.env` file.

```sh
docker compose pull
docker compose up -d --wait
```

To run a locally built image, use the same environment file.

```sh
docker build -t inboxdrill:local .
INBOXDRILL_IMAGE=inboxdrill:local docker compose up -d --wait
```

<a name="sso-microsoft-entra-id-ou-openid-connect"></a>

## Microsoft Entra ID or OpenID Connect SSO

Open **Microsoft Entra guide** from **Users**, **Groups**, or **Manage training** in the admin workspace. It shows the redirect URI generated from `APP_URL` and walks through the app registrations for SSO and directory import.

- **Entra ID** — Create a single-tenant web app registration. Register `https://your-domain/sso/microsoft/callback`. Set `MICROSOFT_SSO_TENANT` to the tenant GUID and fill in `MICROSOFT_SSO_CLIENT_ID` and `MICROSOFT_SSO_CLIENT_SECRET`.
- **Other OIDC providers** — Create a confidential client using the authorization code flow, PKCE S256, and RS256 identity tokens. Register `https://your-domain/sso/oidc/callback` and set `OIDC_ISSUER`, `OIDC_CLIENT_ID`, and `OIDC_CLIENT_SECRET`. The issuer must match the provider’s published value exactly.

Sign in locally first and link your identity under **My account**. Subsequent sign-ins recognize the provider and OIDC identity pair. Manage roles in InboxDrill.

<a name="import-csv-et-microsoft-entra"></a>

## CSV and Microsoft Entra import

### CSV

In **Users → Import accounts**, choose a UTF-8 file with `name,email` or `name;email` headers. An import supports up to 500 rows and can add the accounts to a selected group. Existing roles and passwords are preserved.

```csv
name,email
Example learner,learner@example.test
```

### Microsoft Entra

1. Create a dedicated app registration for directory access.
2. Add the Microsoft Graph **application** permission `User.Read.All`. Add `GroupMember.Read.All` if you will synchronize groups. Have a tenant administrator grant consent.
3. Set `ENTRA_DIRECTORY_TENANT_ID`, `ENTRA_DIRECTORY_CLIENT_ID`, and `ENTRA_DIRECTORY_CLIENT_SECRET`. Apply the settings on the server.
4. To import a group, save its Entra object ID on an InboxDrill group and choose **Synchronize**. For a directory-wide import, use **Import accounts**.

The directory import includes active member accounts, up to 500 per operation. Group synchronization imports direct user members and keeps memberships added manually.

For an imported account, generate a temporary password from the user record and share it through a secure channel. The user changes it at first sign-in and can then link their SSO account.

<a name="canaux-denvoi"></a>

## Delivery channels

Use separate Entra app registrations for directory access, SSO, and Graph delivery.

### SMTP

Set `INBOX_SMTP_ENABLED=true`, then fill in `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`, and `MAIL_FROM_NAME`. For STARTTLS, use `MAIL_SCHEME=smtp` and keep `MAIL_REQUIRE_TLS=true` in production. For implicit TLS, use `MAIL_SCHEME=smtps` with your provider’s port.

### Microsoft Graph and Exchange Online

Create a dedicated Entra app registration for sending and a dedicated Exchange Online mailbox. Set `GRAPH_TENANT_ID`, `GRAPH_CLIENT_ID`, `GRAPH_CLIENT_SECRET`, and the mailbox address in `GRAPH_SENDER`. InboxDrill obtains an application token and calls `POST /users/{sender}/sendMail`.

Register the service principal in Exchange using the object ID of the **enterprise application’s service principal**. Under **RBAC for Applications**, assign **Application Mail.Send** with a scope limited to the dedicated mailbox. Verify the scope with `Test-ServicePrincipalAuthorization`. Tenant-wide Entra `Mail.Send` grants are additive with Exchange permissions. [RBAC for Applications documentation](https://learn.microsoft.com/exchange/permissions-exo/application-rbac)

### Sending domain and verification

Use a dedicated mailbox on a verified company domain. With Graph, the sender is `GRAPH_SENDER`. With SMTP, set `MAIL_FROM_ADDRESS` to an address authorized by the relay.

Publish the SPF and DKIM records specified by your sending service. Configure DMARC for the domain shown in the **From** header and verify alignment for at least one passing SPF or DKIM result. Follow your provider’s domain configuration if you use a subdomain. [Microsoft 365 email authentication](https://learn.microsoft.com/defender-office-365/email-authentication-about)

Send a clearly labeled invitation to a pilot mailbox, then inspect the message headers and folder placement. **Accepted by channel** means Graph or SMTP accepted the send request. The final folder depends on the recipient’s mail filters and rules. [Exchange Online message trace](https://learn.microsoft.com/exchange/monitoring/trace-an-email-message/message-trace-modern-eac)

<a name="modèles-et-génération-assistée"></a>

## Templates and assisted drafting

Templates have a name, subject, and plain-text body. To generate a draft, configure `OPENAI_API_KEY` and, if needed, `OPENAI_MODEL`. The editor sends the instructions entered in the AI field and the selected language to OpenAI. Review the draft before saving it.

An email campaign copies its template. It supports up to 500 unique addresses and requires confirmation before sending. Delivery status is available for each recipient. Review uncertain results before resending.

## Training and invitations

A training campaign stores a copy of the exercise and the targeted groups. Each learner receives one assignment even when they belong to multiple targeted groups. Reports show assignments, exercises opened, answers submitted, and correct answers. Submission records the date and the quiz result.

Use the training campaign details to send an invitation through SMTP or Graph. The message uses `APP_URL` to direct participants to **My training**.
