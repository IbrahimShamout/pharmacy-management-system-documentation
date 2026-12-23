# Pharmacia - Module Interface Specification (M4)

**Author:** Ibrahim Shammout | **University ID:** 202510587 | **Date:** December 2026

## 1. Scope

Pharmacia is a PHP/MySQL web application without a REST API: pages exchange data through HTML forms (POST), query strings (GET), the PHP session and the MySQL database. Therefore, as allowed in the M4 brief (task 7), this document replaces the OpenAPI file with a Module Interface Specification.

The document covers the 27 PHP scripts available for review. Pages that are linked from menus but were not available (suppliers, purchases, sales views, stock and sales reports, `pos2.php`) are not documented. The content comes from code reading only; nothing was executed.

## 2. Documented units

| Type | Count | Items |
|---|---|---|
| PHP scripts (modules) | 27 | listed in section 4 |
| PHP functions | 1 | `filtertable` (defined in two pages) |
| Stored procedures called | 2 | `EXPIRY()`, `TOTAL_AMT(@p0,@p1)` |
| Total | 30 | meets the minimum of 25 only if modules count as documented units |

## 3. Shared conventions

- **Session:** `$_SESSION['user']` holds the admin username (admin login) or the employee id (pharmacist login).
- **Database:** `config.php` provides `$conn` (MySQLi, database `pharmacy`).
- **Errors:** there are no HTTP error codes or JSON bodies. Failures appear as an inline message, a MySQL error text, or a redirect (see each module).
- **Delete modules:** check the session user in table `admin`, validate the id as a positive integer, use prepared statements, then redirect.

## 4. Module interfaces

### `adminmainpage.php` - Admin dashboard

Landing page for the administrator with the side navigation to inventory, suppliers, purchases, employees, customers, sales and reports.

| Item | Detail |
|---|---|
| Inputs | None (no form inputs). |
| Outputs | HTML dashboard page. |
| Data | - |
| Errors | None detected. |
| Access | Admin |

### `config.php` - Database connection

Opens the shared MySQLi connection ($conn) to database 'pharmacy' on localhost (user root, empty password). Included by every page that touches the database.

| Item | Detail |
|---|---|
| Inputs | None. |
| Outputs | $conn (mysqli) in the including script's scope. |
| Data | - |
| Errors | On failure the script stops with 'Connection failed: <message>'. |
| Access | None |

### `customer-add.php` - Add customer (admin)

Form and handler that registers a new customer.

| Item | Detail |
|---|---|
| Inputs | POST: add, cid, cfname, clname, age, sex, phno, emid (mail). |
| Outputs | Inserts one row; page re-renders with the form. |
| Data | Table customer (INSERT). |
| Errors | Database error is displayed by the page. |
| Access | Admin |

### `customer-delete.php` - Delete customer (admin)

Deletes one customer after checking the session user is an administrator.

| Item | Detail |
|---|---|
| Inputs | GET: id (positive integer). Session: user. |
| Outputs | Redirect to customer-view.php; redirect to mainpage.php if not an admin. |
| Data | Tables admin (check), customer (DELETE). Uses prepared statements. |
| Errors | Invalid id: redirect without deleting. |
| Access | Admin |

### `customer-update.php` - Edit customer (admin)

Loads one customer into a form and saves changes.

| Item | Detail |
|---|---|
| Inputs | GET: id. POST: update, cfname, clname, age, sex, phno, emid. |
| Outputs | Updates the row and redirects to customer-view.php. |
| Data | Table customer (SELECT, UPDATE). |
| Errors | None detected. |
| Access | Admin |

### `customer-view.php` - Customer list (admin)

Lists all customers with links to edit and delete.

| Item | Detail |
|---|---|
| Inputs | None. |
| Outputs | HTML table of c_id, c_fname, c_lname, c_age, c_sex, c_phno, c_mail. |
| Data | Table customer (SELECT). |
| Errors | None detected. |
| Access | Admin |

### `employee-add.php` - Add employee (admin)

Form and handler that registers a new employee.

| Item | Detail |
|---|---|
| Inputs | POST: add, eid, efname, elname, ebdate, eage, esex, etype, ejdate, esal, ephno, e_mail, eadd. |
| Outputs | Inserts one row; page re-renders. |
| Data | Table employee (INSERT). |
| Errors | Database error is displayed by the page. |
| Access | Admin |

### `employee-delete.php` - Delete employee (admin)

Deletes one employee after the admin check.

| Item | Detail |
|---|---|
| Inputs | GET: id (positive integer). Session: user. |
| Outputs | Redirect to employee-view.php; redirect to mainpage.php if not an admin. |
| Data | Tables admin (check), employee (DELETE). Prepared statements. |
| Errors | Invalid id: redirect without deleting. |
| Access | Admin |

