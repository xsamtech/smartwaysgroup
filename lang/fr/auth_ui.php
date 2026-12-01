<?php

return [
    'login_identifier' => 'Adresse e-mail, téléphone ou nom d\'utilisateur',
    'token' => 'Code à six chiffres',
    'reset_subject' => 'Réinitialisation du mot de passe',
    'code_message' => 'Votre code de réinitialisation est :code.',
    'code_expiry' => 'Le code expire après :minutes minutes.',
    'javascript' => 'Activez JavaScript pour utiliser ce formulaire.',
    'forgot' => 'Mot de passe oublié ?',
    'back_to_login' => 'Retour à la connexion',
    'create_account' => 'Créer un compte',
    'remember' => 'Se souvenir de moi',
    'show_password' => 'Afficher le mot de passe',
    'hide_password' => 'Masquer le mot de passe',
    'password_confirmation' => 'Confirmer le mot de passe',
    'link_sent' => 'Si un compte actif correspond à cette adresse, un code vous sera envoyé.',
    'invalid_token' => 'Ce code est invalide ou a expiré.',
    'password_updated' => 'Votre mot de passe a été modifié. Connectez-vous avec le nouveau mot de passe.',
    'screens' => [
        'login' => [
            'title' => 'Connexion',
            'description' => 'Connectez-vous à votre espace d’administration.',
            'submit' => 'Se connecter',
        ],
        'register' => [
            'title' => 'Créer un compte',
            'description' => 'Configurez le premier compte administrateur.',
            'submit' => 'Créer le compte',
        ],
        'forgot' => [
            'title' => 'Mot de passe oublié',
            'description' => 'Saisissez votre adresse e-mail pour recevoir un code de réinitialisation.',
            'submit' => 'Envoyer le code',
        ],
        'reset' => [
            'title' => 'Réinitialiser le mot de passe',
            'description' => 'Choisissez un nouveau mot de passe pour votre compte.',
            'submit' => 'Modifier le mot de passe',
        ],
    ],
    'errors' => [
        '403' => [
            'title' => 'Accès interdit',
            'description' => 'Vous ne pouvez pas accéder à cette page.',
        ],
        '404' => [
            'title' => 'Page introuvable',
            'description' => 'La page demandée est introuvable.',
        ],
        '419' => [
            'title' => 'Session expirée',
            'description' => 'Ouvrez à nouveau le formulaire, puis réessayez.',
        ],
        '429' => [
            'title' => 'Trop de tentatives',
            'description' => 'Patientez un instant avant de réessayer.',
        ],
        '500' => [
            'title' => 'Erreur du serveur',
            'description' => 'Une erreur est survenue. Réessayez dans quelques instants.',
        ],
        '503' => [
            'title' => 'Service indisponible',
            'description' => 'Le service est temporairement indisponible.',
        ],
        'default' => [
            'title' => 'Une erreur est survenue',
            'description' => 'La demande n’a pas pu être traitée.',
        ],
    ],
];
