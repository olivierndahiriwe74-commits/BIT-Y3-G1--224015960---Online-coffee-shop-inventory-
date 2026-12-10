# Test Plan — Online Coffee Shop Inventory

Run tests in a local XAMPP environment using a fresh database. Record actual result, tester and date before submission.

| ID | Scenario | Steps / Test data | Expected result | Type |
|---|---|---|---|---|
| T01 | First registration | Register username, valid email, password >= 8 chars | Account is created as admin | Happy |
| T02 | Duplicate registration | Register an existing email | Friendly error; no duplicate row | Failure |
| T03 | Weak password | Register with password shorter than 8 characters | Validation rejects registration | Failure |
| T04 | Successful login | Sign in with registered email and password | Session starts; dashboard appears | Happy |
| T05 | Wrong password | Sign in with correct email and wrong password | Login rejected; no session | Failure |
| T06 | Admin adds product | Admin adds product with valid name, category, opening stock and price | Product appears with the entered opening stock; positive opening stock creates an initial IN movement | Happy |
| T07 | Invalid product | Submit negative opening stock or price | Server-side validation rejects it | Failure |
| T08 | Edit product | Change product name and price | Updated values appear | Happy |
| T09 | Delete product | Delete product with no movement history | Product is removed | Happy |
| T10 | Protected product delete | Delete a product referenced by a movement | Database protects history; user sees error | Failure |
| T11 | Add supplier | Add supplier with valid name and email | Supplier appears in directory | Happy |
| T12 | Invalid supplier email | Submit malformed email | Server-side validation rejects it | Failure |
| T13 | Stock IN | Receive 10 units for a product | Movement saved; stock increases by 10 | Happy |
| T14 | Stock OUT | Issue 3 units where stock is sufficient | Movement saved; stock decreases by 3 | Happy |
| T15 | Insufficient stock | Issue more units than current stock | Transaction rolls back; stock unchanged | Failure |
| T16 | Delete movement | Delete an IN movement when stock can be reversed | Movement removed; stock is reduced by its quantity | Happy |
| T17 | Live search | Search a product name on Products page | Fetch API returns matching JSON results | Happy |
| T18 | Unauthenticated API | Sign out, then request api/search_products.php | HTTP 401 JSON response | Failure |
| T19 | CSRF protection | Submit a POST request without a valid token | Request rejected with HTTP 419 | Failure |
| T20 | Staff permissions | Sign in as staff and visit ?page=users | Access denied | Failure |
| T21 | Staff cannot add product | Submit save_product while signed in as staff | HTTP 403; no product is created | Failure |
| T22 | Staff cannot edit product | Submit save_product with an existing product ID as staff | HTTP 403; product remains unchanged | Failure |
| T23 | Staff cannot delete product | Submit delete_product as staff | HTTP 403; product remains | Failure |
| T24 | Staff cannot manage suppliers | Submit save_supplier or delete_supplier as staff | HTTP 403; supplier data remains unchanged | Failure |
| T25 | Staff records stock IN | Staff records an incoming movement | Movement saved and product quantity increases | Happy |
| T26 | Staff records stock OUT | Staff records an outgoing movement within available quantity | Movement saved and product quantity decreases | Happy |
| T27 | Automatic out-of-stock status | Product quantity is 0 | Status displays Out of stock | Happy |
| T28 | Automatic low-stock status | Product quantity is above 0 and at/below reorder level | Status displays Low stock | Happy |
| T29 | Automatic in-stock status | Product quantity is above reorder level | Status displays In stock | Happy |
| T30 | Staff cannot edit movement history | Staff attempts to edit or delete an existing movement | HTTP 403; movement and stock remain unchanged | Failure |

## Evidence to capture
1. Login and dashboard.
2. Product creation and product list.
3. Supplier creation and supplier list.
4. Stock IN and OUT with before/after quantities.
5. Low-stock alert.
6. Live search result.
7. Invalid form or insufficient-stock rejection.
8. Staff account denied access to user administration, product/supplier management and movement editing; staff can still record new stock movements.

For each test, add Pass/Fail and a screenshot filename in your submission copy.


## Additional tests for opening stock and customer names on sales

| ID | Test | Expected result |
|---|---|---|
| 31 | Admin creates a product with opening stock 12 | Product is created with stock 12 and an initial IN movement is recorded |
| 32 | Admin creates a product with opening stock 0 | Product is created with stock 0 and status is Out of stock |
| 33 | Staff tries to create a product with a forged POST request | Request is denied by server-side admin authorization |
| 34 | Record an IN movement and choose a supplier | Movement is saved with supplier; customer is not associated |
| 35 | Record an OUT movement and type a customer name | Movement is saved with the typed customer name; supplier is not associated |
| 36 | Record an OUT movement without entering a customer name | Movement is saved as a walk-in / unrecorded customer sale |
| 37 | Switch movement type from IN to OUT | Supplier field hides and customer-name field appears |
| 38 | Switch movement type from OUT to IN | Customer field hides and supplier field appears |
| 39 | Record an OUT movement with no customer name | Walk-in sale is saved with a blank customer name |
| 40 | Switch between IN and OUT movement types | Supplier selector and customer-name field appear for the appropriate movement type |