### `employee-update.php` - Edit employee (admin)

Loads one employee into a form and saves changes.

| Item | Detail |
|---|---|
| Inputs | GET: id. POST: update plus the employee fields. |
| Outputs | Updates the row and redirects to employee-view.php. |
| Data | Table employee (SELECT, UPDATE). |
| Errors | None detected. |
| Access | Admin |

### `employee-view.php` - Employee list (admin)

Lists employees except the one with e_id = 1, with edit and delete links.

| Item | Detail |
|---|---|
| Inputs | None. |
| Outputs | HTML table of employee columns. |
| Data | Table employee (SELECT). |
| Errors | None detected. |
| Access | Admin |

### `expiryreport.php` - Expiry report (admin)

Shows purchases whose stock expires within 6 months.

| Item | Detail |
|---|---|
| Inputs | None. |
| Outputs | HTML table: p_id, sup_id, med_id, p_qty, p_cost, pur_date, mfg_date, exp_date (expiry in red). |
| Data | Stored procedure EXPIRY(). |
| Errors | Empty result: table header only. |
| Access | Admin |

### `inventory-add.php` - Add medicine (admin)

Form and handler that adds a medicine to stock.

| Item | Detail |
|---|---|
| Inputs | POST: add, medid, medname, qty, cat, sp, loc. |
| Outputs | Inserts one row; page re-renders. |
| Data | Table meds (INSERT). |
| Errors | Database error is displayed by the page. |
| Access | Admin |

### `inventory-delete.php` - Delete medicine (admin)

Deletes one medicine after the admin check.

| Item | Detail |
|---|---|
| Inputs | GET: id (positive integer). Session: user. |
| Outputs | Redirect to inventory-view.php; redirect to mainpage.php if not an admin. |
| Data | Tables admin (check), meds (DELETE). Prepared statements. |
| Errors | Invalid id: redirect without deleting. |
| Access | Admin |

### `inventory-update.php` - Edit medicine (admin)

Loads one medicine into a form and saves changes.

| Item | Detail |
|---|---|
| Inputs | GET: id. POST: medname, qty, cat, sp, loc. |
| Outputs | Updates the row and redirects to inventory-view.php. |
| Data | Table meds (SELECT, UPDATE). |
| Errors | None detected. |
| Access | Admin |

### `inventory-view.php` - Inventory list (admin)

Lists all medicines with edit and delete links.

| Item | Detail |
|---|---|
| Inputs | None. |
| Outputs | HTML table of med_id, med_name, med_qty, category, med_price, location_rack. |
| Data | Table meds (SELECT). |
| Errors | None detected. |
| Access | Admin |

### `logout.php` - Admin logout

Ends the admin session and returns to the admin login page.

| Item | Detail |
|---|---|
| Inputs | Session. |
| Outputs | Redirect to mainpage.php. |
| Data | - |
| Errors | None. |
| Access | Signed-in user |

### `logout1.php` - Pharmacist logout

Ends the pharmacist session and returns to the pharmacist login page.

| Item | Detail |
|---|---|
| Inputs | Session. |
| Outputs | Redirect to mainpage1.php. |
| Data | - |
| Errors | None. |
| Access | Signed-in user |

### `mainpage.php` - Admin login page

Shows the admin login form and authenticates the administrator. The 'Pharmacist Login' button redirects to mainpage1.php.

| Item | Detail |
|---|---|
| Inputs | POST: uname, pwd, submit, psubmit. |
| Outputs | Redirect to adminmainpage.php on success; redirect to mainpage1.php on psubmit; message 'Invalid username or password!' on failure. Sets $_SESSION['user'] to the admin username. |
| Data | Table admin (a_username, a_password). |
| Errors | Empty fields: no action. Wrong credentials: message shown. |
| Access | Public |

### `mainpage1.php` - Pharmacist login page

Shows the pharmacist login form and authenticates against emplogin. The admin button redirects back to mainpage.php.

| Item | Detail |
|---|---|
| Inputs | POST: uname, pwd, submit, psubmit. |
| Outputs | Redirect to pharmmainpage.php on success; redirect to mainpage.php on psubmit; message 'Invalid username or password!' on failure. Sets $_SESSION['user'] to the employee id (e_id). |
| Data | Table emplogin (e_username, e_pass). |
| Errors | Wrong credentials: message shown. |
| Access | Public |

### `pharm-customer-view.php` - Customer search (pharmacist)

Lists customers and filters them by a search term.

| Item | Detail |
|---|---|
| Inputs | POST: search, valuetosearch. |
| Outputs | HTML table of c_id, c_fname, c_lname, c_phno. |
| Data | Table customer (SELECT ... LIKE), employee. |
| Errors | None detected. |
| Access | Pharmacist |

