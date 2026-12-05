# Campus Equipment & Lab Inventory Borrowing System

A responsive web application built with **Laravel** and **MySQL** for managing campus lab/UKM equipment inventory, member accounts, announcements, and borrowing/returning workflows.

---

## Prerequisites

Make sure you have the following installed on your computer before starting:
* **PHP 8.2+**
* **Composer**
* **MySQL** (via Laragon, XAMPP, Docker, or standalone MySQL)
* **Git**

---

## Quick Setup Guide (For Teammates)

Follow these steps after cloning the repository to run the project locally:

### 1. Clone the Repository
Open your terminal (PowerShell, CMD, or Git Bash) and run:
```bash
git clone <YOUR_GITHUB_REPO_URL>
cd campus-inventory-system
```

### 2. Install PHP Dependencies
```bash
composer install
```

### 3. Create Your Environment File (`.env`)
Copy the example environment file and generate a new application key:

* **Windows (PowerShell / CMD):**
  ```powershell
  copy .env.example .env
  php artisan key:generate
  ```
* **Mac / Linux / Git Bash:**
  ```bash
  cp .env.example .env
  php artisan key:generate
  ```

### 4. Configure Your MySQL Database
1. Start **MySQL** (e.g., via Laragon or XAMPP) and create an empty database named `campus_inventory` (or `laraveldb`).
2. Open the `.env` file in your code editor and update the database section to match your local MySQL settings:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=campus_inventory
   DB_USERNAME=root
   DB_PASSWORD=
   ```

### 5. Run Migrations, Seeders & Storage Link
Run these commands to build the tables, populate sample campus data, and link the photo upload folder:
```bash
php artisan migrate:fresh --seed
php artisan storage:link
```
*(Note: On Windows, if `storage:link` gives a permission error, run your terminal as **Administrator** or enable Windows Developer Mode.)*

### 6. Start the Development Server
```bash
php artisan serve
```
Open your browser and go to: **`http://127.0.0.1:8000`**

---

## Demo Accounts (Pre-Seeded)

You can immediately test all roles using these seeded accounts:

| Role | Email | Password | Status |
| :--- | :--- | :--- | :--- |
| **Admin (Lab Coordinator)** | `admin@campus.ac.id` | `password` | Active |
| **Member (Student)** | `budi@student.campus.ac.id` | `password` | Active |
| **Member (Suspended Test)** | `siti@student.campus.ac.id` | `password` | Suspended (Blocked on login) |

---

## Team Workflow Tips (Git)

* **Before starting work:** Always pull the latest changes from GitHub:
  ```bash
  git pull origin main
  ```
* **After making changes (views, PDF manual, SQL export, etc.):**
  ```bash
  git add .
  git commit -m "Describe what you updated"
  git push origin main
  ```
* **Never commit `.env` or `vendor/`** — Laravel's `.gitignore` already excludes them automatically.
