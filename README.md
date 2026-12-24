# Rental Cars API

API Laravel 13 / PHP 8.4 pour la gestion d'une flotte de location à Kinshasa.

## Installation
```bash
composer install
copy .env.example .env
php artisan key:generate
# créer location_voiture dans MySQL 8 (utf8mb4)
php artisan migrate
php artisan db:seed
php artisan serve
```

Avant le premier seed, renseigner facultativement `INITIAL_ADMIN_NAME`, `INITIAL_ADMIN_EMAIL` et `INITIAL_ADMIN_PASSWORD` dans l'environnement pour créer le premier administrateur. Ne jamais versionner ces secrets.

## Dépendances principales
Laravel Sanctum 4.5, Spatie Laravel Permission 8, Spatie Activitylog 5, BCMath (calcul monétaire sans flottants).

## API v1
Auth login/me/logout ; catalogue public et disponibilité ; CRUD véhicules, clients, chauffeurs et grilles tarifaires ; réservations, transitions d'état et paiements. Dates persistées UTC ; fuseau métier Africa/Kinshasa. Montants DECIMAL et snapshots tarifaires persistés.

## Installation sur une base neuve
Exécuter `php artisan migrate` puis `php artisan db:seed`. Ne jamais exécuter `migrate:fresh` sur une base contenant des données métier.
