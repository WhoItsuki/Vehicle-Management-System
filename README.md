# Vehicle Management System

<div align="center">

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?logo=javascript&logoColor=black)
![CSS3](https://img.shields.io/badge/CSS3-Styles-1572B6?logo=css3&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.x-7952B3?logo=bootstrap&logoColor=white)
![Status](https://img.shields.io/badge/Status-Active-success)

</div>

A role-based web application for managing vehicle bookings, driver records, user profiles, and maintenance tracking for a transport or fleet operation.

## Overview

This project is designed for organizations that manage a shared vehicle pool and need a simple internal system for:

- user vehicle booking requests
- admin approval and monitoring
- driver profile and work assignment management
- vehicle maintenance and repair record tracking
- dashboard summaries for maintenance costs and booking activity

The application supports three main roles:

- Admin
- User
- Driver

Each role has a dedicated dashboard and access to different features.

## Features

### User features
- submit vehicle booking forms
- view booking history
- manage personal profile
- view available driver profiles

### Admin features
- review and approve booking requests
- view vehicle and maintenance records
- manage vehicle-related information
- view summary data and maintenance statistics
- inspect driver profiles and user records

### Driver features
- view latest bookings assigned to them
- manage maintenance records for vehicles
- check booking history
- update personal profile
- monitor maintenance costs by category

### Additional features
- role-based login system
- Google Sign-In integration
- database-backed records using MySQL
- dashboard charts for maintenance summaries
- notification-style pages for current booking updates

## Tech Stack

- PHP
- MySQL
- JavaScript
- CSS
- HTML
- Chart.js
- Google API Client for PHP
- PHPMailer
- XAMPP / Apache server

## Project Structure

```text
VehicleManagementSystem/
├── addcategory.php
├── addmaintenance.php
├── addpesanan.php
├── connectdb.php
├── database/
│   └── database_export.sql
├── javascript/
│   └── logoutconfirmation.js
├── image/
├── php/
├── vendor/
├── *.php
├── homepage.css
├── login.css
├── style.css
├── composer.json
├── index.php
├── README.md
└── ...
```

## Database Setup

1. Start Apache and MySQL in XAMPP.
2. Import the SQL file from:
   `database/database_export.sql`
3. Make sure the database name matches the configuration in `connectdb.php`:

```php
$database = 'vehiclemanagement';
```

If needed, update the credentials in `connectdb.php` to suit your local environment.

## Local Run

1. Place the project in your local web server folder, for example:
   `C:/xampp/htdocs/VehicleManagementSystem`
2. Open your browser and visit:
   `http://localhost/VehicleManagementSystem/`
3. Log in using the relevant role or create records in the database.

## Usage

### Login
The system starts at `index.php`, where users can select a role and sign in.

### Roles
- User: book vehicles and track reservations
- Admin: approve requests and manage system records
- Driver: manage assigned vehicle records and maintenance tasks

## Notes

This project is a straightforward PHP + MySQL web app intended for learning, academic use, or internal fleet administration. It is not a production-ready SaaS system and may require additional validation, security hardening, and feature expansion for real-world deployment.

## License

This project is provided as-is for educational and internal project use.

---

Built for vehicle management and operational workflow tracking.
