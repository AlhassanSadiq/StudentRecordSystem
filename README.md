# Student Record and Scholarship Management System (SRS-FUEZ)

A complete web-based application built with Laravel to manage university department student records, course registrations, grades, compute GPA/CGPA automatically on a 5.0 scale, and detect scholarship eligibility (CGPA >= 3.0) to notify students and their guardians via email.

## Academic Project Details

- **University:** Federal University of Education Zaria
- **Course:** Software Engineering (CSC 403)
- **Project Name:** Students Record System Development
- **Team Name:** Group Seven (7)

## Features

- **Role-based Access Control**: Admin, Lecturer, and Student user roles.
- **Admin Dashboard**: Manage students and courses. View overall dashboard analytics and an interactive GPA distribution chart.
- **Lecturer Dashboard**: View assigned courses, manage student grades with validation (0-100), and automated grade points calculation.
- **Student Dashboard**: View personal profile, enrolled courses, grades, and cumulative CGPA.
- **Automated Scholarship Detection**: Background service calculates GPA and triggers email notifications when a student achieves ≥ 3.0 CGPA.

## Setup Instructions

### Prerequisites

- PHP >= 8.2
- Composer
- MySQL Database
- Node.js & NPM

### Installation

1. **Install PHP Dependencies:**

   ```bash
   composer install
   ```

2. **Install NPM Dependencies & Build Assets:**

   ```bash
   npm install && npm run build
   ```

3. **Environment Setup:**
   Duplicate the `.env.example` file to `.env` (if not already present):

   ```bash
   cp .env.example .env
   ```

   Update the database configuration in your `.env` file to match your local MySQL settings:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=student_records
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Ensure you have created the `student_records` database in MySQL.

   Configure your `MAIL_*` credentials (e.g., Mailtrap or log) to test scholarship notification emails.

4. **Generate Application Key:**

   ```bash
   php artisan key:generate
   ```

5. **Run Migrations and Seed Dummy Data:**

   ```bash
   php artisan migrate:fresh --seed
   ```

   This command creates the necessary database tables and populates them with a dummy Admin, Lecturer, Course, and Student.

### Test Credentials (from Seeder)

- **Admin**: `admin@example.com` | `password`
- **Lecturer**: `lecturer@example.com` | `password`
- **Student**: `student@example.com` | `password`

### Running the Application

Start the local development server:

```bash
php artisan serve
```

Visit `http://localhost:8000` in your browser.
