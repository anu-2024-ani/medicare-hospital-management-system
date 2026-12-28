# GitHub Guide – MediCare Hospital Management System

## 1. Prepare the Project
- Extract the project ZIP.
- Run the application locally using XAMPP.
- Import the database using phpMyAdmin.
- Test all available features.
- Remove setup scripts and demo credentials before deployment.
- Never upload real patient information.

## 2. Create a GitHub Repository
1. Sign in to https://github.com.
2. Click **New Repository**.
3. Repository name: `medicare-hospital-management-system`.
4. Add the description:

   A PHP and MySQL-based hospital management system for managing patients, doctors, departments, appointments and billing.

5. Select Public.
6. Create the repository.

## 3. Upload the Project Using Git

Open the terminal inside the project folder:

```bash
git init
git add .
git commit -m "Initial commit: MediCare Hospital Management System"
git branch -M main
git remote add origin https://github.com/YOUR-USERNAME/medicare-hospital-management-system.git
git push -u origin main
```

Replace `YOUR-USERNAME` with your GitHub username.

If the repository already exists and is connected, you don't need to run `git remote add origin` again.

## 4. Suggested GitHub Topics

- php
- mysql
- html
- css
- javascript
- hospital-management-system
- pdo
- bca-project
- database-management

## 5. Add Screenshots

Create a folder named `docs/screenshots/`.

Add screenshots of your actual application:

- Login page
- Dashboard
- Patient management
- Doctor management
- Appointment management
- Billing page

## 6. Git Branching and Commits

Create a feature branch:

```bash
git switch -c feature/doctor-search
```

After making changes:

```bash
git add .
git commit -m "feat: add doctor search"
git push -u origin feature/doctor-search
```

Create a Pull Request on GitHub and merge it after reviewing your changes.

## 7. Make Your Repository Professional

- Keep README.md updated.
- Include the ER diagram.
- Add database documentation.
- Include installation instructions.
- Use meaningful commit messages.
- Create GitHub Issues for future improvements.
- Pin the repository to your GitHub profile.

## 8. Important Note

MediCare is an academic learning project, not a production-ready hospital system. Do not use real patient information or deploy it for real clinical or billing operations.