# Rental Cars API

API Laravel 13 / PHP 8.4 pour la gestion d'une flotte de location à Kinshasa.

## Installation
```bash
composer install
cp .env.example .env
php artisan key:generate
# créer location_voiture dans MySQL 8 (utf8mb4)
php artisan migrate
php artisan db:seed
php artisan serve
```

Avant le premier seed, renseigner facultativement `INITIAL_ADMIN_NAME`, `INITIAL_ADMIN_EMAIL` et `INITIAL_ADMIN_PASSWORD` dans l'environnement pour créer le premier administrateur. Ne jamais versionner ces secrets.

Packages : Laravel Sanctum, Spatie Laravel Permission 8, Spatie Activitylog 5. API préfixée `/api/v1`. Dates persistées UTC ; fuseau métier Africa/Kinshasa. Montants DECIMAL, devise obligatoire, snapshots tarifaires persistés.
