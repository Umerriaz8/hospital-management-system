# CarePoint Hospital Management System

A PHP + MySQL academic portfolio project with Bootstrap UI.

## Requirements
- XAMPP (Apache + MySQL + PHP 8+ recommended)
- Web browser
- phpMyAdmin

## Setup (XAMPP)
1. Extract `hospital_management_system.zip`.
2. Copy the `hospital_management_system` folder into `C:\xampp\htdocs\`.
3. Start Apache and MySQL from XAMPP Control Panel.
4. Open `http://localhost/phpmyadmin`.
5. Select **Import**, choose `database.sql`, and import it.
6. Open `config.php`. The default MySQL settings are `root` with an empty password. Update these if your setup differs.
7. Visit `http://localhost/hospital_management_system/login.php`.

## Demo login
- Email: `admin@carepoint.com`
- Password: `password`

## Included modules
- Dashboard
- Patient CRUD (create, view, update, delete)
- Doctor CRUD
- Appointment booking and status management
- Medical records
- Billing and payment status

## Notes
- This is an educational portfolio project, not a production clinical system.
- Do not enter real patient or medical data.
- Before public deployment, add stronger role-based access, audit logging, backups,
  rate limiting, secure HTTPS configuration, and a password-change workflow.
- Change the demo password before deployment.
- Bootstrap is loaded from a CDN, so the interface needs an internet connection unless you download Bootstrap locally.
