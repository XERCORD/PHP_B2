<?php
/**
 * Point d'entrée unique de l'application
 * Toutes les requêtes passent par ce fichier
 */

// Configuration (doit être chargée AVANT session_start)
require_once __DIR__ . '/config/config.php';

session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/security.php';

// Autoloader
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/app/Controllers/',
        __DIR__ . '/app/Models/',
    ];
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Vérification du "remember me"
if (!isLoggedIn() && isset($_COOKIE[REMEMBER_ME_COOKIE])) {
    $userModel = new User();
    $user = $userModel->findByRememberToken($_COOKIE[REMEMBER_ME_COOKIE]);
    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_nom'] = $user['nom'];
        $_SESSION['user_prenom'] = $user['prenom'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['last_activity'] = time();
    } else {
        setcookie(REMEMBER_ME_COOKIE, '', time() - 3600, '/');
    }
}

// Parsing de l'URL robuste
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$basePath = dirname($_SERVER['SCRIPT_NAME']);
if ($basePath === '/' || $basePath === '\\' || $basePath === '.') {
    $basePath = '';
}
$route = trim(str_replace($basePath, '', $uri), '/');

// Nettoyage de la route
$route = $route ?: 'films';

// Inclusion du fichier de routes
require_once __DIR__ . '/config/routes.php';
