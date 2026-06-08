# Smart Laboratory Equipment Booking and Tracking System (SLEBTS)

## Project Description
SLEBTS is a professional web-based system for universities and colleges to manage laboratory equipment booking, borrowing, return tracking, and maintenance records.

## Problem Statement
Many laboratories still rely on manual books or spreadsheets to record equipment requests and returns. This causes delays, lost records, poor stock visibility, and weak accountability when equipment is damaged or overdue.

## Objectives
- Allow students to request laboratory equipment online.
- Allow technicians to approve, reject, issue, and receive equipment.
- Allow administrators to manage users, students, technicians, equipment, categories, reports, and system activity.
- Track availability, borrowing history, returned items, damaged items, and maintenance work.

## Features
- Secure login, registration, password hashing, sessions, and role-based access control.
- Admin dashboard with total equipment, available stock, borrowed equipment, pending requests, damaged equipment, and maintenance records.
- Equipment CRUD with search and category filtering.
- Student booking requests with status tracking and notifications.
- Technician request approval, equipment issuing, return recording, condition updates, and maintenance records.
- Reports page for booking, borrowing, and maintenance activity.
- Responsive academic technology interface using custom CSS.

## User Roles
- Admin: manages users, students, technicians, equipment, categories, reports, and activities.
- Student: registers, logs in, searches equipment, submits requests, tracks status, views notifications, and reports damage.
- Lab Technician: approves requests, issues equipment, records returns, updates conditions, and manages maintenance.

## Technologies Used
- PHP 8+
- MySQL
- PDO database access
- HTML5
- CSS3
- JavaScript

## Installation Guide
1. Copy the project folder to your web server directory, for example `htdocs/slebts` for XAMPP.
2. Start Apache and MySQL.
3. Create and import the database using the SQL file in `database/slebs_database.sql`.
4. Update database credentials in `config/database.php` if your MySQL username or password is different.

## Database Setup
Import this file in phpMyAdmin or the MySQL command line:

```sql
database/slebs_database.sql
```

Database name:

```text
slebs_database
```

## How to Run the Project
Open the project in a browser:

```text
http://localhost/slebts
```

Default accounts:

| Role | Email | Password |
| --- | --- | --- |
| Admin | mwajumaismail@gmail.com | admin@123 |
| Technician | zamdahussein@gmail.com| 12345678 |
| Student | mwijux@gmail.com | 12345678 |

## Screenshots Section
Add screenshots here after running the system:

- Login page
- Admin dashboard
- Equipment management
- Booking request page
- Borrowing and return tracking
- Maintenance module

## Future Improvements
- Email or SMS notifications.
- Overdue return reminders.
- Equipment barcode or QR scanning.
- Advanced printable PDF reports.
- Calendar view for laboratory bookings.

## Developer Information
Developed as a complete academic web system project for demonstrating software engineering, database design, role-based access, and laboratory workflow automation.
