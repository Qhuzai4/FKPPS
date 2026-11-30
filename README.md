# FK Postgraduate Presentation System (FKPPS)

A web-based academic management system built for the Faculty of Computing (FK), Universiti Malaysia Pahang Al-Sultan Abdullah (UMPSA) to streamline postgraduate proposal defense and project presentation workflows.

## Overview

FKPPS centralizes and automates the end-to-end postgraduate presentation lifecycle—from candidate registration and document submission to session scheduling, examiner allocation, evaluation grading, and automated result reporting.

## Core Modules & Features

1. **User Profile Management**
   - Role-based authentication and access control (Students, Examiners, Coordinators/Managers).
   - Account registration approval workflows and secure profile/password management.
2. **Presentation Submission**
   - Digital submission portal for postgraduate proposal defense and presentation documents.
   - Submission status tracking for candidates and coordinators.
3. **Scheduling & Allocations**
   - Structured presentation session scheduling.
   - Examiner appointment and panel allocation workflows.
4. **Evaluation & Reporting**
   - Digital evaluation forms for examiners to record marks and feedback.
   - Official evaluation report generation in PDF format using **DomPDF**.
   - Automated email notifications alerting students once evaluation results are published.

## Tech Stack

- **Backend Framework:** Laravel (PHP)
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, Laravel Blade
- **PDF Generation:** barryvdh/laravel-dompdf

## Getting Started

### Prerequisites

- PHP >= 8.1
- Composer
- MySQL / MariaDB (e.g., via XAMPP or Laravel Herd)
- Node.js & NPM (if compiling frontend assets)

### Installation

1. **Clone the repository:**
   ```bash
   git clone [https://github.com/](https://github.com/)<your-username>/<fkpps-repo>.git
   cd <fkpps-repo>
   ```

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Configure environment variables:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Set up the database & mail settings in `.env`:**
   Update the following keys in your `.env` file to match your local MySQL and SMTP configuration:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=fkpps
   DB_USERNAME=root
   DB_PASSWORD=

   MAIL_MAILER=smtp
   MAIL_HOST=<your-smtp-host>
   MAIL_PORT=587
   MAIL_USERNAME=<your-email>
   MAIL_PASSWORD=<your-app-password>
   ```

5. **Run database migrations (and seeders, if applicable):**
   ```bash
   php artisan migrate --seed
   ```

6. **Create the storage symlink (for uploaded presentation files):**
   ```bash
   php artisan storage:link
   ```

### Running the Application

Start the local development server:

```bash
php artisan serve
```

Visit `http://127.0.0.1:8000` in your browser.

## Author

- **Mohd Nur Qhuzairey Bin Ruslan** — [GitHub Profile](https://github.com/<your-username>)
