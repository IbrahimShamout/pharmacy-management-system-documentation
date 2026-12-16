# M3 - Individual Discussion Notes

**Student:** Ibrahim Shammout | **University ID:** 202510587 | **Duration:** 5-7 minutes

## Suggested 6-minute outline

1. (30 s) What Pharmacia is and what M3 covers: architecture and UML views taken from the real code.
2. (60 s) Architecture: three-tier web app, page-controller PHP scripts, logic partly in database triggers and routines.
3. (60 s) Logical and component views: five layers; modules and the config.php dependency.
4. (60 s) Class view: no PHP classes exist, so the classes come from the database schema; routines and triggers appear as operations.
5. (90 s) Walk through SD-2 (pharmacist sale): customer, medicine, quantity check, INSERT into sales_items, trigger SALEINSERT, TOTAL_AMT.
6. (60 s) Two design decisions and two risks (DD-02, DD-06, DO-02, DO-05).
7. (30 s) How the diagrams were verified and what was not covered.

## Likely questions and short answers

| # | Question | Short answer |
|---|---|---|
| 1 | Why did you not draw PHP classes? | The code is procedural. A scan found no class definitions, only filtertable() in two files. The domain classes come from pharmacy.sql. |
| 2 | How do you know the diagrams are not imagined? | Every PHP file was scanned for includes, tables, CALL statements and sessions (SDD section 9.1), and the files were read. Class elements come from CREATE TABLE and constraint statements. |
| 3 | What happens to stock when a sale line is added or deleted? | Trigger SALEINSERT subtracts the quantity; trigger SALEDELETE adds it back. |
| 4 | Where is the invoice total calculated? | In the stored procedure TOTAL_AMT, called from pharm-pos2.php when Complete Order is pressed. |
| 5 | Why is part of the logic in the database? | It is a design decision inferred from the code (DD-02): rules apply whichever script writes the data. The trade-off is that rules are hidden from the PHP files. |
| 6 | What alternatives to page-controller scripts exist? | An MVC framework or layered classes with templates (DD-01). They separate concerns but add setup effort. |
| 7 | What is the main design risk in the sale flow? | The current sale is found as the latest sale_id, so simultaneous sellers could mix lines (DO-02, DD-06). |
| 8 | Where is authorization enforced? | Only in the delete scripts, which check the session user against table admin. View, add and update pages do not redirect unauthenticated users (KI-04). |
| 9 | What does the deployment look like? | A browser and one XAMPP server running Apache/PHP and MariaDB, connected by mysqli on localhost (README, config.php). |
| 10 | What is not covered? | Supplier, purchase, sales-view, report pages and pos2.php were not available; suppliers and purchase appear only in the class diagram. The system was not executed. |

## Results of the discussion (fill in after it takes place)

| Item | Entry |
|---|---|
| Date | |
| Examiner | |
| Questions asked | |
| Feedback received | |
| Actions to take | |
