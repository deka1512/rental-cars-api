# Architecture Rental Cars

Produit de gestion de location automobile pour une entreprise unique disposant de sa propre flotte à Kinshasa (30–100 véhicules au lancement). Modes : avec chauffeur et sans chauffeur. Réservation hybride : demande automatiquement confirmable si disponibilité et règles validées, sinon validation manuelle.

## Stack
Laravel 13 / PHP 8.4, MySQL 8, Sanctum, Spatie Permission, Spatie Activitylog. API REST `/api/v1`. Frontends séparés : Nuxt 4 SSG pour les pages marketing et Quasar PWA pour l'exploitation.

## Principes
- Une seule base MySQL, pas de multi-tenancy dans le MVP.
- Le modèle automobile et le véhicule physique sont deux entités distinctes.
- Clients et utilisateurs internes restent distincts.
- Tous les montants sont DECIMAL avec devise ; jamais FLOAT en base.
- Les réservations conservent un snapshot de tarif pour protéger l'historique.
- Les dates sont persistées UTC ; fuseau métier `Africa/Kinshasa` pour l'affichage.
- Les paiements confirmés ne sont jamais effacés silencieusement : annulation/remboursement traçable.
- Vérification de disponibilité côté serveur dans une transaction avec verrouillage du véhicule.

## Domaines
Auth, paramètres société, devises/taux, catalogue/flotte, clients/chauffeurs, tarification, réservations/devis, contrats/inspections, paiements/factures/dépenses, maintenance.

## Endpoints initialisés
Auth login/me/logout ; catalogue véhicules public ; CRUD véhicules et clients protégé ; réservations list/create/show/status. Les endpoints de finance, contrats, maintenance, reporting et disponibilité publique sont les prochains lots.
