# Software Design Description (SDD)
## Pharmacia - Pharmacy Management System - Milestone M3

**Author:** Ibrahim Shammout | **University ID:** 202510587 | **Version:** 1.0 | **Date:** 16 December 2026 | **Structure:** IEEE 1016 / UML

---


## 1. Introduction


### 1.1 Purpose

This document describes the architecture and design of Pharmacia, a web-based pharmacy management system. It explains the structure of the system, its components, the relationships between them, and the main interaction scenarios, using architectural views and UML diagrams. It is the deliverable of milestone M3 and builds on the M2 Software Requirements Specification (SRS), whose requirement identifiers (FR-xx, NFR-xx) are reused here.


### 1.2 Scope

The document records the design that exists in the source code. It does not propose a redesign. It covers the 27 PHP scripts and the database script pharmacy.sql that were reviewed in M2. Pages that are linked from the menus but were not available for review (suppliers, purchases, sales invoices, stock report, sales report and pos2.php) are not drawn in the diagrams; Section 9.3 lists them.


### 1.3 References

- M2 Software Requirements Specification (M2_SRS.md) - requirement identifiers and known issues KI-01 to KI-08.
- pharmacy.sql - tables, stored routines, triggers and constraints.
- Project README of the upstream system - installation and launch description.
- IEEE Std 1016 - Software design descriptions (document organisation).
- OMG UML 2.5 - notation of component, class, deployment and sequence diagrams.


### 1.4 Definitions

| Term | Meaning |
|---|---|
| Page script | A PHP file that receives an HTTP request, runs SQL, and writes HTML in the same file. |
| Module | A group of page scripts that implement one feature, e.g. Inventory Management. |
| Routine | A stored procedure or function inside the MySQL database. |
| Trigger | A database rule that runs automatically after an INSERT, UPDATE or DELETE. |
| SD | Sequence diagram. |
| DD | Design decision. |
| DO | Design observation. |


### 1.5 Diagram Tooling and Sources

The diagram sources are provided as PlantUML files (.puml) in the diagrams folder. The PNG images in this document were rendered from the same model: structural diagrams with Graphviz and sequence diagrams with Matplotlib. The PlantUML files themselves were not executed in the environment used to prepare this document, so they should be rendered once (for example on plantuml.com) before submission to confirm they compile.


## 2. Software Architecture Analysis


### 2.1 Architectural Style

Pharmacia is a three-tier client-server web application. The browser is the presentation client; Apache with PHP is the application tier; MySQL/MariaDB is the data tier. Inside the application tier the code follows a page-controller (transaction script) style: each PHP script handles one request, runs its own SQL and produces its own HTML, with no controller, model or view classes. Part of the business logic lives in the database as triggers and stored routines.

| Tier | Technology (from code and README) | Responsibility |
|---|---|---|
| Presentation | Browser; HTML5, CSS3, JavaScript (side-menu dropdown script) | Show forms and tables; send form posts and links |
| Application | Apache, PHP (mysqli), procedural scripts | Authenticate, validate, build SQL, render pages |
| Data | MySQL / MariaDB database pharmacy | Store data; enforce keys; update stock; compute totals |


### 2.2 Architecture Facts Established from the Code

| Fact | Evidence |
|---|---|
| 25 of 27 PHP files include config.php (only adminmainpage.php and config.php itself do not). | Static scan of include statements (Section 9.1) |
| 15 files use PHP sessions; the session key is $_SESSION['user']. | Static scan of session_start |
| Only 4 files use prepared statements: the four delete scripts. | inventory-delete.php, customer-delete.php, employee-delete.php, pharm-pos-delete.php |
| 3 files call stored procedures: EXPIRY, SEARCH_INVENTORY, TOTAL_AMT. | expiryreport.php, pharm-inventory.php, pharm-pos2.php |
| The code defines no classes. The only user-defined function is filtertable(), in two files. | pharm-inventory.php, pharm-customer-view.php |
| Two parallel page sets exist for the two roles (admin pages and pharm-* pages). | pos1.php vs pharm-pos1.php; inventory-view.php vs pharm-inventory.php |
| The database holds 9 tables, 4 procedures, 2 functions and 6 triggers. | pharmacy.sql |


