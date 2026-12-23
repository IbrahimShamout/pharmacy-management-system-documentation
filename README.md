# Pharmacy Management System — Documentation Project

## Student
- Name: Ibrahim Shammout
- Major: Software Engineering
- University ID: 202510587
- Course: Software Documentation

## Selected application
Pharmacia, a PHP/MySQL pharmacy application with an HTML/CSS/JavaScript interface.
Original system: [https://github.com/Varshini-E/Pharmacy-Management-System](https://github.com/Varshini-E/Pharmacy-Management-System)
Documentation repository: [https://github.com/IbrahimShamout/pharmacy-management-system-documentation](https://github.com/IbrahimShamout/pharmacy-management-system-documentation)
The student documents the system and does not claim authorship of the upstream application.

## Review scope and status
Revision 3 (M2) adds the Software Requirements Specification.
Revision 4 (M3) adds the Software Design Description, derived from code reading.
Revision 5 (M4) adds code comments and a module interface specification; the Doxygen output was not generated.
The requirements were extracted from the upstream source files and database script: pharmacy.sql, config.php, the login/logout pages, the admin and pharmacist dashboards, the inventory, customer and employee pages, the point-of-sale pages and expiryreport.php.
Not reviewed: the supplier, purchase, sales-view, salesitems-view, stockreport and salesreport pages. They are listed as not reviewed in the SRS and no requirement is claimed for them.
No runtime testing has been completed. The finding KI-05 in the SRS is derived from code reading and is not confirmed by running the system.
Instructor approval and the source commit identifier remain to be confirmed.

## M1 documents
- M1_Documentation_Plan.docx
- M1_Documentation_Gap_Analysis.docx
- M1_Task_and_Contribution_Distribution.docx

## M2 documents
- [M2_SRS.md](M2_SRS.md) - Software Requirements Specification (Markdown version)
- Pharmacia_SRS_M2.pdf - Software Requirements Specification (PDF)
- Pharmacia_SRS_M2.docx - Software Requirements Specification (Word)
The SRS contains 36 functional and 12 non-functional requirements and a traceability matrix linking each requirement to source files and database routines.

## M3 - Software Design Description (SDD)
- [M3_SDD.md](M3_SDD.md) - the SDD with architecture views and UML diagrams
- [Pharmacia_SDD_M3.pdf](Pharmacia_SDD_M3.pdf) - PDF version
- [M3_Discussion_Notes.md](M3_Discussion_Notes.md) - discussion notes

## M4 - Code and Interface Documentation
- [M4_Module_Interface_Specification.md](M4_Module_Interface_Specification.md) - module interface specification (replaces OpenAPI; the system has no API)
- [Pharmacia_M4_Module_Interface_Spec.pdf](Pharmacia_M4_Module_Interface_Spec.pdf) - PDF version
- [documented_source](documented_source) - PHP files with documentation comments
- [README_M4.md](README_M4.md) - how to generate the Doxygen output (not run yet)

## Documentation references
IEEE 830 for the structure of the SRS; ISO/IEC/IEEE 29148 for organizing requirements; IEEE 1016 for design descriptions.
No claim of full formal compliance is made.

## Next verification activities
1. Record the exact upstream revision and obtain instructor approval.
2. Review the supplier, purchase and report pages that were not available for the M2 review.
3. Compare the existing diagrams against the database.
4. Install in an isolated local environment with test data and validate workflows, including KI-05.
5. Update gap findings, task status and installation instructions with evidence.
6. Run Doxygen on documented_source and publish the output.

## Attribution and reuse
This repository contains student documentation. The documented_source folder contains copies of the upstream PHP files with added documentation comments only.
No license file was visible in the reviewed upstream root listing; verify reuse permission before redistributing source code.
Do not publish real patient/customer data or credentials. The university ID above will be public if this repository is public.
