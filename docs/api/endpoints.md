# API v1 — endpoints disponibles

Base URL locale : `http://localhost:8000/api/v1`. Les dates sont envoyées en ISO 8601 et normalisées en UTC côté API. Les réponses sont JSON.

## Authentification

| Méthode | Route | Accès |
|---|---|---|
| POST | `/auth/login` | Public, 10 tentatives/minute |
| GET | `/auth/me` | Sanctum |
| POST | `/auth/logout` | Sanctum |

Le login retourne un token Sanctum à envoyer ensuite dans `Authorization: Bearer <token>`.

## Catalogue et réservation publique

| Méthode | Route | Accès |
|---|---|---|
| GET | `/vehicles` | Public, uniquement véhicules publiés |
| GET | `/vehicles/{id}` | Public, uniquement véhicules publiés |
| GET | `/availability?starts_at=...&ends_at=...&rental_mode=with_driver` | Public, 60/minute |
| POST | `/public/reservations` | Public, 10/minute |

La réservation publique collecte le contact client, le véhicule, le mode, les dates et les lieux. Elle crée une demande `request_received`. L'auto-confirmation est désactivée par défaut et peut être activée dans `company_settings.preferences.auto_confirm_public_bookings` ; dans ce cas, un identifiant client et une disponibilité confirmée sont exigés.

## Backoffice

| Méthode | Route | Permission |
|---|---|---|
| GET | `/dashboard` | `dashboard.view` |
| GET | `/fleet/vehicles` et `/fleet/vehicles/{id}` | `fleet.view` |
| CRUD | `/vehicles` | `fleet.manage` |
| CRUD | `/customers` | `customers.manage` |
| CRUD | `/drivers` | `drivers.manage` |
| CRUD | `/pricing-rules` | `pricing.manage` |
| GET/POST | `/reservations` | `reservations.view` / `reservations.create` |
| GET | `/reservations/{id}` | `reservations.view` |
| POST | `/reservations/{id}/status` | `reservations.manage` |
| GET | `/payments` | `payments.view` |
| POST | `/reservations/{id}/payments` | `payments.manage` |

Les routes de contrats, inspections détaillées, factures, remboursements HTTP, dépenses, maintenance et reporting sont préparées au niveau des migrations/modèles/services, mais restent à exposer dans les prochains lots.

## Permissions et rôles seedés

- **Super administrateur** : toutes les permissions.
- **Gestionnaire** : opérations courantes sans gestion des utilisateurs ni des paramètres sensibles.
- **Agent de réservation** : tableau de bord, consultation flotte, clients et création/consultation des réservations.

## Erreurs

- `422` : données invalides ou règle métier non respectée.
- `401` : token absent/invalide.
- `403` : permission manquante.
- `404` : ressource inexistante ou véhicule non publié.
- `409` : opération refusée en raison d'un état métier incompatible.
