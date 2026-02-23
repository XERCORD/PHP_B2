<?php
/**
 * Définition des routes de l'application
 */

$routes = [
    // Pages publiques
    'films'                     => ['FilmController', 'index'],
    'film'                      => ['FilmController', 'show'],

    // Authentification
    'register'                  => ['AuthController', 'register'],
    'login'                     => ['AuthController', 'login'],
    'logout'                    => ['AuthController', 'logout'],

    // Utilisateur connecté
    'profile'                   => ['UserController', 'profile'],
    'profile/edit'              => ['UserController', 'edit'],
    'profile/delete'            => ['UserController', 'delete'],
    'mes-reservations'          => ['ReservationController', 'index'],

    // Séances et réservations
    'seance'                    => ['SeanceController', 'show'],
    'reservation/create'        => ['ReservationController', 'create'],
    'reservation'               => ['ReservationController', 'show'],
    'reservation/cancel'        => ['ReservationController', 'cancel'],

    // Administration
    'admin'                     => ['AdminController', 'index'],
    'admin/films'               => ['AdminController', 'films'],
    'admin/films/create'        => ['AdminController', 'createFilm'],
    'admin/films/edit'          => ['AdminController', 'editFilm'],
    'admin/films/delete'        => ['AdminController', 'deleteFilm'],
    'admin/seances'             => ['AdminController', 'seances'],
    'admin/seances/create'      => ['AdminController', 'createSeance'],
    'admin/seances/edit'        => ['AdminController', 'editSeance'],
    'admin/seances/delete'      => ['AdminController', 'deleteSeance'],
    'admin/reservations'        => ['AdminController', 'reservations'],
    'admin/reservations/delete' => ['AdminController', 'deleteReservation'],
    'admin/users'               => ['AdminController', 'users'],
    'admin/users/delete'        => ['AdminController', 'deleteUser'],
];

// Recherche de la route - match exact d'abord
$route_found = false;
$controller_name = null;
$method_name = null;

if (isset($routes[$route])) {
    $route_found = true;
    $controller_name = $routes[$route][0];
    $method_name = $routes[$route][1];
} else {
    // Dernier segment = ID numérique ? (ex: film/3, seance/5, reservation/2)
    $lastSlash = strrpos($route, '/');
    if ($lastSlash !== false) {
        $baseRoute = substr($route, 0, $lastSlash);
        $possibleId = substr($route, $lastSlash + 1);
    } else {
        $baseRoute = '';
        $possibleId = $route;
    }

    if (is_numeric($possibleId) && $baseRoute !== '' && isset($routes[$baseRoute])) {
        $route_found = true;
        $controller_name = $routes[$baseRoute][0];
        $method_name = $routes[$baseRoute][1];
        $_GET['id'] = $possibleId;
    } elseif (is_numeric($possibleId) && $baseRoute === '') {
        // Pas de base route, juste un nombre - 404
    } else {
        // Essai simple : premier segment comme route, deuxième comme ID
        $parts = explode('/', $route, 2);
        if (count($parts) === 2 && is_numeric($parts[1]) && isset($routes[$parts[0]])) {
            $route_found = true;
            $controller_name = $routes[$parts[0]][0];
            $method_name = $routes[$parts[0]][1];
            $_GET['id'] = $parts[1];
        }
    }
}

// Exécution du contrôleur
if ($route_found && class_exists($controller_name) && method_exists($controller_name, $method_name)) {
    $controller = new $controller_name();
    $controller->$method_name();
} else {
    http_response_code(404);
    require_once VIEWS_PATH . '/errors/404.php';
}
