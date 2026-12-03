# Software Requirements Specification (SRS)
## Pharmacia - Pharmacy Management System

**Author:** Ibrahim Shammout | **University ID:** 202510587 | **Version:** 1.0 | **Date:** 3 December 2026 | **Structure:** IEEE 830 | **Milestone:** M2

---

## 1. Introduction

### 1.1 Purpose

This document specifies the functional and non-functional requirements of Pharmacia, a web-based pharmacy management system. It is the deliverable of milestone M2. The requirements were extracted from the real system (PHP source files and the MySQL database script), numbered, and linked to the files and routines that implement them in the Requirements Traceability Matrix (Section 4).

### 1.2 Scope

Pharmacia helps a pharmacy manage its medicine inventory, customers, employees, suppliers, stock purchases and sales. It is implemented in PHP with MySQL, with an interface built in HTML5, CSS3 and JavaScript. Two roles use it: the Administrator and the Pharmacist. This SRS documents the behaviour that exists in the reviewed source code; it does not propose new features.

### 1.3 Definitions and Abbreviations

| Term | Meaning |
|---|---|
| SRS | Software Requirements Specification |
| FR / NFR | Functional / Non-Functional Requirement |
| KI | Known Issue observed in the code |
| POS | Point of Sale: the screens used to register a sale |
| Admin | The single administrator account stored in table admin (linked to employee E_ID = 1) |
| Pharmacist | An employee with a login in table emplogin (README: pharmacists and managers) |
| Rack | Physical shelf location of a medicine (column LOCATION_RACK) |
| RTM | Requirements Traceability Matrix |

### 1.4 References

- Project README (installation, roles, database description).
- pharmacy.sql - database dump (tables, routines, triggers, sample data).
- ER diagram and relational model images supplied with the project.
- IEEE Std 830-1998 - Recommended Practice for Software Requirements Specifications (document structure).
- Course requirements sheet for milestone M2.

### 1.5 How the Requirements Were Derived

Every requirement in Section 3 comes from a source file or database routine that was opened and read. For each requirement the Source column names the file, and the Evidence column names the code block, table or routine. Files that are referenced by the menus but were not available for review are listed in Section 5 and are not turned into requirements.

### 1.6 Document Overview

Section 2 describes the product and its users. Section 3 lists the numbered requirements and known issues. Section 4 contains the traceability matrix. Section 5 states the coverage of the review and the limits of this version. Section 6 holds the contribution table. Appendix A summarises the database objects and Appendix B the verification checklist.

## 2. Overall Description

### 2.1 Product Perspective

Pharmacia is a stand-alone, three-layer web application: browser pages (HTML/CSS/JavaScript), PHP scripts on an Apache server, and a MySQL/MariaDB database named pharmacy. Each PHP page connects through the shared script config.php. Business rules for stock and totals are implemented inside the database as triggers, stored procedures and functions.

### 2.2 Product Functions

- Role-based login and logout for Administrator and Pharmacist.
- Medicine inventory management (add, list, update, delete) and read-only search for pharmacists.
- Customer management, with a reduced view for pharmacists.
- Employee management by the Administrator.
- Point-of-sale workflow: choose customer, choose medicines, validate quantity, build invoice, compute total.
- Automatic stock adjustment on sales and purchases.
- Reports: soon-to-expire stock; low-stock and period totals at database level.

### 2.3 User Classes

| User | Capabilities (from the code) | Entry point |
|---|---|---|
| Administrator | Manage medicines, customers and employees; start sales; view the expiry report; access menus for suppliers, purchases, sales invoices and reports. | mainpage.php -> adminmainpage.php |
| Pharmacist | View/search inventory (read-only); add and search customers (limited fields); create sales. | mainpage1.php -> pharmmainpage.php |

### 2.4 Operating Environment

- Web server: Apache (XAMPP) with PHP; the database dump was generated with PHP 7.2.28 and MariaDB 10.4.11.
- Database: MySQL/MariaDB, database name pharmacy, imported from pharmacy.sql.
- Client: a standard web browser.
- Launch URL: localhost/PHARMACY/mainpage.php (per README).

