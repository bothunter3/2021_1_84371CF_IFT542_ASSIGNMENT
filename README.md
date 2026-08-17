# Student Registration Web Application, Security Assessment

IFT 542, Web Application Security, Practical Assignment
Name: Elijah Promise Ifedayo
Matriculation Number: 2021/1/84371CF



## What This Is

A prototype Student Registration Web Application built to demonstrate, for each of Task 1, Task 2, and Task 3 of the assignment, a working vulnerability and a working, tested fix, grounded in the IFT 542 course handout.

## Main Report

See the repository root file `../2021_1_84371CF_IFT542_Assignment_Report.docx` for the full written report, covering all three tasks with explanations, code, and evidence screenshots.

## Requirements

PHP 8.1 or later, with the pdo_sqlite extension enabled. No external libraries or Composer packages are required. See docs/SBOM.md for full dependency details.

## Setting Up the Database

Run these once, in order, from the project root, before running any tests:

```
php setup_db.php
php add_attempts_table.php
php add_logs_table.php
php rehash_passwords.php
```

This creates database/student_registration.sqlite with one seeded test student:
Username: student1@local.edu
Password: StudentPass123!

## Project Structure

- src/auth/, login logic, vulnerable and secure versions
- src/profile/, profile display and update, vulnerable and secure versions
- src/urlpreview/, SSRF demonstration, vulnerable and secure versions
- src/config/, database connection and environment configuration
- src/utils/security.php, shared functions for escaping, CSRF, security headers, and logging
- tests/, all exploit demonstrations and secure version proofs
- docs/, the full report, the data flow diagram, evidence images, and supporting documents

## Running the Tests

Each file in tests/ can be run directly, for example:

```
php tests/task2_auth_test.php
```

This runs the consolidated Task 2 automated test suite, covering valid login, invalid credential rejection, SQL injection neutralisation, and secure password storage, all in one pass.

For tests involving sessions, pass a session save path:

```
php -d session.save_path=/tmp tests/test_lockout.php
```

## Supporting Documents

- docs/SBOM.md, software bill of materials
- docs/ethics_statement.md, signed ethics statement
- docs/incident_response_runbook.md, one page incident response runbook
- docs/task1_dfd.mmd, Mermaid source for the data flow diagram

## Ethics Note

All testing described in this project was carried out exclusively against this self built, isolated prototype, using entirely fictitious data. No real system, real credentials, or real personal data were used at any point. See docs/ethics_statement.md for the full statement.
