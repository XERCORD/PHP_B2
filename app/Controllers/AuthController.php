<?php

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function register() {
        if (isLoggedIn()) {
            redirect('films');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            checkCSRF('register');

            $email    = sanitize($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm  = $_POST['password_confirm'] ?? '';
            $nom      = sanitize($_POST['nom'] ?? '');
            $prenom   = sanitize($_POST['prenom'] ?? '');

            if (empty($email) || empty($password) || empty($nom) || empty($prenom)) {
                flash('error', 'Tous les champs sont obligatoires.');
                require VIEWS_PATH . '/auth/register.php';
                return;
            }

            if (!validateEmail($email)) {
                flash('error', 'Adresse email invalide.');
                require VIEWS_PATH . '/auth/register.php';
                return;
            }

            if (strlen($password) < 6) {
                flash('error', 'Le mot de passe doit contenir au moins 6 caractères.');
                require VIEWS_PATH . '/auth/register.php';
                return;
            }

            if ($password !== $confirm) {
                flash('error', 'Les mots de passe ne correspondent pas.');
                require VIEWS_PATH . '/auth/register.php';
                return;
            }

            if ($this->userModel->findByEmail($email)) {
                flash('error', 'Cet email est déjà utilisé.');
                require VIEWS_PATH . '/auth/register.php';
                return;
            }

            $data = [
                'email'    => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'nom'      => $nom,
                'prenom'   => $prenom,
                'role'     => ROLE_USER,
            ];

            if ($this->userModel->create($data)) {
                flash('success', 'Inscription réussie ! Vous pouvez maintenant vous connecter.');
                redirect('login');
            } else {
                flash('error', 'Erreur lors de l\'inscription. Veuillez réessayer.');
                require VIEWS_PATH . '/auth/register.php';
            }
        } else {
            require VIEWS_PATH . '/auth/register.php';
        }
    }

    public function login() {
        if (isLoggedIn()) {
            redirect('films');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            checkCSRF('login');

            $email    = sanitize($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $remember = isset($_POST['remember']);

            if (empty($email) || empty($password)) {
                flash('error', 'Email et mot de passe requis.');
                require VIEWS_PATH . '/auth/login.php';
                return;
            }

            $user = $this->userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id']      = $user['id'];
                $_SESSION['user_email']   = $user['email'];
                $_SESSION['user_nom']     = $user['nom'];
                $_SESSION['user_prenom']  = $user['prenom'];
                $_SESSION['user_role']    = $user['role'];
                $_SESSION['last_activity'] = time();

                // Régénérer l'ID de session pour éviter le fixation
                session_regenerate_id(true);

                if ($remember) {
                    $token = bin2hex(random_bytes(32));
                    $this->userModel->updateRememberToken($user['id'], $token);
                    setcookie(REMEMBER_ME_COOKIE, $token, time() + REMEMBER_ME_LIFETIME, '/', '', false, true);
                }

                flash('success', 'Bienvenue, ' . e($user['prenom']) . ' !');
                redirect('films');
            } else {
                flash('error', 'Email ou mot de passe incorrect.');
                require VIEWS_PATH . '/auth/login.php';
            }
        } else {
            require VIEWS_PATH . '/auth/login.php';
        }
    }

    public function logout() {
        if (isLoggedIn()) {
            // Supprimer le token en BDD
            $this->userModel->updateRememberToken(getUserId(), null);
        }

        // Supprimer le cookie remember me
        if (isset($_COOKIE[REMEMBER_ME_COOKIE])) {
            setcookie(REMEMBER_ME_COOKIE, '', time() - 3600, '/');
        }

        // Détruire la session et en recréer une pour le flash
        session_unset();
        session_destroy();
        session_start();

        flash('success', 'Déconnexion réussie.');
        redirect('login');
    }
}
