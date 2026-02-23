<?php
/**
 * Fonctions utilitaires
 */

/**
 * Redirige vers une URL
 */
function redirect($url) {
    header("Location: " . APP_URL . "/" . ltrim($url, '/'));
    exit;
}

/**
 * Stocke un message flash en session
 */
function flash($type, $message) {
    $_SESSION['flash'][$type] = $message;
}

/**
 * Récupère et supprime un message flash
 */
function getFlash($type) {
    if (isset($_SESSION['flash'][$type])) {
        $message = $_SESSION['flash'][$type];
        unset($_SESSION['flash'][$type]);
        return $message;
    }
    return null;
}

/**
 * Vérifie si l'utilisateur est connecté
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Vérifie si l'utilisateur est admin
 */
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === ROLE_ADMIN;
}

/**
 * Récupère l'ID de l'utilisateur connecté
 */
function getUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Formate une date pour l'affichage
 */
function formatDate($date) {
    $ts = strtotime($date);
    if (!$ts) return $date;
    return date('d/m/Y', $ts);
}

/**
 * Formate une date et heure pour l'affichage
 */
function formatDateTime($datetime) {
    $ts = strtotime($datetime);
    if (!$ts) return $datetime;
    return date('d/m/Y à H:i', $ts);
}

/**
 * Retourne l'ancien input d'un formulaire (pour repopuler après erreur)
 */
function old($key, $default = '') {
    return e($_POST[$key] ?? $default);
}
