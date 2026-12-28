# MediCare – Hospital Management System

MediCare is a beginner-friendly Hospital Management System built with **PHP, MySQL, HTML, CSS and JavaScript**. It demonstrates core database and web-development concepts through a small administrative application.

## Features
- Administrator login with hashed passwords and PHP sessions
- Dashboard with patient, doctor, appointment and pending-bill counts
- Patient registration and search
- Doctor records and department assignment
- Department management
- Appointment scheduling and status updates
- Basic billing and payment-status tracking
- PDO prepared statements, output escaping and CSRF tokens

## Technology stack
- HTML5 and CSS3
- JavaScript
- PHP 8+
- MySQL / MariaDB
- PDO
- XAMPP for local development

## Project structure
```text
medicare_hospital_management/
├── assets/
│   ├── app.js
│   └── style.css
├── config/
│   └── database.php
├── docs/
│   ├── DATABASE.md
│   ├── DEPLOYMENT.md
│   └── ER_DIAGRAM.md
│   └── GITHUB_GUIDE.md
├── includes/
│   ├── footer.php
│   ├── functions.php
│   └── header.php
├── appointments.php
├── billing.php
├── database.sql
├── departments.php
├── doctors.php
├── index.php
├── login.php
├── logout.php
├── patients.php
├── setup_admin.php
└── README.md
```

## Installation
See [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md) for the full XAMPP setup guide and [docs/GITHUB_GUIDE.md](docs/GITHUB_GUIDE.md) for publishing this project on GitHub.

Quick steps:
1. Put the project folder inside `htdocs`.
2. Start Apache and MySQL.
3. Import `database.sql` using phpMyAdmin.
4. Verify `config/database.php`.
5. Run `setup_admin.php` once, then delete it.
6. Open `http://localhost/medicare_hospital_management/login.php`.

Demo credentials for a fresh local setup:
- Email: `admin@medicare.local`
- Password: `Admin@123`

**Change or remove the demo credentials after setup. Never deploy the demo account to a public server.**

## Database and ER diagram
The database contains six tables: `admins`, `departments`, `doctors`, `patients`, `appointments`, and `bills`.

See:
- [Database documentation](docs/DATABASE.md)
- [ER diagram (Mermaid)](docs/ER_DIAGRAM.md)

GitHub can render the Mermaid ER diagram in the Markdown file.

## GitHub publishing checklist
- [ ] Run the application locally and test each workflow.
- [ ] Remove `setup_admin.php` after creating your local admin, or replace it with a safer one-time setup process before publishing.
- [ ] Do not commit real patient information or passwords.
- [ ] Add screenshots of your own running application to `docs/screenshots/`.
- [ ] Confirm database credentials are appropriate for a local demo.
- [ ] Add a license if you want to specify reuse permissions.

## Future improvements
- Role-based accounts (receptionist, doctor, administrator)
- Edit and archive patient records
- Doctor availability and appointment conflict handling
- Prescription and medical-history modules
- Printable invoices
- Reports and export to CSV
- Pagination and improved search
- Automated tests

## Academic project disclaimer
This project is for learning and demonstration only. It is **not** a production-ready hospital information system. Do not enter real patient data or use it for clinical, billing or operational decisions. It has not undergone healthcare security, privacy or regulatory review.

## Author
**Anukriti Rani**  
BCA Student – Sikkim Manipal Institute of Technology

---
Built as an academic web-development and database-management project.
