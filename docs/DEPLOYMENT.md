# Local Installation Guide

## Requirements
- Windows, macOS or Linux
- XAMPP (Apache, PHP and MySQL)
- Web browser

## Steps
1. Copy the `medicare_hospital_management` folder into XAMPP's `htdocs` directory.
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Select **Import**, choose the project's `database.sql`, and run the import.
5. Check `config/database.php`. The default XAMPP values are host `localhost`, database `medicare_hms`, username `root`, and an empty password.
6. Visit `http://localhost/medicare_hospital_management/setup_admin.php` once.
7. The setup page creates a demo administrator. Default local credentials:
   - Email: `admin@medicare.local`
   - Password: `Admin@123`
8. Immediately delete `setup_admin.php` after successful setup.
9. Visit `http://localhost/medicare_hospital_management/login.php`.

## First-use workflow
1. Sign in as the administrator.
2. Add departments if needed.
3. Add doctors and their department.
4. Register patients.
5. Book appointments.
6. Create bills and update payment status.

## Troubleshooting
- Database connection error: verify Apache/MySQL are running and check `config/database.php`.
- Unknown database: import `database.sql` again.
- Blank page: check the Apache/PHP error log and PHP version.
- Admin setup says account exists: use the existing account or reset the local database for a fresh demo.

## Important
This is a learning project. Do not use real patient data or deploy it as a real hospital system. It has not been designed, audited or certified for healthcare privacy, clinical safety or regulatory compliance.
