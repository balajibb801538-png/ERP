# SJC ERP

PHP + MySQL academic management portal for St. Joseph's College ERP.

## Stack

- PHP 8+
- MySQL / phpMyAdmin
- HTML, CSS, JavaScript

## Setup

1. Open phpMyAdmin and import [database/schema.sql](/C:/xampp/htdocs/NewERP/database/schema.sql).
2. Start Apache and MySQL in XAMPP.
3. Visit `http://localhost/NewERP`.

## Initial Setup (No Demo Credentials)

1. After importing the schema, visit `http://localhost/NewERP/setup-admin.php` to create the first administrator account.
2. Sign in at `http://localhost/NewERP/admin-login.php`.
3. Enroll students from the Admin Dashboard (you will set each student's initial password during enrollment).

## Optional AI Integration

The admin AI advisor works with a built-in fallback generator by default.

If you want to connect a live Gemini endpoint, set:

- `GEMINI_API_KEY`
- `GEMINI_ENDPOINT`

If they are not set, the app still works and generates demo insights locally.
