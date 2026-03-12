# Gestion de Réservations – Établissement Scolaire

![Laravel](https://img.shields.io/badge/Laravel-12.54.1-ff2d20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3.6-777bb4?logo=php&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952b3?logo=bootstrap&logoColor=white)
![Licence MIT](https://img.shields.io/badge/Licence-MIT-2ea44f)

Description courte : application web pour planifier et gérer les réservations de salles et de matériel pédagogique dans un établissement scolaire. Planning public, espace enseignant, et gestion par responsable de formation.

## Fonctionnalités

- Planning public des salles (sans authentification).
- Authentification des enseignants (inscription/connexion).
- Création, modification et suppression des réservations.
- Vérification automatique des conflits de créneaux.
- Espace personnel pour consulter ses réservations.
- Espace responsable de formation pour gérer l’équipe.
- Interface moderne (Material Design, responsive, animations légères).

## Installation

Prérequis
- PHP >= 8.1
- Composer
- MySQL ou MariaDB
- Node.js et npm

Étapes
1. Cloner le dépôt.
   ```bash
   git clone https://github.com/votre-repo/gestion-reservations.git
   cd gestion-reservations
   ```
2. Installer les dépendances PHP.
   ```bash
   composer install
   ```
3. Installer les dépendances front-end et compiler les assets.
   ```bash
   npm install
   npm run build
   ```
4. Configurer l’environnement.
   ```bash
   cp .env.example .env
   ```
   Puis éditer les paramètres de base de données :
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=etablissement
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. Générer la clé d’application.
   ```bash
   php artisan key:generate
   ```
6. Lancer les migrations.
   ```bash
   php artisan migrate
   ```
7. (Optionnel) Ajouter des données de test.
   ```bash
   php artisan db:seed
   ```
8. Démarrer le serveur de développement.
   ```bash
   php artisan serve
   ```

## Utilisation

Exemples basiques
- Accéder au planning public : `http://localhost:8000/planning`
- Créer un compte enseignant puis se connecter.
- Réserver une salle ou du matériel selon la disponibilité.

Commandes principales
- `php artisan serve`
- `php artisan migrate`
- `php artisan db:seed`
- `npm run build`

## Structure du projet

```
app/
  Http/Controllers/       Contrôleurs (Auth, Planning, Reservation, Responsable)
  Models/                 Modèles Eloquent (Enseignant, Salle, Materiel, Formation, Reservation)
bootstrap/
config/
database/
  migrations/             Migrations Laravel
  seeders/                Seeders pour données de test
public/
resources/
  css/                    Styles
  js/                     Scripts JavaScript
  views/                  Vues Blade
    auth/                 Authentification
    reservations/         Création, édition, liste
    responsable/          Espace responsable
    planning.blade.php    Planning public
routes/
  web.php                 Définition des routes
```

## Technologies

- Framework : Laravel 12.54.1
- Langage : PHP 8.3.6
- Base de données : MySQL
- Front-end : Bootstrap 5, Blade, Material Icons, CSS personnalisé
- Outils : Composer, npm, Git

## Auteur / Licence

Auteur : Chris Manuel
Licence : MIT