### 2.5 Design and Implementation Constraints

- Procedural PHP using the mysqli extension; no framework.
- Business logic partly in the database (triggers and routines), so the SQL script must be imported before the pages work.
- Categories of medicine in the add form are limited to Tablet, Capsule and Syrup.
- Login accounts for new employees can be added only through the database (README).

### 2.6 Assumptions and Dependencies

- The pharmacy uses one Administrator account.
- The sample data in pharmacy.sql is for demonstration only.
- The system is used on a local network or single server; no external services are called.

### 2.7 Data Model Summary

| Table | Main columns | Relationships |
|---|---|---|
| admin | ID, A_USERNAME (PK), A_PASSWORD | FK ID -> employee.E_ID |
| emplogin | E_ID, E_USERNAME (PK), E_PASS | FK E_ID -> employee.E_ID |
| employee | E_ID (PK), names, BDATE, E_AGE, E_SEX, E_TYPE, E_JDATE, E_SAL, E_PHNO, E_MAIL, E_ADD | - |
| customer | C_ID (PK), C_FNAME, C_LNAME, C_AGE, C_SEX, C_PHNO (unique), C_MAIL (unique) | - |
| meds | MED_ID (PK), MED_NAME, MED_QTY, CATEGORY, MED_PRICE, LOCATION_RACK | - |
| suppliers | SUP_ID (PK), SUP_NAME, SUP_ADD, SUP_PHNO, SUP_MAIL | - |
| purchase | P_ID + MED_ID (PK), SUP_ID, P_QTY, P_COST, PUR_DATE, MFG_DATE, EXP_DATE | FK SUP_ID -> suppliers; MED_ID -> meds |
| sales | SALE_ID (PK, auto-increment), C_ID, S_DATE, S_TIME, TOTAL_AMT, E_ID | FK C_ID -> customer; E_ID -> employee |
| sales_items | SALE_ID + MED_ID (PK), SALE_QTY, TOT_PRICE | FK SALE_ID -> sales; MED_ID -> meds |

## 3. Specific Requirements

### 3.1 External Interface Requirements

- User interface: HTML pages with a left side menu, a top bar with Logout, forms for data entry and tables for listing (nav2.css, form*.css, table*.css).
- Database interface: mysqli connection to host localhost, database pharmacy (config.php).
- Hardware and communication interfaces: none beyond HTTP between browser and server.

### 3.2 Functional Requirements

Priority reflects importance to the daily operation of the pharmacy: High = core workflow, Medium = supporting, Low = convenience.

#### 3.2.1 Authentication and Session

| ID | Requirement | Priority | Source file |
|---|---|---|---|
| FR-01 | The system shall allow the Administrator to log in with a username and password. On valid credentials it shall start a session and redirect to the admin dashboard; otherwise it shall display the message "Invalid username or password!". | High | mainpage.php |
| FR-02 | The system shall allow a Pharmacist or Manager to log in using credentials stored in table emplogin. On success the session shall store the employee ID and redirect to the pharmacist dashboard. | High | mainpage1.php |
| FR-03 | Each login page shall provide a control to switch to the other role's login page. | Low | mainpage.php, mainpage1.php |
| FR-04 | The system shall let the Administrator log out, destroying the session and returning to the admin login page. | High | logout.php |
| FR-05 | The system shall let the Pharmacist log out, destroying the session and returning to the pharmacist login page. | High | logout1.php |
| FR-06 | The system shall display an Admin dashboard with a side menu (Inventory, Suppliers, Stock Purchase, Employees, Customers, Sales invoices, Reports) and shortcut tiles to New Sale, Inventory, Employees, Transactions report and Low-stock report. | Medium | adminmainpage.php |
| FR-07 | The system shall display a Pharmacist dashboard showing the signed-in employee's first name and a menu limited to View Inventory, New Sale, Add Customer and View Customers. | Medium | pharmmainpage.php |

#### 3.2.2 Inventory Management

