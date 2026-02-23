<?php

class UserController {
    private $userModel;

    public function __construct() {
        requireLogin();
        $this->userModel = new User();
    }

    public function profile() {
        $user = $this->userModel->findById(getUserId());
        require VIEWS_PATH . '/user/profile.php';
    }

    public function edit() {
        $user = $this->userModel->findById(getUserId());

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            checkCSRF('profile/edit');

            $nom      = sanitize($_POST['nom'] ?? '');
            $prenom   = sanitize($_POST['prenom'] ?? '');
            $email    = sanitize($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm  = $_POST['password_confirm'] ?? '';

            if (empty($nom) || empty($prenom) || empty($email)) {
                flash('error', 'Nom, prénom et email sont obligatoires.');
                require VIEWS_PATH . '/user/edit.php';
                return;
            }

            if (!validateEmail($email)) {
                flash('error', 'Adresse email invalide.');
                require VIEWS_PATH . '/user/edit.php';
                return;
            }

            // Vérifier que l'email n'est pas déjà pris par un autre
            $existing = $this->userModel->findByEmail($email);
            if ($existing && $existing['id'] != getUserId()) {
                flash('error', 'Cet email est déjà utilisé par un autre compte.');
                require VIEWS_PATH . '/user/edit.php';
                return;
            }

            $data = [
                'nom'    => $nom,
                'prenom' => $prenom,
                'email'  => $email,
            ];

            if (!empty($password)) {
                if ($password !== $confirm) {
                    flash('error', 'Les mots de passe ne correspondent pas.');
                    require VIEWS_PATH . '/user/edit.php';
                    return;
                }
                if (strlen($password) < 6) {
                    flash('error', 'Le mot de passe doit contenir au moins 6 caractères.');
                    require VIEWS_PATH . '/user/edit.php';
                    return;
                }
                $data['password'] = password_hash($password, PASSWORD_DEFAULT);
            }

            if ($this->userModel->update(getUserId(), $data)) {
                $_SESSION['user_nom']    = $nom;
                $_SESSION['user_prenom'] = $prenom;
                $_SESSION['user_email']  = $email;
                flash('success', 'Profil mis à jour avec succès.');
                redirect('profile');
            } else {
                flash('error', 'Erreur lors de la mise à jour.');
                require VIEWS_PATH . '/user/edit.php';
            }
        } else {
            require VIEWS_PATH . '/user/edit.php';
        }
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            checkCSRF('profile');

            if ($this->userModel->delete(getUserId())) {
                session_unset();
                session_destroy();
                session_start();
                flash('success', 'Votre compte a été supprimé avec succès.');
                redirect('login');
            } else {
                flash('error', 'Erreur lors de la suppression du compte.');
                redirect('profile');
            }
        } else {
            require VIEWS_PATH . '/user/delete.php';
        }
    }
}
