# Online Coffee Shop Inventory

A vanilla PHP, MySQL, HTML5, CSS3 and JavaScript application for managing coffee shop products, suppliers, users and stock movements. It includes a public English-language landing page that explains BrewStock before visitors sign in or register.

## 1. Requirements
- XAMPP (Apache + MySQL)
- PHP 8.1+ recommended (PDO MySQL extension enabled)
- MySQL 5.7+ or MariaDB 10.4+
- Modern browser
- Git (for GitHub submission)

No Laravel, React, Vue or Bootstrap is used.

## 2. Installation with XAMPP
1. Copy the `online-coffee-shop-inventory` folder into `C:\\xampp\\htdocs\\`.
2. Open XAMPP Control Panel and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin`.
4. Choose **Import**, select `database/schema.sql`, and run it. This creates the `coffee_inventory` database and its tables, without a separate customer directory.
5. Import `database/seed.sql` to add sample products and suppliers.
6. Open `config/database.php`. Default XAMPP settings are host `127.0.0.1`, database `coffee_inventory`, username `root`, and an empty password. Change these if your MySQL credentials differ.
7. Visit `http://localhost/online-coffee-shop-inventory/public/`.
8. Choose **Create an account**. The first registered account becomes the administrator. Later registrations are staff accounts.
9. Sign in and explore the dashboard.

### Existing installation upgrade (keep your current data)
If you are replacing an older BrewStock folder and already have the `coffee_inventory` database, do NOT re-import `schema.sql` or `seed.sql`. Back up the database in phpMyAdmin, then import `database/migrations/2026_12_07_add_total_amount.sql` once. This replaces the previously added `customer_name` column with a manually entered `total_amount` column. Do not import this migration more than once.

If your project folder has a different name, update `BASE_URL` in `config/config.php` (the application currently uses relative page/API paths, so this setting is informational).

## 3. Database
The schema contains the four core entities:
- `users`: login identity, password hash and role
- `products`: catalogue, quantity, reorder threshold and price
- `suppliers`: supplier contact information
- `stock_movements`: IN/OUT stock activity, product FK, optional supplier FK for IN movements and a manually entered `total_amount` value

Relationships:
- One product can have many stock movements.
- One supplier can be associated with many incoming stock movements.
- Product deletion is restricted when movement history exists.
- Deleting a supplier sets historical movement supplier references to NULL.

The schema uses InnoDB, primary keys, foreign keys, unique constraints and indexes. Product and supplier details are stored once; movements refer to them by foreign key.

## 4. Main routes
The app uses a simple front controller at `public/index.php`. The stock movement form asks the user to enter quantity and total amount separately; it does not calculate the amount automatically. The movement history displays the saved total amount in RWF.

| URL | Purpose |
|---|---|
| `index.php` or `index.php?page=home` | Public landing page |
| `index.php?page=login` | Sign in |
| `index.php?page=register` | Register |
| `index.php?page=dashboard` | Dashboard |
| `index.php?page=products` | Product CRUD and live search |
| `index.php?page=suppliers` | Supplier CRUD |
| `index.php?page=stock` | Stock movement history and entry |
| `index.php?page=users` | Admin-only user management |
| `api/search_products.php?q=coffee` | Authenticated JSON product search |

## 5. User roles and permissions

- **Admin:** Can create, edit and delete products and suppliers; manage user accounts and roles; and create, edit or delete stock movement records.
- **Staff:** Can view products and suppliers, search products, view stock movement history, and record new incoming (IN) or outgoing (OUT) stock movements. Staff cannot change product or supplier details, manage users, or edit/delete existing movement records.
- Product status is calculated automatically: **Out of stock** when quantity is 0; **Low stock** when quantity is above 0 and at or below the reorder level; otherwise **In stock**.
- When an admin adds a product, the form asks for its opening stock instead of a reorder level. Opening stock is saved as an initial IN movement. Later quantities change through stock movements so the application keeps an audit trail.
- The low-stock warning is automatic. The database keeps an alert threshold (default 5 for new products; existing product thresholds are preserved), and status changes as stock movements change the quantity. The threshold is not entered in the product form.

## 6. Security and validation
- `password_hash()` and `password_verify()` protect passwords.
- PDO prepared statements are used for database input.
- `htmlspecialchars()` is wrapped by helper `e()` for HTML output.
- CSRF tokens are included in POST forms and verified on submission.
- Sessions protect authenticated pages; session ID is regenerated after login.
- Admin-only product and supplier management, user management, and stock movement editing/deletion are enforced server-side.
- Server-side validation checks required values, email format, numeric ranges and stock availability.
- Stock movement updates use database transactions to keep movement history and product quantities consistent. Incoming movements can be linked to a supplier; outgoing/sale movements can store a customer name directly on the movement; walk-in sales can leave the customer name blank. No customer directory is required.
- JSON search requires an authenticated session and returns JSON.

For a production deployment, configure HTTPS, secure cookie settings, rate limiting, environment-based credentials, logging, backups and a proper deployment web root.

## 7. Test plan
See `tests/test-plan.md` for 40 happy-path and failure-path cases. Execute them and add actual Pass/Fail results and screenshots before submission.

## 8. Demo guide (2–3 minutes)
Suggested sequence:
- 0:00–0:20 — Introduce the system and sign in.
- 0:20–0:45 — Show dashboard totals and low-stock alerts.
- 0:45–1:15 — Add a product and demonstrate live search.
- 1:15–1:35 — Add a supplier.
- 1:35–2:10 — Record an incoming movement and an outgoing movement; show stock changing.
- 2:10–2:30 — Show user roles/security and explain the JSON API and database relationships.
- 2:30–2:50 — Conclude with the key benefits.

Record your own demonstration and use your own test data.

## 9. GitHub submission
Create a repository named exactly:
`BIT-Y3-G1-<REGNO>-OnlineCoffeeShop`

Replace `<REGNO>` with your exact registration number. Then:
1. Initialize Git in this project folder.
2. Commit the source code and documentation.
3. Push to GitHub.
4. In GitHub repository Settings → Collaborators, invite `bemmy2005`.
5. Submit the repository URL and a short project summary on the LMS.

Example summary:
“Online Coffee Shop Inventory is a PHP/MySQL web application for managing products, suppliers, user accounts and stock movements. It includes secure authentication, role-based access, CRUD operations, low-stock alerts and a Fetch/JSON live product search.”

## 10. Project structure
- `app/controllers/` — request and business logic
- `app/models/` — database model helpers
- `app/views/` — page templates
- `config/` — application and database configuration
- `database/` — SQL schema and sample data
- `public/` — front controller, CSS, JavaScript and JSON API
- `tests/` — test plan