| ID | Requirement | Priority | Source file |
|---|---|---|---|
| FR-08 | The Administrator shall be able to add a medicine with ID, name, quantity, category (Tablet, Capsule or Syrup), unit price and rack location. | High | inventory-add.php |
| FR-09 | The Administrator shall be able to view all medicines in a table with Edit and Delete actions per row. | High | inventory-view.php |
| FR-10 | The Administrator shall be able to update a medicine's name, quantity, category, price and location; the medicine ID shall be read-only. | High | inventory-update.php |
| FR-11 | The Administrator shall be able to delete a medicine; the operation shall be refused unless the session user exists in table admin and the ID is a positive integer. | High | inventory-delete.php |
| FR-12 | The Pharmacist shall be able to view the inventory read-only and search across medicine ID, name, category and rack location. | High | pharm-inventory.php |

#### 3.2.3 Customer Management

| ID | Requirement | Priority | Source file |
|---|---|---|---|
| FR-13 | The Administrator shall be able to add a customer (ID, first name, last name, age, sex, phone, email). | High | customer-add.php |
| FR-14 | The Administrator shall be able to view all customers with Edit and Delete actions. | Medium | customer-view.php |
| FR-15 | The Administrator shall be able to update a customer's details; the customer ID shall be read-only. | Medium | customer-update.php |
| FR-16 | The Administrator shall be able to delete a customer; the operation shall be refused unless the session user exists in table admin. | Medium | customer-delete.php |
| FR-17 | The Pharmacist shall be able to add a new customer. | High | pharm-customer.php |
| FR-18 | The Pharmacist shall be able to view and search customers, seeing only ID, first name, last name and phone number. | Medium | pharm-customer-view.php |

#### 3.2.4 Employee Management

| ID | Requirement | Priority | Source file |
|---|---|---|---|
| FR-19 | The Administrator shall be able to add an employee with ID, name, date of birth, age, sex, type (Pharmacist or Manager), joining date, salary, phone, email and address. | High | employee-add.php |
| FR-20 | The Administrator shall be able to list employees; the Administrator's own record (E_ID = 1) shall not be listed. | Medium | employee-view.php |
| FR-21 | The Administrator shall be able to update an employee's details; the employee ID shall be read-only. | Medium | employee-update.php |
| FR-22 | The Administrator shall be able to delete an employee; the operation shall be refused unless the session user exists in table admin. | Medium | employee-delete.php |

#### 3.2.5 Sales (Point of Sale)

| ID | Requirement | Priority | Source file |
|---|---|---|---|
| FR-23 | The system shall let the Administrator or Pharmacist start a sale by selecting an existing customer ID; it shall create a sales record linked to that customer and to the selling employee. | High | pos1.php, pharm-pos1.php |
| FR-24 | The system shall let the user select a medicine by name and display its ID, category, rack location, available quantity and unit price. | High | pos1.php, pharm-pos1.php |
| FR-25 | The system shall reject a sale line when the requested quantity is zero or greater than the available quantity, displaying "QUANTITY INVALID!". | High | pos1.php, pharm-pos1.php |
| FR-26 | The system shall add a valid line to the current sale with total price = unit price x quantity. | High | pos1.php, pharm-pos1.php |
| FR-27 | The system shall display the sale invoice listing medicine ID, name, quantity, unit price and line total. | High | pharm-pos2.php |
| FR-28 | The system shall let the Pharmacist remove a line from the invoice before completing the order. | Medium | pharm-pos-delete.php |
| FR-29 | The system shall complete an order by computing the invoice total, and recording the sale date, time and total amount. | High | pharm-pos2.php |

#### 3.2.6 Automatic Stock Control

| ID | Requirement | Priority | Source file |
|---|---|---|---|
| FR-30 | The database shall decrease a medicine's stock by the sold quantity when a sales line is inserted. | High | pharmacy.sql |
| FR-31 | The database shall restore a medicine's stock when a sales line is deleted. | High | pharmacy.sql |
| FR-32 | The database shall delete a sale's lines when the sale record is deleted. | Medium | pharmacy.sql |
| FR-33 | The database shall increase stock when a purchase is inserted, decrease it when a purchase is deleted, and adjust it when a purchase is updated. | High | pharmacy.sql |

#### 3.2.7 Reports

