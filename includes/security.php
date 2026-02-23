<?php
/**
 * Fonctions de sécurité
 */

/**
 * Échappe les données pour éviter les attaques XSS
 */
function e($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Génère un token CSRF et le stocke en session
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Retourne un champ HTML hidden contenant le token CSRF
 */
function csrfField() {
    return '<input type="hidden" name="csrf_token" value="' . generateCSRFToken() . '">';
}

/**
 * Vérifie un token CSRF - retourne true si valide
 */
function verifyCSRFToken($token = null) {
    if ($token === null) {
        $token = $_POST['csrf_token'] ?? '';
    }
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Vérifie le CSRF et redirige si invalide
 */
function checkCSRF($redirectTo = 'films') {
    if (!verifyCSRFToken()) {
        flash('error', 'Token de sécurité invalide. Veuillez réessayer.');
        redirect($redirectTo);
        exit;
    }
}

/**
 * Valide un email
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Nettoie une chaîne de caractères
 */
function sanitize($string) {
    return trim(strip_tags($string ?? ''));
}

/**
 * Vérifie l'expiration de la session
 */
function checkSessionExpiration() {
    if (isset($_SESSION['last_activity'])) {
        if (time() - $_SESSION['last_activity'] > SESSION_LIFETIME) {
            session_unset();
            session_destroy();
            session_start();
            flash('error', 'Votre session a expiré. Veuillez vous reconnecter.');
            redirect('login');
            exit;
        }
    }
    $_SESSION['last_activity'] = time();
}

/**
 * Vérifie si l'utilisateur doit être connecté
 */
function requireLogin() {
    if (!isLoggedIn()) {
        flash('error', 'Vous devez être connecté pour accéder à cette page.');
        redirect('login');
        exit;
    }
    checkSessionExpiration();
}

/**
 * Vérifie si l'utilisateur doit être admin
 */
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        flash('error', 'Accès refusé. Vous devez être administrateur.');
        redirect('films');
        exit;
    }
}
