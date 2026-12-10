-- Run once on the existing coffee_inventory database after backing it up.
-- Replaces the unused customer_name field with a manually entered total amount.
ALTER TABLE stock_movements
  DROP COLUMN customer_name,
  ADD COLUMN total_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER quantity;