| ID | Requirement | Priority | Source file |
|---|---|---|---|
| FR-34 | The Administrator shall be able to view a report of purchased stock whose expiry date falls within the next six months, with the expiry date highlighted. | High | expiryreport.php |
| FR-35 | The database shall provide the list of medicines whose quantity is 50 or less (low stock). | High | pharmacy.sql |
| FR-36 | The database shall provide total sales (S_AMT) and total purchase cost (P_AMT) between two dates. | Medium | pharmacy.sql |

### 3.3 Business Rules

| ID | Rule | Where implemented |
|---|---|---|
| BR-01 | A sale line is valid only if 0 < quantity <= available stock. | pos1.php; pharm-pos1.php |
| BR-02 | Line total = unit price x quantity; invoice total = sum of line totals. | pharm-pos1.php; TOTAL_AMT |
| BR-03 | Stock is low when quantity <= 50. | STOCK |
| BR-04 | Stock is flagged as expiring when its expiry date is within six months from today. | EXPIRY; expiryreport.php |
| BR-05 | Stock decreases on sale and increases on purchase automatically. | Triggers SALEINSERT, QTYINSERT |
| BR-06 | Only the Administrator may delete medicines, customers and employees. | inventory-delete.php; customer-delete.php; employee-delete.php |

### 3.4 Non-Functional Requirements

| ID | Category | Requirement | Observed in the code | Status |
|---|---|---|---|---|
| NFR-01 | Security - Authentication | Users shall authenticate before using role functions. | Admin and pharmacist logins exist (mainpage.php, mainpage1.php). | Partially met |
| NFR-02 | Security - Authorization | Destructive operations shall be restricted to the Administrator. | The delete scripts check the session user against table admin and validate IDs. Among the reviewed files, view/update/add pages do not redirect unauthenticated visitors. | Partially met |
| NFR-03 | Security - Credentials | Passwords shall be stored in a protected (hashed) form. | Passwords are stored and compared as plain text (e.g. admin / password). | Not met |
| NFR-04 | Security - Injection | Database queries shall not be vulnerable to SQL injection. | Login pages escape input; several pages concatenate input into SQL (see KI-03). Delete scripts use prepared statements. | Partially met |
| NFR-05 | Security - Configuration | Database credentials shall not use a default privileged account without a password. | Connection uses user root with an empty password. | Not met |
| NFR-06 | Usability | Screens shall use a consistent layout and navigation, with forms for data entry and tables for listing. | A common side menu, top bar and table/form styles are reused on all screens. | Met |
| NFR-07 | Usability - Search | Users shall be able to search inventory and customers quickly. | Free-text search on inventory (stored routine) and customers (LIKE query). | Met |
| NFR-08 | Data Integrity | Relationships between records shall be enforced by the database. | Primary keys and foreign keys are defined for all nine tables; triggers keep stock consistent. | Met |
| NFR-09 | Auditability | Each sale shall record who made it, for which customer, and when. | Table sales stores C_ID, E_ID, S_DATE, S_TIME, TOTAL_AMT. | Met |
| NFR-10 | Portability | The system shall run on a standard PHP/MySQL stack. | README documents XAMPP (Apache, MySQL), import of pharmacy.sql and launch at /PHARMACY/mainpage.php. | Met |
| NFR-11 | Maintainability | Code shall avoid duplication. | The side menu is copied into every page and the admin and pharmacist sale flows are near-duplicates. | Partially met |
| NFR-12 | Performance | Searches and reports shall respond promptly for pharmacy-scale data. | SEARCH_INVENTORY loops over all medicines with a cursor; acceptable for the small data set, scales linearly. | Partially met |

### 3.5 Known Issues Observed During Review

These are factual observations from the source code. They are listed so that the documentation is honest about the current state; they are not new requirements.

