# CIS 344 — Pharmacy Portal 2.0 (Fall 2026)

## Project Overview

Pharmacy Portal 2.0 is a pharmacy management website developed using PHP, MySQL/MariaDB, HTML, and CSS. The application allows users to manage patients, prescriptions, medication inventory, and sales.

The project uses stored procedures, views, triggers, and transactions to maintain data accuracy and prevent invalid database operations.

## Features

- Add new users and prevent duplicate usernames.
- Add and view prescriptions.
- View patient prescription history.
- Display medication inventory.
- Filter medications by low-stock threshold.
- Process medication sales.
- Automatically update inventory after a successful sale.
- Reject sales with insufficient inventory.
- Prevent negative inventory quantities.

## Technologies Used

- PHP
- MySQL/MariaDB
- HTML and CSS
- XAMPP
- phpMyAdmin
- GitHub

## Project Structure

```text
PharmacyPortal2/
├── index.php
├── PharmacyDatabase.php
├── PharmacyServer.php
├── style.css
├── README.md
├── templates/
│   ├── home.php
│   ├── addPrescription.php
│   ├── viewPrescription.php
│   ├── addUser.php
│   ├── viewInventory.php
│   ├── patientHistory.php
│   ├── lowStock.php
│   └── processSale.php
└── sql/
    ├── schema.sql
    ├── seed.sql
    ├── procedures.sql
    ├── views.sql
    └── triggers.sql
```

## Installation and Setup

1. Download or clone this repository.
2. Name the project folder `PharmacyPortal2`.
3. Move the project folder into the XAMPP htdocs directory.

**macOS:**

`/Applications/XAMPP/xamppfiles/htdocs/`

**Windows:**

`C:\xampp\htdocs\`

4. Open XAMPP and start Apache and MySQL.
5. Open phpMyAdmin at `http://localhost/phpmyadmin/`.
6. For a new installation, create a database named `pharmacy_portal_db`.
7. Select the database and import the SQL files in the following order:

   - schema.sql
   - seed.sql
   - procedures.sql
   - views.sql
   - triggers.sql

8. Open the application at:

   `http://localhost/PharmacyPortal2/`

Do not import the SQL files again into an existing working database.

## Database Configuration

The application supports the following environment variables:

| Variable | Local Default |
|---|---|
| PHARMACY_DB_HOST | localhost |
| PHARMACY_DB_PORT | 3306 |
| PHARMACY_DB_NAME | pharmacy_portal_db |
| PHARMACY_DB_USER | root |
| PHARMACY_DB_PASSWORD | Empty |

These defaults are intended for local classroom use only. Real database credentials should not be published.

## Database Tables

- Users
- Medications
- Prescriptions
- Inventory
- Sales

Primary keys, foreign keys, and constraints are used to maintain relationships and data accuracy.

## Stored Procedures

- `AddOrUpdateUser` — Manages user records.
- `ProcessSale` — Records sales and updates medication inventory using a transaction.

## Views

- `lowinventory`
- `medicationinventoryview`
- `patientprescriptionsummaryview`

## Trigger

`CheckInventory` prevents inventory quantities from being updated to negative values.

## Testing

The application was tested using the following scenarios:

- Creating a valid patient.
- Rejecting duplicate usernames.
- Adding a valid prescription.
- Rejecting an invalid patient.
- Viewing all prescriptions.
- Viewing patient prescription history.
- Displaying medication inventory.
- Filtering low-stock medications.
- Processing a successful sale.
- Verifying inventory and sales updates.
- Rejecting a sale with insufficient inventory.
- Verifying that failed sales do not change database records.
- Rejecting negative inventory updates.

