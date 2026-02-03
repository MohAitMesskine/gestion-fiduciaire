<?php

/**
 * CONFIGURATION CORS (Cross-Origin Resource Sharing)
 * 
 * CORS permet à votre frontend (React sur localhost:3000) de communiquer
 * avec votre backend (Laravel sur localhost:8000).
 * 
 * Sans cette configuration, le navigateur bloquerait les requêtes
 * car elles viennent d'un domaine différent (problème de sécurité).
 */

return [

    /*
    |--------------------------------------------------------------------------
    | Chemins autorisés
    |--------------------------------------------------------------------------
    |
    | Quels endpoints de l'API sont accessibles depuis d'autres domaines
    | '*' = tous les endpoints de l'API
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    /*
    |--------------------------------------------------------------------------
    | Méthodes HTTP autorisées
    |--------------------------------------------------------------------------
    |
    | Quelles méthodes HTTP sont autorisées (GET, POST, PUT, DELETE, etc.)
    */

    'allowed_methods' => ['*'],

    /*
    |--------------------------------------------------------------------------
    | Origines autorisées
    |--------------------------------------------------------------------------
    |
    | Quels domaines peuvent accéder à votre API
    | 'http://localhost:3000' = Votre application React/NextJS
    | En production, remplacez par votre vrai domaine
    */

    'allowed_origins' => [
        'http://localhost:3000',    // Frontend NextJS en développement
        'http://127.0.0.1:3000',    // Alternative localhost
    ],

    /*
    |--------------------------------------------------------------------------
    | Patterns d'origines autorisées
    |--------------------------------------------------------------------------
    |
    | Utilise des expressions régulières pour autoriser plusieurs domaines
    */

    'allowed_origins_patterns' => [],

    /*
    |--------------------------------------------------------------------------
    | Headers autorisés
    |--------------------------------------------------------------------------
    |
    | Quels headers HTTP peuvent être envoyés dans les requêtes
    | '*' = tous les headers
    */

    'allowed_headers' => ['*'],

    /*
    |--------------------------------------------------------------------------
    | Headers exposés
    |--------------------------------------------------------------------------
    |
    | Quels headers de réponse le frontend peut lire
    */

    'exposed_headers' => [],

    /*
    |--------------------------------------------------------------------------
    | Durée du cache (max_age)
    |--------------------------------------------------------------------------
    |
    | Combien de temps (en secondes) le navigateur peut mettre en cache
    | la réponse CORS (0 = pas de cache)
    */

    'max_age' => 0,

    /*
    |--------------------------------------------------------------------------
    | Credentials
    |--------------------------------------------------------------------------
    |
    | Autoriser l'envoi de cookies et credentials
    | (nécessaire si vous utilisez des sessions ou authentification)
    */

    'supports_credentials' => false,

];