| ID | Observation | Files | Severity |
|---|---|---|---|
| KI-01 | Passwords are stored and compared in plain text. | pharmacy.sql; mainpage.php; mainpage1.php | High |
| KI-02 | config.php connects as root with no password. | config.php | High |
| KI-03 | SQL built by string concatenation without escaping: update pages (id from URL, form fields), pharmacist customer search, SET @p0 for inventory search, and $_SESSION['user'] in dashboard queries. | inventory-update.php; customer-update.php; employee-update.php; pharm-customer-view.php; pharm-inventory.php | High |
| KI-04 | Most admin pages (view, add, update) do not redirect unauthenticated users; only the delete scripts verify the session. | inventory-view.php; customer-view.php; employee-view.php | High |
| KI-05 | pharm-pos-delete.php verifies that the session user is in table admin, but pharmacist sessions hold an employee ID; so a pharmacist is likely redirected away without deleting the line. Derived from code reading; to be confirmed by running the system. | pharm-pos-delete.php; mainpage1.php | Medium |
| KI-06 | Available quantity used for validation is read from a form field posted by the browser, so it can be altered by the client. | pos1.php; pharm-pos1.php | Medium |
| KI-07 | Trigger QTYUPDATE uses NEW.MED_ID for both subtraction and addition, so changing the medicine on a purchase row would not correct the old medicine's stock. | pharmacy.sql | Low |
| KI-08 | Per README, login accounts for new employees and admin password changes can only be made directly in the database. | README.md | Low |

## 4. Requirements Traceability Matrix

Each requirement is linked to the real file and the code block, table or routine that implements it. Where the code block is a script section rather than a named function, the block is identified by its condition or query.

