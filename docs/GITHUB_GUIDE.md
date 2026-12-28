# GitHub Guide – MediCare Hospital Management System

This guide explains how to publish your project as a GitHub repository.

## 1. Prepare the project
1. Download and extract the project ZIP.
2. Run it locally using the instructions in `docs/DEPLOYMENT.md`.
3. Test the login, patient registration/search, doctor creation, departments, appointments and billing.
4. Use fictional sample data only. Never add real patient records, phone numbers or personal medical information.
5. Take screenshots of your own running project and save them in `docs/screenshots/`.
6. Remove `setup_admin.php` after creating your local administrator. Do not publish a publicly accessible setup script with a known default password.

## 2. Create a GitHub repository
1. Sign in at https://github.com.
2. Click **New repository**.
3. Repository name: `medicare-hospital-management-system`.
4. Description: `A PHP and MySQL hospital management system for patient records, doctors, appointments, departments and billing.`
5. Choose **Public** if you want it visible in your portfolio.
6. Do not initialize with another README if you already have this project's README.
7. Create the repository.

## 3. Upload using Git (recommended)
Open a terminal inside the extracted project folder and run:

```bash
git init
git add .
git status
git commit -m "chore: initial MediCare hospital management system"
git branch -M main
git remote add origin https://github.com/YOUR-USERNAME/medicare-hospital-management-system.git
git push -u origin main
```

Replace `YOUR-USERNAME` with your GitHub username.

Before `git commit`, inspect `git status`. Confirm there are no real patient details, passwords, local database dumps or unnecessary uploaded files.

## 4. Suggested repository topics
Add these topics in the repository's About/settings area:

`php` `mysql` `html` `css` `javascript` `hospital-management-system` `pdo` `bca-project` `database-management`

## 5. Add screenshots
Create this folder and add screenshots captured from your actual running application:

```text
docs/
└── screenshots/
    ├── login.png
    ├── dashboard.png
    ├── patients.png
    ├── doctors.png
    ├── appointments.png
    └── billing.png
```

Then add a section to README.md:

```markdown
## Screenshots

### Dashboard
![Dashboard](docs/screenshots/dashboard.png)

### Patient Management
![Patients](docs/screenshots/patients.png)

### Appointment Management
![Appointments](docs/screenshots/appointments.png)
```

Do not use sample internet images as if they were screenshots of your own application.

## 6. Learn branches and commits
For a new feature, create a separate branch:

```bash
git switch -c feature/doctor-search
```

After implementing and testing the feature:

```bash
git add .
git commit -m "feat: add doctor search"
git push -u origin feature/doctor-search
```

Open a Pull Request on GitHub, review the changes, and merge it into `main`.

Useful commit message examples:
- `feat: add patient search`
- `fix: prevent duplicate doctor appointment slots`
- `docs: add ER diagram and installation guide`
- `style: improve mobile dashboard layout`
- `test: add appointment workflow checks`

## 7. Make the repository professional
- Keep the README accurate and up to date.
- Include the ER diagram and database documentation.
- Add screenshots from the actual application.
- Use meaningful commit messages.
- Create GitHub Issues for bugs and future features.
- Pin the repository on your GitHub profile after it is ready.
- Be prepared to explain each PHP file, SQL table, primary key, foreign key and relationship.

## 8. Important security and academic note
This is a learning project, not a production hospital system. Do not deploy it for real patient care, real billing or storage of real health information. Before any public deployment, it needs a professional security, privacy and regulatory review.
