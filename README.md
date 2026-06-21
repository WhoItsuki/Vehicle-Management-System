# VehicleManagementSystem

![Status](https://img.shields.io/badge/status-prototype-orange)
![PHP](https://img.shields.io/badge/PHP-%3E%3D7.4-blue)
![Composer](https://img.shields.io/badge/Composer-available-lightgrey)
![XAMPP](https://img.shields.io/badge/XAMPP-compatible-yellow)

A simple PHP/MySQL vehicle management web app built to run on XAMPP. This repository contains frontend PHP pages, server-side logic, and a SQL export to create the database schema.

## Quick Start

- Place the project folder inside your XAMPP `htdocs` (already placed here).
- Create the database and tables:

```sql
-- Open phpMyAdmin or use MySQL CLI and run:
SOURCE database_export.sql;
```

- Configure DB connection (if needed): edit [connectdb.php](connectdb.php) to set your MySQL credentials.
- Open the app in your browser:

```
http://localhost/VehicleManagementSystem/
```

The app entry page is [index.php](index.php).

## Notes

- The file `database_export.sql` contains CREATE TABLE statements for the app.
- Composer libraries are included in `vendor/` (no install required if the `vendor/` folder is already present).
- If you previously used `login.php`, it has been copied to `index.php` and references updated.

## Next steps

- Secure credentials in `connectdb.php` before deploying.
- Add a proper license and CI badges if you push this project to GitHub.

---

Created for local XAMPP development.