| Req. | Short title | Source file | Function / block / DB object |
|---|---|---|---|
| FR-01 | The system shall allow the Administrator to log in with a username and... | mainpage.php | Login handler block (isset($_POST['submit'])); query on table admin |
| FR-02 | The system shall allow a Pharmacist or Manager to log in using credent... | mainpage1.php | Login handler block; query on table emplogin |
| FR-03 | Each login page shall provide a control to switch to the other role's ... | mainpage.php, mainpage1.php | Handler for button psubmit |
| FR-04 | The system shall let the Administrator log out, destroying the session... | logout.php | session_destroy() + redirect to mainpage.php |
| FR-05 | The system shall let the Pharmacist log out, destroying the session an... | logout1.php | session_destroy() + redirect to mainpage1.php |
| FR-06 | The system shall display an Admin dashboard with a side menu (Inventor... | adminmainpage.php | Side menu and tile links |
| FR-07 | The system shall display a Pharmacist dashboard showing the signed-in ... | pharmmainpage.php | Query SELECT E_FNAME FROM EMPLOYEE; side menu |
| FR-08 | The Administrator shall be able to add a medicine with ID, name, quant... | inventory-add.php | Block isset($_POST['add']); INSERT INTO meds |
| FR-09 | The Administrator shall be able to view all medicines in a table with ... | inventory-view.php | SELECT from meds; row action links |
| FR-10 | The Administrator shall be able to update a medicine's name, quantity,... | inventory-update.php | UPDATE meds block |
| FR-11 | The Administrator shall be able to delete a medicine; the operation sh... | inventory-delete.php | Prepared statements: admin check + DELETE FROM meds |
| FR-12 | The Pharmacist shall be able to view the inventory read-only and searc... | pharm-inventory.php | filtertable(); CALL SEARCH_INVENTORY; routine SEARCH_INVENTORY in pharmacy.sql |
| FR-13 | The Administrator shall be able to add a customer (ID, first name, las... | customer-add.php | Block isset($_POST['add']); INSERT INTO customer |
| FR-14 | The Administrator shall be able to view all customers with Edit and De... | customer-view.php | SELECT from customer |
| FR-15 | The Administrator shall be able to update a customer's details; the cu... | customer-update.php | UPDATE customer block |
| FR-16 | The Administrator shall be able to delete a customer; the operation sh... | customer-delete.php | Prepared statements: admin check + DELETE FROM customer |
| FR-17 | The Pharmacist shall be able to add a new customer | pharm-customer.php | Block isset($_POST['add']); INSERT INTO customer |
| FR-18 | The Pharmacist shall be able to view and search customers, seeing only... | pharm-customer-view.php | filtertable(); search on CONCAT(c_id,c_fname,c_lname,c_phno) |
| FR-19 | The Administrator shall be able to add an employee with ID, name, date... | employee-add.php | Block isset($_POST['add']); INSERT INTO employee |
| FR-20 | The Administrator shall be able to list employees; the Administrator's... | employee-view.php | SELECT ... WHERE e_id<>1 |
| FR-21 | The Administrator shall be able to update an employee's details; the e... | employee-update.php | Block isset($_POST['update']); UPDATE employee |
| FR-22 | The Administrator shall be able to delete an employee; the operation s... | employee-delete.php | Prepared statements: admin check + DELETE FROM employee |
| FR-23 | The system shall let the Administrator or Pharmacist start a sale by s... | pos1.php, pharm-pos1.php | Block isset($_POST['custadd']); INSERT INTO sales(c_id,e_id) |
| FR-24 | The system shall let the user select a medicine by name and display it... | pos1.php, pharm-pos1.php | Block isset($_POST['search']); SELECT * FROM meds |
| FR-25 | The system shall reject a sale line when the requested quantity is zer... | pos1.php, pharm-pos1.php | Condition $qty>$aqty\|\|$qty==0 |
| FR-26 | The system shall add a valid line to the current sale with total price... | pos1.php, pharm-pos1.php | INSERT INTO sales_items |
| FR-27 | The system shall display the sale invoice listing medicine ID, name, q... | pharm-pos2.php | SELECT from sales_items and meds |
| FR-28 | The system shall let the Pharmacist remove a line from the invoice bef... | pharm-pos-delete.php | DELETE FROM sales_items WHERE sale_id=? AND med_id=? |
| FR-29 | The system shall complete an order by computing the invoice total, and... | pharm-pos2.php | CALL TOTAL_AMT; routine TOTAL_AMT in pharmacy.sql |
| FR-30 | The database shall decrease a medicine's stock by the sold quantity wh... | pharmacy.sql | Trigger SALEINSERT on sales_items |
| FR-31 | The database shall restore a medicine's stock when a sales line is del... | pharmacy.sql | Trigger SALEDELETE on sales_items |
| FR-32 | The database shall delete a sale's lines when the sale record is delet... | pharmacy.sql | Trigger SALE_ID_DELETE on sales |
| FR-33 | The database shall increase stock when a purchase is inserted, decreas... | pharmacy.sql | Triggers QTYINSERT, QTYDELETE, QTYUPDATE on purchase |
| FR-34 | The Administrator shall be able to view a report of purchased stock wh... | expiryreport.php | CALL EXPIRY; routine EXPIRY in pharmacy.sql |
| FR-35 | The database shall provide the list of medicines whose quantity is 50 ... | pharmacy.sql | Routine STOCK (the page stockreport.php was not available for review) |
| FR-36 | The database shall provide total sales (S_AMT) and total purchase cost... | pharmacy.sql | Functions S_AMT, P_AMT (the page salesreport.php was not available for review) |

| Req. | Category | Source file(s) |
|---|---|---|
| NFR-01 | Security - Authentication | mainpage.php; mainpage1.php |
| NFR-02 | Security - Authorization | inventory-delete.php; customer-delete.php; employee-delete.php; inventory-view.php |
| NFR-03 | Security - Credentials | pharmacy.sql (admin, emplogin); mainpage.php |
| NFR-04 | Security - Injection | inventory-update.php; customer-update.php; pharm-customer-view.php; inventory-delete.php |
| NFR-05 | Security - Configuration | config.php |
| NFR-06 | Usability | nav2.css; adminmainpage.php; pharmmainpage.php |
| NFR-07 | Usability - Search | pharm-inventory.php; pharm-customer-view.php |
| NFR-08 | Data Integrity | pharmacy.sql |
| NFR-09 | Auditability | pharmacy.sql; pharm-pos1.php |
| NFR-10 | Portability | README.md; config.php |
| NFR-11 | Maintainability | pos1.php; pharm-pos1.php; inventory-view.php |
| NFR-12 | Performance | pharmacy.sql (SEARCH_INVENTORY) |

## 5. Review Coverage and Limitations

### 5.1 Files Reviewed

The following were opened and read: pharmacy.sql, README.md, config.php, mainpage.php, mainpage1.php, logout.php, logout1.php, adminmainpage.php, pharmmainpage.php, inventory-add/view/update/delete.php, customer-add/view/update/delete.php, employee-add/view/update/delete.php, expiryreport.php, pharm-inventory.php, pharm-customer.php, pharm-customer-view.php, pharm-pos1.php, pharm-pos2.php, pharm-pos-delete.php and pos1.php.

### 5.2 Referenced but Not Reviewed

The menus link to the following pages, which were not available for review. Their behaviour is therefore not specified here, and no requirement is claimed for them: supplier-add.php, supplier-view.php, purchase-add.php, purchase-view.php, sales-view.php, salesitems-view.php, stockreport.php, salesreport.php and pos2.php. The corresponding database tables and routines (suppliers, purchase, STOCK, S_AMT, P_AMT) do exist and are covered at database level only (FR-33, FR-35, FR-36).

### 5.3 Review Statement

All 36 functional and 12 non-functional requirements trace to an existing file, routine or table. No requirement describes a feature that was not found in the source. Items marked 'Partially met' or 'Not met' in Section 3.4 reflect the observed state of the code.

## 6. Contribution Table

| Member | University ID | Role | Contribution to M2 | Share |
|---|---|---|---|---|
| Ibrahim Shammout | 202510587 | Requirements analyst and document author | Code review, requirements extraction (FR/NFR), traceability matrix, known-issues analysis, SRS writing, Markdown version for GitHub | 100% |

Note: this milestone was carried out individually by Ibrahim Shammout; there are no other contributors.

## Appendix A. Database Routines and Triggers

| Object | Type | Behaviour | Requirement |
|---|---|---|---|
| EXPIRY() | Procedure | Purchases whose EXP_DATE is between today and six months ahead | FR-34 |
| SEARCH_INVENTORY(search) | Procedure | Cursor over meds; returns rows where ID+name+category+rack contains the search text | FR-12 |
| STOCK() | Procedure | Medicines with MED_QTY <= 50 | FR-35 |
| TOTAL_AMT(ID, OUT AMT) | Procedure | Sets sale date/time and TOTAL_AMT = SUM(TOT_PRICE) of the sale's lines | FR-29 |
| S_AMT(start, end) | Function | Sum of TOTAL_AMT of sales in the period | FR-36 |
| P_AMT(start, end) | Function | Sum of P_COST of purchases in the period | FR-36 |
| QTYINSERT / QTYDELETE / QTYUPDATE | Triggers (purchase) | Adjust MED_QTY on purchase changes | FR-33 |
| SALEINSERT / SALEDELETE | Triggers (sales_items) | Decrease / restore MED_QTY on sale line changes | FR-30, FR-31 |
| SALE_ID_DELETE | Trigger (sales) | Delete sale lines before a sale is deleted | FR-32 |

## Appendix B. Verification Checklist

Suggested manual checks to confirm each requirement group on a running copy of the system (XAMPP with pharmacy.sql imported).

| Group | Check | Expected result |
|---|---|---|
| FR-01 to FR-05 | Log in as admin/password and as pharmacist varshini/pass7; log out; try a wrong password. | Correct dashboard opens; wrong password shows the error message; logout returns to the matching login page. |
| FR-08 to FR-12 | Add, edit and delete a medicine as Admin; search inventory as Pharmacist. | Table updates; the pharmacist screen has no edit or delete actions; search filters rows. |
| FR-13 to FR-18 | Add, edit and delete a customer; open the pharmacist customer list. | Admin sees all columns; pharmacist sees only ID, names and phone. |
| FR-19 to FR-22 | Add, edit and delete an employee. | Admin record is not listed; deletion works only from an admin session. |
| FR-23 to FR-29 | Create a sale with two medicines; try quantity 0 and a quantity above stock; remove a line; complete the order. | Invalid quantities are rejected; total equals the sum of lines. |
| FR-30 to FR-33 | Check medicine quantity before and after a sale line and a purchase row. | Stock decreases on sale, increases on purchase. |
| FR-34 to FR-36 | Open the expiry report; run STOCK, S_AMT and P_AMT in phpMyAdmin. | Expiring items within six months; items with quantity <= 50; period totals. |
