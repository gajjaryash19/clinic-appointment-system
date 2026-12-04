# CarePulse Clinic Manager

A polished, responsive clinic administration system built with PHP, PDO, MySQL, CSS, and vanilla JavaScript.

## Features

- Dashboard with doctors, patients, and today's appointment totals
- Today's schedule with live appointment statuses
- Doctor management with add, edit, and delete actions
- Patient registration with age, gender, contact, and address details
- Appointment booking, filtering, status updates, and cancellation
- Responsive sidebar and mobile navigation
- Accessible modals, flash notifications, keyboard controls, and live table search
- Automatic database and schema creation on first application run

## Requirements

- XAMPP or another Apache/PHP/MySQL environment
- PHP 8.0 or newer
- MySQL 5.7+ or MariaDB
- PHP PDO MySQL extension

## Installation

1. Place the project in `C:\xampp\htdocs\practice-1`.
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open `http://localhost/practice-1/index.php`.
4. The application will create the `clinic_db` database and required tables automatically when the MySQL server is available.

To install the schema and sample data manually, open phpMyAdmin and import:

```text
sql/schema.sql
```

## Database Configuration

Database settings are in `config/db.php`:

```php
DB_HOST = '127.0.0.1'
DB_NAME = 'clinic_db'
DB_USER = 'root'
DB_PASS = ''
```

Update these constants if your local MySQL credentials differ.

## Project Structure

```text
practice-1/
|-- assets/
|   |-- css/style.css
|   `-- js/app.js
|-- config/db.php
|-- includes/
|   |-- header.php
|   `-- footer.php
|-- sql/schema.sql
|-- appointments.php
|-- doctors.php
|-- index.php
|-- patients.php
`-- README.md
```

## Usage

- Use **Dashboard** for a daily clinic overview.
- Use **Doctors** to maintain physician records.
- Use **Patients** to register and edit patient records.
- Use **Appointments** to book visits, filter schedules, update statuses, or cancel appointments.

All form values are HTML-escaped in output, and PDO prepared statements are used for database operations.