### `pharm-customer.php` - Add customer (pharmacist)

Pharmacist form to register a customer.

| Item | Detail |
|---|---|
| Inputs | POST: add, cid, cfname, clname, age, sex, phno, emid. |
| Outputs | Inserts one row. |
| Data | Tables employee, customer (INSERT). |
| Errors | Database error is displayed by the page. |
| Access | Pharmacist |

### `pharm-inventory.php` - Inventory search (pharmacist)

Lists medicines and filters them by a search term.

| Item | Detail |
|---|---|
| Inputs | POST: search, valuetosearch. |
| Outputs | HTML table of medicine data. |
| Data | Table meds (SELECT), employee. |
| Errors | None detected. |
| Access | Pharmacist |

### `pharm-pos-delete.php` - Remove invoice item

Deletes one item from a sale after the admin check, then returns to the invoice page.

| Item | Detail |
|---|---|
| Inputs | GET: slid (sale id), mid (medicine id), both positive integers. Session: user. |
| Outputs | Redirect to pharm-pos2.php; redirect to mainpage.php if the admin check fails. |
| Data | Tables admin (check), sales_items (DELETE). Prepared statements. |
| Errors | Invalid ids: redirect without deleting. |
| Access | Admin check |

### `pharm-pos1.php` - Point of sale, step 1 (pharmacist)

Same flow as pos1.php for the pharmacist; the sale is recorded with the employee id from the session.

| Item | Detail |
|---|---|
| Inputs | POST: cid, custadd, med, medid, mqty, mprice, mcqty, add. Session: user. |
| Outputs | Creates sales and sales_items rows; link to the invoice page. |
| Data | Tables employee, customer, meds, sales (INSERT), sales_items (INSERT). |
| Errors | Invalid customer: message. Invalid quantity: 'QUANTITY INVALID!'. |
| Access | Pharmacist |

### `pharm-pos2.php` - Sales invoice (pharmacist)

Lists the items of a sale and computes the total on 'Complete Order'.

| Item | Detail |
|---|---|
| Inputs | GET: sid (defaults to the latest sale). POST: custadd. |
| Outputs | HTML invoice table with delete links; total shown after completion. |
| Data | Tables sales_items, meds, employee; procedure TOTAL_AMT(@p0,@p1). |
| Errors | Procedure error ends the script with the MySQL error. |
| Access | Pharmacist |

### `pharmmainpage.php` - Pharmacist dashboard

Landing page for the pharmacist; shows the signed-in employee's first name.

| Item | Detail |
|---|---|
| Inputs | Session: user (employee id). |
| Outputs | HTML dashboard page with employee name. |
| Data | Table employee (e_fname). |
| Errors | Not handled if the session is missing. |
| Access | Pharmacist |

### `pos1.php` - Point of sale, step 1 (admin)

Lets the admin pick a customer, open a sale and add medicines to it.

| Item | Detail |
|---|---|
| Inputs | POST: cid, custadd, med, medid, mqty, mprice, mcqty, add. |
| Outputs | Creates a sales row and sales_items rows; link to pos2.php?sid=<sale id>. Message 'QUANTITY INVALID!' if quantity is 0 or above stock. |
| Data | Tables customer, admin, meds, sales (INSERT), sales_items (INSERT). |
| Errors | Invalid customer: red message. Invalid quantity: message. |
| Access | Admin |

## 5. Function and stored procedures

### `filtertable($query)`
- **Defined in:** `pharm-inventory.php`, `pharm-customer-view.php`.
- **Purpose:** executes a SQL string on its own connection and returns the result.
- **Parameter:** `$query` (string), complete SQL statement.
- **Returns:** `mysqli_result` or `false`.
- **Exceptions:** none thrown; a failed connection or query is not handled.

### `EXPIRY()`
Called by `expiryreport.php`. Returns purchase rows expiring within 6 months (columns p_id, sup_id, med_id, p_qty, p_cost, pur_date, mfg_date, exp_date). Its definition is in `pharmacy.sql`.

### `TOTAL_AMT(IN sale_id, OUT total)`
Called by `pharm-pos2.php` through session variables `@p0` and `@p1`. Returns the total of a sale. Its definition is in `pharmacy.sql`.

## 6. Observations from code reading (not tested)

- `pharm-pos-delete.php` checks that the session user exists in `admin.a_username`, but a pharmacist session holds an employee id, so the pharmacist's Delete link probably redirects to `mainpage.php`.
- The login pages and several handlers build SQL from request values (string concatenation); only the delete modules use prepared statements.
- Passwords are compared as plain text in `admin` and `emplogin`.
- `filtertable` bypasses `config.php` and hard-codes credentials.
