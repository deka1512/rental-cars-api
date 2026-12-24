# Architecture Rental Cars

Produit de gestion de location automobile pour une entreprise unique disposant de sa propre flotte à Kinshasa (30–100 véhicules au lancement). Modes : avec chauffeur et sans chauffeur. Réservation hybride : demande automatiquement confirmable lorsque l'administrateur active cette option, que le véhicule est libre et que le client a fourni ses références d'identité ; sinon, demande en attente de validation humaine.

## Stack
Laravel 13.32+ / PHP 8.4, MySQL 8, Sanctum 4.5, Spatie Permission 8, Spatie Activitylog 5 et BCMath pour les montants. API REST `/api/v1`. Frontends séparés : Nuxt 4 SSG pour les pages commerciales et Quasar PWA pour l'exploitation.

## Principes
- Une seule base MySQL, pas de multi-tenancy dans le MVP.
- Le modèle automobile et le véhicule physique sont deux entités distinctes.
- Clients et utilisateurs internes restent distincts.
- Tous les montants sont DECIMAL avec devise ; calcul monétaire en BCMath, jamais en float.
- Les réservations conservent un snapshot de tarif pour protéger l'historique.
- Les dates sont persistées UTC ; fuseau métier `Africa/Kinshasa` pour l'affichage.
- Les paiements confirmés ne sont jamais effacés silencieusement : remboursement traçable.
- Disponibilité vérifiée côté serveur à la création et à nouveau au moment de la confirmation, avec verrouillage des lignes véhicule.
- L'auto-confirmation des demandes du site est désactivée par défaut ; elle peut être activée via `company_settings.preferences.auto_confirm_public_bookings`. Un identifiant client est requis pour cette voie.

## Domaines
Auth, paramètres société, devises/taux, catalogue/flotte, clients/chauffeurs, tarification, réservations/devis, contrats/inspections, paiements/factures/dépenses, maintenance.

## API initiale
Auth, catalogue véhicules public, disponibilité, réservation publique, dashboard, CRUD véhicules/clients/chauffeurs/grilles tarifaires, réservations et paiements.
