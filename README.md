# Student Record and Scholarship Management System (SRS-FUEZ)

SRS-FUEZ is a robust, web-based Student Information System (SIS) designed for the **Federal University of Education Zaria**. It streamlines the management of academic records, automate GPA/CGPA calculations, and features an intelligent scholarship detection system.

---

## 🎓 Project Overview

* **University:** Federal University of Education Zaria
* **Course:** Software Engineering (CSC 403)
* **Project Name:** Students Record System Development
* **Team Name:** Group Seven (7)

---

## 🚀 Key Features

### 🏛️ Administrative Management

* **Student Lifecycle**: Full CRUD operations for student profiles.
* **Academic Inventory**: Manage courses, department details, and academic sessions.
* **Lecturer Assignments**: Assign lecturers to specific courses.
* **Analytics Dashboard**: Real-time stats on total students, courses, and an interactive GPA distribution chart.

### 👨‍🏫 Lecturer Portal

* **Course Management**: Access a list of assigned courses.
* **Grade Entry**: Secure portal for inputting student scores (0-100).
* **Auto-Calculation**: System automatically converts raw scores into Grade Points (A=5, B=4, etc.) based on the 5.0 scale.

### 🎓 Student Experience

* **Academic Transcript**: Real-time view of enrolled courses and grades.
* **CGPA Monitoring**: Automatic calculation of current Semester GPA and Cumulative GPA.
* **Profile Privacy**: Secure access to personal academic history.

### 🛡️ Scholarship Detection (Unique Feature)

The system includes a **ScholarshipDetectorService** that:

1. Monitors student performance after grade updates.
2. Identifies students who achieve or maintain a **CGPA ≥ 3.0**.
3. Automatically triggers email notifications to the **Student** and their **Guardian** congratulating them on their scholarship eligibility.

---

## 📂 Project Structure

This project follows the standard Laravel MVC (Model-View-Controller) architecture with a dedicated service layer for business logic.

```text
StudentRecordSystem/
├── app/
│   ├── Http/Controllers/    # Application logic (Admin, Lecturer, Student)
│   ├── Models/              # Database entities (Student, Course, Grade, etc.)
│   ├── Services/            # Business logic (GPACalculator, ScholarshipDetector)
│   ├── Mail/                # Email templates and classes
│   └── Providers/           # System service providers
├── config/                  # Global application configurations
├── database/
│   ├── migrations/          # Database schema definitions
│   └── seeders/             # Initial dummy data for testing
├── resources/
│   ├── views/               # Blade templates (UI components and pages)
│   └── js/                  # Frontend assets and styling
├── routes/
│   └── web.php              # Application URL definitions
└── public/                  # Entry point (index.php) and static assets
```

---

## 🛠️ Technology Stack

* **Backend**: PHP 8.2+ (Laravel 11 framework)
* **Frontend**: Blade Templating Engine, Tailwind CSS (via Vite), Chart.js
* **Database**: MySQL
* **Email**: Laravel Mail (supports SMTP, Mailtrap, etc.)

---

## ⚙️ Installation & Setup

### Option 1: Standard Installation (Any OS)

#### Prerequisites (System)

* PHP >= 8.2
* Composer (PHP dependency manager)
* Node.js & NPM
* MySQL Server

#### Step 1: Clone and Setup Dependencies

```bash
git clone <repository-url>
cd StudentRecordSystem
composer install
npm install && npm run build
```

#### Step 2: Environment Configuration

Copy the sample environment file:

```bash
cp .env.example .env
```

Update your `.env` with your database credentials:

```env
DB_DATABASE=student_records
DB_USERNAME=root
DB_PASSWORD=your_password
```

#### Step 3: Application Initialization

```bash
php artisan key:generate
php artisan migrate:fresh --seed
```

#### Step 4: Start the Server

```bash
php artisan serve
```

---

### Option 2: Windows Installation (using Laragon)

#### Prerequisites (Laragon)

* [Laragon](https://laragon.org/download/) installed (Full version recommended).
* PHP 8.2+ configured in Laragon.
* Node.js installed.

#### Step 1: Place Project in Laragon

1. Extract the project folder into your Laragon `www` directory (usually `C:\laragon\www\StudentRecordSystem`).
2. Open **Laragon** and click **Start All**.

#### Step 2: Configure Database

1. Click the **Database** button in Laragon (or use phpMyAdmin).
2. Create a new database named `student_records`.

#### Step 3: Setup Project (via Terminal)

1. In Laragon, click the **Terminal** button.
2. Navigate to the project: `cd StudentRecordSystem`
3. Run the following commands:

   ```bash
   composer install
   npm install
   npm run build
   copy .env.example .env
   php artisan key:generate
   ```

4. Open the `.env` file and set:

   ```env
   DB_DATABASE=student_records
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Run migrations:

   ```bash
   php artisan migrate:fresh --seed
   ```

#### Step 4: Access Application

Visit `http://StudentRecordSystem.test` or whichever URL Laragon generated for you.

---

## 🔑 Test Credentials (Default Seeder)

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@example.com` | `password` |
| **Lecturer** | `lecturer@example.com` | `password` |
| **Student** | `student@example.com` | `password` |

---

## 📝 Developer Note

The logic for GPA calculation is centralized in `app/Services/GPACalculatorService.php` to ensure accuracy across both the Student dashboard and the Scholarship detection module.
