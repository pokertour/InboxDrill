<?php

return [
    'guide' => 'Microsoft Entra guide',
    'title' => 'Set up Microsoft Entra',
    'intro' => 'Use a separate app registration for each purpose. Directory import and SSO can be enabled independently of Graph email delivery.',
    'directory' => 'Import users and groups',
    'sso' => 'Microsoft single sign-on (SSO)',
    'indicator_help' => 'The status indicates whether the expected variables are present. Use the last step to verify access to your tenant.',
    'open_portal' => 'Open the Entra portal',
    'directory_steps' => [
        'portal' => [
            'Register a dedicated application',
            'In Microsoft Entra ID → App registrations → New registration, name the app InboxDrill Directory and select accounts in this organizational directory only. Leave the redirect URI blank. In Overview, note the directory (tenant) and application (client) IDs.',
        ],
        'permissions' => [
            'Grant Microsoft Graph read access',
            'In API permissions → Add a permission → Microsoft Graph → Application permissions, add User.Read.All. To read group members, add GroupMember.Read.All. Have an authorized administrator grant consent for the tenant.',
        ],
        'secret' => [
            'Create a client secret',
            'In Certificates & secrets → New client secret, choose an expiry that complies with your policy. Copy the value when you create it and store it in your deployment secret manager.',
        ],
        'environment' => [
            'Configure InboxDrill',
            'Set the three variables below on the server. With Docker Compose, update the deployment .env file and run docker compose up -d to apply the configuration.',
        ],
        'verify' => [
            'Test with a pilot group',
            'In Entra → Groups, find the group object ID. In InboxDrill → Groups, save that ID on a local group and choose Synchronize. Check the accounts under Users. Use Import accounts for a directory-wide import. Each operation processes up to 500 active accounts. Group synchronization covers direct members.',
        ],
    ],
    'sso_steps' => [
        'portal' => [
            'Register an application for sign-in',
            'In Microsoft Entra ID → App registrations → New registration, name the app InboxDrill SSO. Choose accounts in this organizational directory only, then note the tenant and client IDs in Overview.',
        ],
        'redirect' => [
            'Register the Web redirect URI',
            'In Authentication → Add a platform → Web, enter the address below. It is generated from APP_URL. In production, APP_URL must be the HTTPS address that users open.',
        ],
        'secret' => [
            'Create a sign-in secret',
            'In Certificates & secrets → New client secret, create a secret for this app and save its value in your secret manager. InboxDrill uses OpenID Connect for sign-in.',
        ],
        'environment' => [
            'Configure SSO in InboxDrill',
            'Set the variables below on the deployment server and apply the configuration as you did for the directory.',
        ],
        'verify' => [
            'Link and test a user account',
            'Sign in with an InboxDrill account first, open My account and link Microsoft Entra. Sign out and test Continue with Microsoft Entra ID. For a newly imported account, set up local access under Users first.',
        ],
    ],
    'directory_environment' => "ENTRA_DIRECTORY_TENANT_ID=\nENTRA_DIRECTORY_CLIENT_ID=\nENTRA_DIRECTORY_CLIENT_SECRET=",
    'sso_environment' => "MICROSOFT_SSO_TENANT=\nMICROSOFT_SSO_CLIENT_ID=\nMICROSOFT_SSO_CLIENT_SECRET=",
    'help' => 'Troubleshoot setup',
    'directory_help' => 'Import rejected with HTTP 401 or 403? Check the tenant, client secret expiry, Microsoft Graph application permissions and admin consent.',
    'sso_help' => 'AADSTS50011 error? Compare the Web redirect URI in Entra to the address above, including the scheme, domain and path.',
    'registration_docs' => 'Entra app registration documentation',
    'permission_docs' => 'Microsoft Graph permissions documentation',
];
