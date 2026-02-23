<?php
/**
 * Configuration générale de l'application
 */

// Configuration de l'environnement
define('ENVIRONMENT', 'development'); // development | production

// Configuration de l'application
define('APP_NAME', 'Cinema Reservation');
define('APP_URL', 'http://localhost:8000');

// Configuration des sessions
define('SESSION_LIFETIME', 3600); // 1 heure en secondes
define('SESSION_NAME', 'CINEMA_SESSION');

// Configuration "Remember Me"
define('REMEMBER_ME_COOKIE', 'remember_token');
define('REMEMBER_ME_LIFETIME', 2592000); // 30 jours en secondes

// Configuration des rôles
define('ROLE_USER', 'user');
define('ROLE_ADMIN', 'admin');

// Configuration des chemins
define('ROOT_PATH', __DIR__ . '/..');
define('VIEWS_PATH', ROOT_PATH . '/app/Views');
define('PUBLIC_PATH', ROOT_PATH . '/public');

// Configuration des erreurs
if (ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Configuration de la session
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Mettre à 1 en HTTPS
