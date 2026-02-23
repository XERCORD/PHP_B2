# CinéRésa - Application de Réservation de Places de Cinéma

Application web de réservation de places de cinéma développée en PHP natif avec architecture MVC.

## Prérequis

- PHP 7.4+
- MySQL 5.7+ (ou MariaDB)
- Serveur web Apache (XAMPP/WAMP) ou PHP built-in server

## Installation

### 1. Cloner le projet

```bash
git clone <url-du-repo>
```

### 2. Configurer la base de données

Importer le fichier `database/schema.sql` dans MySQL :

- Via phpMyAdmin : sélectionner **Importer** → choisir `database/schema.sql`
- Ou en ligne de commande :

```bash
mysql -u root -p < database/schema.sql
```

Le script crée automatiquement la base `cinema_reservation` avec les tables et données de test.

### 3. Configurer la connexion

Éditer `config/database.php` :

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'cinema_reservation');
define('DB_USER', 'root');
define('DB_PASS', '');  // votre mot de passe MySQL
```

### 4. Configurer l'URL

Éditer `config/config.php` et adapter `APP_URL` :

```php
// Serveur PHP intégré
define('APP_URL', 'http://localhost:8000');

// Ou si dans htdocs/cinema avec Apache
define('APP_URL', 'http://localhost/cinema');
```

### 5. Lancer l'application

```bash
php -S localhost:8000 router.php
```

Puis ouvrir `http://localhost:8000` dans le navigateur.

## Comptes de test

| Email             | Mot de passe | Rôle          |
|-------------------|-------------|---------------|
| admin@cinema.com  | admin123    | Administrateur|
| user@cinema.com   | admin123    | Utilisateur   |

## Structure MVC

```
projet-php/
├── index.php                    # Point d'entrée unique (front controller)
├── router.php                   # Routeur pour le serveur PHP intégré
├── config/
│   ├── config.php              # Configuration générale
│   ├── database.php            # Connexion PDO MySQL
│   └── routes.php              # Définition et résolution des routes
├── app/
│   ├── Controllers/            # CONTRÔLEURS (logique métier)
│   │   ├── AuthController.php
│   │   ├── UserController.php
│   │   ├── FilmController.php
│   │   ├── SeanceController.php
│   │   ├── ReservationController.php
│   │   └── AdminController.php
│   ├── Models/                 # MODÈLES (accès BDD via PDO)
│   │   ├── Model.php           # Classe abstraite de base
│   │   ├── User.php
│   │   ├── Film.php
│   │   ├── Salle.php
│   │   ├── Seance.php
│   │   ├── Reservation.php
│   │   └── Place.php
│   └── Views/                  # VUES (affichage HTML)
│       ├── layouts/layout.php
│       ├── auth/
│       ├── films/
│       ├── seances/
│       ├── reservations/
│       ├── user/
│       ├── admin/
│       └── errors/
├── includes/
│   ├── functions.php           # Fonctions utilitaires
│   └── security.php            # Sécurité (CSRF, XSS, sessions)
├── public/css/style.css        # Feuille de style
└── database/schema.sql         # Script SQL complet
```

## Fonctionnalités

### Authentification et comptes
- Inscription avec validation des données
- Connexion sécurisée avec sessions PHP
- Option "Se souvenir de moi" (cookie + token en BDD)
- Déconnexion avec destruction de session
- Modification du profil (nom, prénom, email, mot de passe)
- Suppression du compte avec confirmation

### Réservations
- Affichage des films à l'affiche
- Affichage des séances d'un film (date, heure, salle, places restantes)
- Réservation de 1 à 10 places avec calcul du prix total
- Vérification de la disponibilité avant réservation (transaction SQL)
- Consultation et annulation des réservations
- Obligation d'être connecté pour réserver

### Administration (bonus)
- Deux rôles : utilisateur et administrateur
- CRUD complet des films
- CRUD complet des séances
- Gestion des réservations (consultation, suppression)
- Gestion des utilisateurs (consultation, suppression)
- Protection : un utilisateur ne peut pas accéder à l'administration

## Sécurité

- **Injections SQL** : requêtes préparées PDO obligatoires dans tous les modèles
- **XSS** : échappement systématique avec `htmlspecialchars()` dans toutes les vues
- **Mots de passe** : hashés avec `password_hash()` / vérifiés avec `password_verify()`
- **CSRF** : tokens dans tous les formulaires POST, vérifiés côté serveur
- **Sessions** : expiration après 1h d'inactivité, régénération d'ID à la connexion
- **Validation** : toutes les données utilisateur sont validées et nettoyées
- **Aucune requête SQL dans les vues**

## Contraintes techniques respectées

- PHP sans framework
- Architecture MVC obligatoire
- Base de données MySQL
- Accès aux données via PDO
- Aucune requête SQL dans les vues