### 2.3 Request Lifecycle

- The browser requests a page script on Apache, for example localhost/PHARMACY/mainpage.php.
- The script includes config.php, which opens a mysqli connection to the database pharmacy.
- The script runs SQL statements or CALLs a stored routine; database triggers may update other tables.
- The script writes the HTML response, including the side menu and tables, and may redirect with a Location header.


## 3. Logical View

The logical view groups the system into five layers. Dependencies point downward only: presentation depends on application scripts, which depend on the data-access layer, which uses database logic and tables.

![Figure 1 - Logical view (layers)](diagrams/01_logical_view.png)

*Figure 1 - Logical view (layers)*

| Layer | Elements | Responsibility |
|---|---|---|
| Presentation | Login pages; admin screens; pharmacist screens; shared CSS and menu script | Forms, tables, navigation |
| Application | Authentication and session; admin features; pharmacist features | Use-case logic, validation, access checks |
| Data access | config.php; inline SQL and CALL statements | Connection and query execution |
| Database logic | 6 stored routines; 6 triggers | Stock updates, totals, expiry and low-stock queries |
| Data | 9 tables with primary and foreign keys | Persistent storage |


## 4. Component View

Components correspond to groups of page scripts, plus the shared connection script and the database. The diagram shows only dependencies that were found in the code.

![Figure 2 - Component diagram](diagrams/02_component.png)

*Figure 2 - Component diagram*

| ID | Component | Files | Responsibility | SRS requirements |
|---|---|---|---|---|
| AUTH | Authentication | mainpage.php, mainpage1.php, logout.php, logout1.php | Admin and pharmacist login; session start and destroy | FR-01 to FR-05 |
| ADM | Admin Dashboard | adminmainpage.php | Admin menu and shortcut tiles (no database access) | FR-06 |
| INV | Inventory Management | inventory-add/view/update/delete.php | CRUD for medicines (admin) | FR-08 to FR-11 |
| CUS | Customer Management | customer-add/view/update/delete.php | CRUD for customers (admin) | FR-13 to FR-16 |
| EMP | Employee Management | employee-add/view/update/delete.php | CRUD for employees (admin) | FR-19 to FR-22 |
| APOS | Admin Point of Sale | pos1.php | Create a sale from the admin portal | FR-23 to FR-26 |
| REP | Expiry Report | expiryreport.php | List stock expiring in six months via EXPIRY | FR-34 |
| PDASH | Pharmacist Dashboard | pharmmainpage.php | Pharmacist menu and shortcuts | FR-07 |
| PINV | Pharmacist Inventory Search | pharm-inventory.php | Read-only inventory with search via SEARCH_INVENTORY | FR-12 |
| PCUS | Pharmacist Customers | pharm-customer.php, pharm-customer-view.php | Add and search customers (limited fields) | FR-17, FR-18 |
| PPOS | Pharmacist Point of Sale | pharm-pos1.php, pharm-pos2.php, pharm-pos-delete.php | Sale creation, invoice, line removal, completion via TOTAL_AMT | FR-23 to FR-29 |
| CFG | DB Connection | config.php | mysqli connection (localhost, root, no password) | NFR-05, NFR-10 |
| DB | Database pharmacy | pharmacy.sql | Tables, routines, triggers | FR-30 to FR-33, FR-35, FR-36, NFR-08 |


### 4.1 Interfaces Between Components

| Interface | Provided by | Used by | Parameters |
|---|---|---|---|
| HTTP page request | Every page script | Browser | Form fields (POST) or query string (GET) |
| inventory-update.php / inventory-delete.php | INV | inventory-view.php links | id (medicine ID) |
| customer-update.php / customer-delete.php | CUS | customer-view.php links | id (customer ID) |
| employee-update.php / employee-delete.php | EMP | employee-view.php links | id (employee ID) |
| pharm-pos2.php | PPOS | pharm-pos1.php link | sid (sale ID) |
| pharm-pos-delete.php | PPOS | pharm-pos2.php links | mid (medicine ID), slid (sale ID) |
| Session | PHP session | All logged-in pages | $_SESSION['user']: admin username or employee ID |
| SQL / CALL | MySQL | Page scripts via mysqli | Queries; CALL EXPIRY(), SEARCH_INVENTORY(), TOTAL_AMT() |


