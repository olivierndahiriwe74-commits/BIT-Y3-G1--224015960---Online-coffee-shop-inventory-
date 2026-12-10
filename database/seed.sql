USE coffee_inventory;

INSERT INTO suppliers (name, phone, email) VALUES
('Huye Highland Coffee Cooperative', '+250788100101', 'sales@huyehighland.example'),
('Volcano Coffee Traders', '+250788100102', 'orders@volcanocoffee.example'),
('Kigali Packaging Supplies', '+250788100103', 'hello@kigalipack.example');

INSERT INTO products (name, category, stock, reorder_level, price) VALUES
('Arabica Coffee Beans', 'Coffee beans', 45, 15, 8500.00),
('Robusta Coffee Beans', 'Coffee beans', 8, 10, 6200.00),
('Whole Milk', 'Dairy', 30, 8, 1800.00),
('Paper Coffee Cups', 'Packaging', 120, 40, 120.00),
('Vanilla Syrup', 'Syrups', 6, 8, 4500.00),
('Chocolate Powder', 'Ingredients', 22, 10, 3200.00);

INSERT INTO stock_movements (product_id, type, quantity, movement_date, supplier_id) VALUES
(1, 'IN', 45, CURRENT_DATE, 1),
(2, 'IN', 8, CURRENT_DATE, 2),
(3, 'IN', 30, CURRENT_DATE, 1),
(4, 'IN', 120, CURRENT_DATE, 3),
(5, 'IN', 6, CURRENT_DATE, 2),
(6, 'IN', 22, CURRENT_DATE, 2);
