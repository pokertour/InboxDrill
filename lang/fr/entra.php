<?php

return [
    'guide' => 'Guide Microsoft Entra',
    'title' => 'Configurer Microsoft Entra',
    'intro' => 'Utilisez une inscription d’application distincte pour chaque usage. L’import et le SSO peuvent être activés indépendamment du canal d’envoi Graph.',
    'directory' => 'Importer les comptes et les groupes',
    'sso' => 'Connexion unique Microsoft (SSO)',
    'indicator_help' => 'Le statut indique si les variables attendues sont présentes. Utilisez la dernière étape pour vérifier l’accès à votre tenant.',
    'open_portal' => 'Ouvrir le portail Entra',
    'directory_steps' => [
        'portal' => [
            'Inscrire une application dédiée',
            'Dans Microsoft Entra ID → Inscriptions d’applications → Nouvelle inscription, nommez l’application InboxDrill Annuaire et choisissez les comptes de cet annuaire uniquement. Laissez l’URI de redirection vide. Dans Vue d’ensemble, notez les ID de l’annuaire (tenant) et de l’application (client).',
        ],
        'permissions' => [
            'Autoriser la lecture dans Microsoft Graph',
            'Dans Autorisations de l’API → Ajouter une autorisation → Microsoft Graph → Autorisations d’application, ajoutez User.Read.All. Pour lire aussi les membres des groupes, ajoutez GroupMember.Read.All. Demandez à un administrateur habilité d’accorder le consentement pour le tenant.',
        ],
        'secret' => [
            'Créer un secret client',
            'Dans Certificats et secrets → Nouveau secret client, choisissez une expiration conforme à votre politique. Copiez la valeur au moment de la création et conservez-la dans le gestionnaire de secrets de votre déploiement.',
        ],
        'environment' => [
            'Configurer InboxDrill',
            'Renseignez les trois variables suivantes sur le serveur. Avec Docker Compose, mettez à jour le fichier .env de déploiement, puis relancez docker compose up -d pour appliquer la configuration.',
        ],
        'verify' => [
            'Tester sur un groupe pilote',
            'Dans Entra → Groupes, relevez l’ID objet du groupe. Dans InboxDrill → Groupes, enregistrez cet ID sur un groupe local, puis lancez Synchroniser. Vérifiez les comptes dans Utilisateurs. L’import global est disponible depuis Importer des comptes. Chaque opération traite jusqu’à 500 comptes actifs. La synchronisation concerne les membres directs du groupe.',
        ],
    ],
    'sso_steps' => [
        'portal' => [
            'Inscrire une application pour la connexion',
            'Dans Microsoft Entra ID → Inscriptions d’applications → Nouvelle inscription, nommez l’application InboxDrill SSO. Choisissez les comptes de cet annuaire uniquement, puis notez les ID du tenant et du client dans Vue d’ensemble.',
        ],
        'redirect' => [
            'Enregistrer l’URI de redirection Web',
            'Dans Authentification → Ajouter une plateforme → Web, ajoutez l’adresse ci-dessous. Elle est calculée depuis APP_URL. En production, APP_URL doit correspondre à l’adresse HTTPS utilisée par les utilisateurs.',
        ],
        'secret' => [
            'Créer le secret de connexion',
            'Dans Certificats et secrets → Nouveau secret client, créez un secret pour cette application et enregistrez sa valeur dans le gestionnaire de secrets. InboxDrill utilise OpenID Connect pour la connexion.',
        ],
        'environment' => [
            'Configurer le SSO dans InboxDrill',
            'Renseignez les variables ci-dessous sur le serveur de déploiement, puis appliquez la configuration comme pour l’annuaire.',
        ],
        'verify' => [
            'Associer et tester un compte',
            'Connectez-vous d’abord avec un compte InboxDrill, ouvrez Mon compte, puis associez Microsoft Entra. Déconnectez-vous et testez Continuer avec Microsoft Entra ID. Pour un compte récemment importé, configurez d’abord son accès local depuis Utilisateurs.',
        ],
    ],
    'directory_environment' => "ENTRA_DIRECTORY_TENANT_ID=\nENTRA_DIRECTORY_CLIENT_ID=\nENTRA_DIRECTORY_CLIENT_SECRET=",
    'sso_environment' => "MICROSOFT_SSO_TENANT=\nMICROSOFT_SSO_CLIENT_ID=\nMICROSOFT_SSO_CLIENT_SECRET=",
    'help' => 'Résoudre un échec de configuration',
    'directory_help' => 'Import refusé avec HTTP 401 ou 403 ? Vérifiez le tenant, la date d’expiration du secret, les autorisations d’application Microsoft Graph et le consentement administrateur.',
    'sso_help' => 'Erreur AADSTS50011 ? Comparez l’URI Web enregistrée dans Entra à celle affichée ci-dessus, y compris le protocole, le domaine et le chemin.',
    'registration_docs' => 'Documentation Entra sur les inscriptions',
    'permission_docs' => 'Documentation Microsoft Graph sur les autorisations',
];
