# BrewStock update – manual Total Amount

The stock movement form now accepts Quantity and Total Amount as separate manual entries. No automatic calculation is performed. Movement history displays Total Amount (RWF) instead of Customer. Supplier remains available for incoming stock only.

For an existing installation that previously imported `2026_12_07_add_customer_name.sql`, back up the database and import `database/migrations/2026_12_07_add_total_amount.sql` once. Existing movements receive 0.00 as their amount because no historical amount was stored; update those records manually if the amounts are known.
