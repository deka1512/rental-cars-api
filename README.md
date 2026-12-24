# Rental Cars API

API REST Laravel 13 de gestion de location automobile pour Kinshasa.

## Installation locale

```bash
composer install
cp .env.example .env
php artisan key:generate
# Créer la base MySQL location_voiture (utf8mb4)
php artisan migrate
php artisan db:seed
php artisan serve
```

Configurer MySQL 8 dans .env. Les migrations sont conçues pour MySQL ; SQLite n'est pas la cible de production.

## Packages
Laravel Sanctum, Spatie Laravel Permission, Spatie Laravel Activitylog.

## API
Préfixe `/api/v1`. Auth Bearer Sanctum. Documentation : `docs/architecture`.

## Important
Ne pas exécuter `migrate:fresh` sur une base contenant des données métier. Créer un utilisateur administrateur via un seeder dédié ou commande sécurisée avant le déploiement.