## 5. Class View

The PHP code is procedural and defines no classes (Section 2.2). The class diagram therefore models the domain classes found in the database schema: each table is a class, each foreign key is an association, and the stored routines and triggers are shown as the operations that belong to the class they act on. Multiplicities are inferred from the keys: where the referencing column is not unique (for example admin.ID and emplogin.E_ID), the association is 0..*.

![Figure 3 - Domain class diagram derived from pharmacy.sql](diagrams/03_class.png)

*Figure 3 - Domain class diagram derived from pharmacy.sql*

| Association | Evidence (constraint in pharmacy.sql) | Multiplicity |
|---|---|---|
| Admin - Employee | admin_ibfk_1: ID references employee.E_ID | 0..* to 1 |
| EmpLogin - Employee | emplogin_ibfk_1: E_ID references employee.E_ID | 0..* to 1 |
| Sales - Customer | sales_ibfk_1: C_ID references customer.C_ID | * to 1 |
| Sales - Employee | sales_ibfk_2: E_ID references employee.E_ID | * to 1 |
| Sales - SalesItems | sales_items_ibfk_1; trigger SALE_ID_DELETE deletes the lines with the sale (composition) | 1 to * |
| SalesItems - Meds | sales_items_ibfk_2: MED_ID references meds.MED_ID | * to 1 |
| Purchase - Meds | purchase_ibfk_2: MED_ID references meds.MED_ID | * to 1 |
| Purchase - Suppliers | purchase_ibfk_1: SUP_ID references suppliers.SUP_ID | * to 1 |


## 6. Deployment View

The README instructs the user to install XAMPP, copy the PHARMACY folder to htdocs, create the database pharmacy and import pharmacy.sql, then open localhost/PHARMACY/mainpage.php. The deployment therefore consists of a client browser and one server node that hosts both Apache/PHP and the database.

![Figure 4 - Deployment diagram](diagrams/04_deployment.png)

*Figure 4 - Deployment diagram*

