# Modèle de données

- Société & devises : company_settings, currencies, exchange_rates.
- Catalogue : vehicle_categories, vehicle_brands, vehicle_models.
- Flotte : vehicles, vehicle_photos, vehicle_documents, vehicle_blockouts.
- Clients/chauffeurs : customers, customer_documents, drivers, driver_assignments.
- Prix : vehicle_pricing_rules, pricing_periods, pricing_extras.
- Réservations : reservations, reservation_vehicles, reservation_status_histories.
- Exploitation : contracts, vehicle_inspections.
- Finance : payments, refunds, invoices, expense_categories, expenses.

Les montants sont DECIMAL(14,2), les taux DECIMAL(18,6). driver_assignments est la seule source de vérité pour l'affectation des chauffeurs. Les snapshots tarifaires sont conservés au niveau reservation_vehicles.
