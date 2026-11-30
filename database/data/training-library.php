<?php

$exercises = [
    [
        'Microsoft 365 · Alerte de connexion',
        'Vous consultez un exercice sur une alerte de connexion inattendue. La notification renvoie vers un site dont vous ne reconnaissez pas le domaine.',
        'Comment vérifier l’alerte ?',
        ['Suivre le lien de la notification', 'Ouvrir le portail connu et vérifier l’activité de connexion', 'Répondre avec son mot de passe'],
        1,
        'Ouvrez le portail Microsoft depuis votre favori habituel. En cas de doute, signalez la notification à votre équipe de sécurité.',
        'Microsoft 365 · Sign-in alert',
        'In this exercise, an unexpected sign-in alert points to an unfamiliar domain.',
        'How should you verify the alert?',
        ['Follow the notification link', 'Open the known portal and check sign-in activity', 'Reply with your password'],
        'Open the Microsoft portal from your usual bookmark. If unsure, report the notification to your security team.',
    ],
    [
        'Google Workspace · Partage de document',
        'Dans cet exercice, un partage inattendu vous demande d’autoriser une application à lire vos fichiers. Vous ne connaissez pas son éditeur.',
        'Quelle action limite le risque ?',
        ['Vérifier le partage dans Drive et contacter l’expéditeur via un canal connu', 'Accepter l’accès en lecture', 'Transférer le lien à un collègue'],
        0,
        'Une autorisation OAuth peut donner accès aux fichiers. Vérifiez le partage et l’identité de l’éditeur avant toute autorisation.',
        'Google Workspace · Shared document',
        'In this exercise, an unexpected share asks you to grant an app access to your files. You do not recognize its publisher.',
        'Which action reduces the risk?',
        ['Verify the share in Drive and contact the sender through a known channel', 'Grant read access', 'Forward the link to a colleague'],
        'An OAuth grant can expose files. Verify the share and the app publisher before granting any access.',
    ],
    [
        'GitHub · Accès à une organisation',
        'Dans cet exercice, une demande d’accès à une organisation GitHub vous invite à saisir un jeton personnel sur un site tiers.',
        'Comment traiter cette demande ?',
        ['Utiliser un jeton de courte durée', 'Demander le jeton d’un collègue', 'Vérifier la demande dans GitHub et protéger ses jetons'],
        2,
        'Un jeton personnel doit rester secret. Consultez les notifications et paramètres de GitHub depuis votre adresse habituelle.',
        'GitHub · Organization access',
        'In this exercise, a GitHub organization access request asks for a personal token on a third-party site.',
        'How should you handle the request?',
        ['Use a short-lived token', 'Ask a colleague for their token', 'Verify the request in GitHub and protect your tokens'],
        'A personal access token must remain secret. Use your usual GitHub address to check notifications and settings.',
    ],
    [
        'GitLab · Notification de pipeline',
        'Dans cet exercice, un message lié à un pipeline demande de copier une variable CI dans un formulaire externe.',
        'Où vérifier la notification ?',
        ['Dans le dépôt GitLab attendu, via votre adresse habituelle', 'Dans le formulaire externe', 'Dans une réponse au message contenant la variable'],
        0,
        'Consultez les détails du pipeline dans GitLab. Traitez les variables CI comme des secrets et signalez la demande externe.',
        'GitLab · Pipeline notification',
        'In this exercise, a pipeline message asks you to copy a CI variable into an external form.',
        'Where should you verify the notification?',
        ['In the expected GitLab project, using your usual address', 'In the external form', 'By replying with the variable'],
        'Review the pipeline details in GitLab. Treat CI variables as secrets and report the external request.',
    ],
    [
        'Authentification multifacteur · Demande inattendue',
        'Dans cet exercice, votre téléphone affiche plusieurs demandes de validation alors que vous ne tentez pas de vous connecter.',
        'Comment réagir ?',
        ['Valider pour faire cesser les notifications', 'Refuser et signaler les demandes', 'Communiquer le code à une personne qui vous contacte'],
        1,
        'Refusez les demandes MFA inattendues. Vérifiez votre activité de connexion depuis un service connu et contactez le support.',
        'Multifactor authentication · Unexpected prompt',
        'In this exercise, your phone receives repeated approval requests while you are not signing in.',
        'How should you respond?',
        ['Approve to stop the notifications', 'Deny and report the requests', 'Share the code with someone who contacts you'],
        'Deny unexpected MFA prompts. Check your sign-in activity through a known service and contact support.',
    ],
    [
        'Code QR · Destination inconnue',
        'Dans cet exercice, un code QR affiché dans un lieu public prétend ouvrir un formulaire de service interne.',
        'Comment vérifier sa destination ?',
        ['Saisir les identifiants si la page utilise HTTPS', 'Scanner et télécharger le fichier proposé', 'Retrouver le formulaire via le portail interne connu'],
        2,
        'HTTPS ne confirme pas l’identité de l’organisation. Retrouvez le service dans l’annuaire ou le portail interne.',
        'QR code · Unknown destination',
        'In this exercise, a QR code in a public space claims to open an internal service form.',
        'How should you verify the destination?',
        ['Enter credentials if the page uses HTTPS', 'Scan and download the suggested file', 'Find the form through the known internal portal'],
        'HTTPS does not establish the organization’s identity. Find the service through your internal portal or directory.',
    ],
];

$modules = [];
foreach ($exercises as [$title, $body, $question, $options, $answer, $explanation, $enTitle, $enBody, $enQuestion, $enOptions, $enExplanation]) {
    $modules[] = ['title' => $title, 'locale' => 'fr', 'lesson' => compact('body', 'question', 'options', 'answer', 'explanation')];
    $modules[] = ['title' => $enTitle, 'locale' => 'en', 'lesson' => [
        'body' => $enBody, 'question' => $enQuestion, 'options' => $enOptions, 'answer' => $answer, 'explanation' => $enExplanation,
    ]];
}

return $modules;