| Node / artifact | Description | Evidence |
|---|---|---|
| Web browser | Any standard browser on the client device | README launch step |
| Apache HTTP Server + PHP | Runs the page scripts in PHARMACY/ (database dump header names PHP 7.2.28) | README; pharmacy.sql header |
| MySQL / MariaDB | Hosts database pharmacy (dump header names MariaDB 10.4.11) | README; pharmacy.sql header |
| PHARMACY/*.php, CSS, images | Application artifacts copied to htdocs | README setup step 4 |
| pharmacy.sql | Database artifact imported through phpMyAdmin | README setup steps 5-7 |
| HTTP link | Browser to Apache | README launch URL |
| mysqli link | Scripts to MySQL: host localhost, user root, empty password | config.php |


## 7. Interaction View (Sequence Diagrams)


### 7.1 SD-1: Pharmacist login

Traceability: FR-02, FR-07. The script mainpage1.php queries table emplogin with the submitted credentials. On success it stores the employee ID in the session and redirects to the pharmacist dashboard, which reads the employee's first name from table employee.

![Figure 5 - Sequence diagram: pharmacist login](diagrams/05_seq_login.png)

*Figure 5 - Sequence diagram: pharmacist login*


### 7.2 SD-2: Pharmacist records a sale

Traceability: FR-23 to FR-29, FR-30. This is the main business scenario. The sale record is created when a customer is chosen; lines are then added one by one; the database trigger SALEINSERT reduces stock for each line; completing the order calls TOTAL_AMT, which stores the date, time and total in the sales record.

![Figure 6 - Sequence diagram: pharmacist sale](diagrams/06_seq_sale.png)

*Figure 6 - Sequence diagram: pharmacist sale*

Removing a line (pharm-pos-delete.php) deletes the row from sales_items and the trigger SALEDELETE restores the stock; this variant is not drawn separately.


### 7.3 SD-3: Administrator views the expiry report

Traceability: FR-34. The page calls the stored procedure EXPIRY and displays the result, with the expiry date in red.

![Figure 7 - Sequence diagram: expiry report](diagrams/07_seq_expiry.png)

*Figure 7 - Sequence diagram: expiry report*


## 8. Design Decisions

The original authors did not document their reasoning. The rationale below is inferred from the code and its consequences; the alternatives are options that were considered by the documenter for comparison. Each decision is therefore a description of the design as built, not a statement of the authors' intent.

| DD-01 Page-controller PHP scripts without a framework |  |
|---|---|
| Rationale (inferred) | Each feature is one script that mixes request handling, SQL and HTML. This is the simplest way to build a small CRUD application with XAMPP and needs no framework installation. |
| Alternatives considered | MVC framework (for example Laravel); layered PHP classes with templates. |
| Consequences | Fast to write and easy to read per page. Logic and markup are mixed, code is duplicated (side menu copied into every page), and unit testing is hard. |
| Related requirements | NFR-11 |

| DD-02 Stock and totals computed inside the database |  |
|---|---|
| Rationale (inferred) | Triggers update MED_QTY on every sale line and purchase change; TOTAL_AMT computes invoice totals; EXPIRY and STOCK encapsulate report queries. Rules apply whichever script writes the data. |
| Alternatives considered | Compute stock and totals in PHP before or after each insert; use a service class. |
| Consequences | Stock stays consistent without PHP code, but rules are hidden from the PHP files, require the SQL script to be imported, and the database has no CHECK constraint to stop negative stock. |
| Related requirements | FR-29 to FR-33, NFR-08 |

| DD-03 Separate page sets for Admin and Pharmacist |  |
|---|---|
| Rationale (inferred) | Each role has its own dashboard, menu and POS pages (pos1.php vs pharm-pos1.php), which keeps the pharmacist menu limited to inventory view, sales and customers. |
| Alternatives considered | One page set with role-based menu and permission checks. |
| Consequences | Clear separation of what each user sees, at the cost of near-duplicate code that must be changed twice. |
| Related requirements | FR-06, FR-07, NFR-11 |

| DD-04 Separate login tables for Admin and Employees |  |
|---|---|
| Rationale (inferred) | Table admin holds the single administrator login; emplogin holds pharmacist and manager logins; both reference employee. |
| Alternatives considered | One users table with a role column and hashed passwords. |
| Consequences | Simple role check by table, but two login pages, two session identities and plain-text passwords (NFR-03). |
| Related requirements | FR-01, FR-02, NFR-03 |

| DD-05 Session identity in $_SESSION['user'] |  |
|---|---|
| Rationale (inferred) | Login pages store one value: the admin username (admin login) or the employee ID (pharmacist login). Pages read it to find the user's name or record sales. |
| Alternatives considered | Store role and user ID separately; use a session token with server-side role. |
| Consequences | Works for the two roles but the same key has two meanings, which makes access checks fragile (see KI-04, KI-05). |
| Related requirements | NFR-01, NFR-02 |

| DD-06 Incremental sale creation |  |
|---|---|
| Rationale (inferred) | A sales row is inserted when the customer is chosen; lines are inserted as they are added; the total is finalised by TOTAL_AMT. The current sale is found as the latest sale_id or the AUTO_INCREMENT value. |
| Alternatives considered | Keep the sale ID in the session; build the cart in memory and insert sale and lines in one transaction. |
| Consequences | Allows the invoice to be viewed at any step, but two simultaneous sellers could pick up each other's sale ID, and abandoned sales leave empty rows. |
| Related requirements | FR-23, FR-26, FR-29 |

| DD-07 Server-rendered HTML with a small script |  |
|---|---|
| Rationale (inferred) | Pages are generated on the server; JavaScript only toggles the side-menu dropdown. A full page reload follows every action. |
| Alternatives considered | Single-page application calling a REST API. |
| Consequences | No build tooling and works on any browser; less interactive and no API for other clients. |
| Related requirements | NFR-06, NFR-10 |

| DD-08 Shared connection script with default credentials |  |
|---|---|
| Rationale (inferred) | config.php opens the mysqli connection once for all scripts using localhost, root and no password; two scripts also open their own connection inside filtertable(). |
| Alternatives considered | Dedicated database user with limited rights; credentials in a protected configuration file; a connection factory used everywhere. |
| Consequences | Easy local setup. Over-privileged account, duplicated credentials and no single place to change them (NFR-05). |
| Related requirements | NFR-05, NFR-10 |


## 9. Verification Against the Source Code


### 9.1 Static Scan of the PHP Files

To confirm that the diagrams are based on real code rather than assumption, every PHP file was scanned for include statements, session use, prepared statements, tables named in SQL, and CALL statements. The results below are the direct basis of the component diagram edges.

| File | includes config.php | session | prepared | tables in SQL | CALL |
|---|---|---|---|---|---|
| adminmainpage.php | no | no | no | - | - |
| config.php | no | no | no | - | - |
| customer-add.php | yes | no | no | customer | - |
| customer-delete.php | yes | yes | yes | admin, customer | - |
| customer-update.php | yes | no | no | customer | - |
| customer-view.php | yes | no | no | customer | - |
| employee-add.php | yes | no | no | employee | - |
| employee-delete.php | yes | yes | yes | admin, employee | - |
| employee-update.php | yes | no | no | employee | - |
| employee-view.php | yes | no | no | employee | - |
| expiryreport.php | yes | no | no | - | EXPIRY |
| inventory-add.php | yes | no | no | meds | - |
| inventory-delete.php | yes | yes | yes | admin, meds | - |
| inventory-update.php | yes | no | no | meds | - |
| inventory-view.php | yes | no | no | meds | - |
| logout.php | yes | yes | no | - | - |
| logout1.php | yes | yes | no | - | - |
| mainpage.php | yes | yes | no | admin | - |
| mainpage1.php | yes | yes | no | emplogin | - |
| pharm-customer-view.php | yes | yes | no | customer, employee | - |
| pharm-customer.php | yes | yes | no | customer, employee | - |
| pharm-inventory.php | yes | yes | no | employee, meds | SEARCH_INVENTORY |
| pharm-pos-delete.php | yes | yes | yes | admin, sales_items | - |
| pharm-pos1.php | yes | yes | no | customer, employee, meds, sales, sales_items | - |
| pharm-pos2.php | yes | yes | no | employee, meds, sales_items | TOTAL_AMT |
| pharmmainpage.php | yes | yes | no | employee | - |
| pos1.php | yes | yes | no | admin, customer, meds, sales, sales_items | - |


### 9.2 Diagram Elements and Their Evidence

| Diagram element | Evidence |
|---|---|
| Component edges to CFG | include statements found by the scan (25 files) |
| REP to EXPIRY; PINV to SEARCH_INVENTORY; PPOS to TOTAL_AMT | CALL statements found in expiryreport.php, pharm-inventory.php, pharm-pos2.php |
| PINV and PCUS own connections | mysqli_connect inside filtertable() in pharm-inventory.php and pharm-customer-view.php |
| Class diagram classes, attributes, keys | CREATE TABLE, ADD PRIMARY KEY and ADD CONSTRAINT statements in pharmacy.sql |
| Class operations and triggers | CREATE PROCEDURE, FUNCTION and TRIGGER statements in pharmacy.sql |
| Deployment nodes and links | README setup and launch steps; config.php; pharmacy.sql header |
| Sequence messages | Statements read in mainpage1.php, pharmmainpage.php, pharm-pos1.php, pharm-pos2.php and expiryreport.php |


### 9.3 Limits of This Verification

- Not reviewed, therefore not drawn: supplier-add.php, supplier-view.php, purchase-add.php, purchase-view.php, sales-view.php, salesitems-view.php, stockreport.php, salesreport.php and pos2.php.
- The tables suppliers and purchase appear in the class diagram only, from pharmacy.sql.
- The system was not installed or executed; behaviour is established by reading the code.
- The static scan is a text scan and cannot see dynamic includes or SQL assembled in unusual ways; it was combined with a manual reading of the files.


## 10. Design Observations and Risks

| ID | Observation | Evidence | Related |
|---|---|---|---|
| DO-01 | Near-duplicate admin and pharmacist sale flows must be maintained twice. | pos1.php and pharm-pos1.php | DD-03, NFR-11 |
| DO-02 | The current sale is identified by the latest sale_id or by AUTO_INCREMENT minus one, so concurrent sellers can mix lines. | pharm-pos1.php (add block); pharm-pos2.php (SHOW TABLE STATUS) | DD-06 |
| DO-03 | Database credentials are written in config.php and again in filtertable() in two files. | config.php; pharm-inventory.php; pharm-customer-view.php | DD-08, KI-02 |
| DO-04 | Quantity validation uses a value posted by the browser, and the table has no CHECK against negative stock. | pharm-pos1.php; meds table definition | KI-06, DD-02 |
| DO-05 | The session key holds two kinds of identity, so the admin check in pharm-pos-delete.php is likely to reject a pharmacist session. | pharm-pos-delete.php; mainpage1.php | DD-05, KI-05 |
| DO-06 | Presentation, access control and data access are mixed in each script; only the delete scripts follow a guard-then-act structure. | All page scripts | DD-01, KI-04 |
| DO-07 | QTYUPDATE uses NEW.MED_ID for both adjustments, so a medicine change on a purchase row is not corrected. | pharmacy.sql trigger QTYUPDATE | KI-07 |


## 11. Traceability: Design to Requirements

| Design element | SRS requirements |
|---|---|
| Authentication component and SD-1 | FR-01 to FR-05, NFR-01, NFR-03 |
| Inventory, Customer and Employee components | FR-08 to FR-11, FR-13 to FR-16, FR-19 to FR-22, NFR-02 |
| Pharmacist components | FR-07, FR-12, FR-17, FR-18 |
| Point-of-sale components and SD-2 | FR-23 to FR-29 |
| Triggers in the class diagram | FR-30 to FR-33 |
| Expiry report and SD-3 | FR-34 |
| Routines STOCK, S_AMT, P_AMT | FR-35, FR-36 |
| Deployment view and config.php | NFR-05, NFR-10 |
| Class diagram constraints | NFR-08, NFR-09 |


## 12. Preparation for the First Individual Discussion

The discussion lasts 5 to 7 minutes per student. A suggested outline and likely questions are in the file M3_Discussion_Notes.md. The results of the discussion cannot be written before it takes place; the table below is completed afterwards.

| Item | Entry |
|---|---|
| Date of discussion | [to be filled] |
| Examiner | [to be filled] |
| Questions asked | [to be filled] |
| Feedback received | [to be filled] |
| Actions to take | [to be filled] |


## 13. Contribution Table

| Member | University ID | Role | Contribution to M3 | Share |
|---|---|---|---|---|
| Ibrahim Shammout | 202510587 | Designer and document author | Architecture analysis, static scan of the code, UML models and diagrams, design decisions, verification, SDD writing | 100% |

Note: this milestone was carried out individually by Ibrahim Shammout; there are no other contributors.


## Appendix A. Diagram Source Files

| File | Content |
|---|---|
| diagrams/01_logical_view.puml | Logical view |
| diagrams/02_component.puml | Component diagram |
| diagrams/03_class.puml | Domain class diagram |
| diagrams/04_deployment.puml | Deployment diagram |
| diagrams/05_seq_login.puml | SD-1 pharmacist login |
| diagrams/06_seq_sale.puml | SD-2 pharmacist sale |
| diagrams/07_seq_expiry.puml | SD-3 expiry report |
| diagrams/*.dot and *.png | Graphviz sources and rendered images used in this document |
