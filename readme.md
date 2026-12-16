# T-Level OSP Solutions

This repository contains solutions to former T-Level Occupational Specialism Project (OSP) exams. It is intended as a reference for revision and mock exam practice.

The current exam and the most recent exam year are intentionally not included, so those papers remain usable as mocks.

## Structure

Each exam solution is split into two folders:

- `Task 1` — solution and supporting documents for Task 1
- `Task 2` — solution and supporting documents for Task 2

Supporting documents inside each folder are written as Markdown (`.md`) files for reference.

## Included solutions

### `2026-SAM` — ToKa Fitness

A fitness club and personal training booking system.

- Member registration, sign in/out and account settings
- Role-based access for members, trainers and administrators
- Personal training availability management for trainers
- Slot booking and cancellation for members
- Overlap validation, database transactions and CSRF protection
- Admin dashboard with user management and analytics
- MySQL/MariaDB database schema and test data in `toka.sql`

To run it, serve the folder from a PHP web server, import `toka.sql` into a database called `toka`, update the database credentials in `config.php` if needed, and open `index.php`.

### `2024/Solution` — Riget Zoo Adventures

A zoo visitor website and booking system.

- Public pages for animals, education, contact and bookings
- Ticket and hotel booking flows
- User accounts and "My Bookings"
- Admin tools for bookings, contacts, education requests, users and revenue
- SQLite database, initialised automatically by `db/Database.php`

The `init.php` file makes the site work from a subdirectory, such as `2024/Solution`.

## Technologies

- PHP 8 with PDO
- MySQL/MariaDB (`2026-SAM`) and SQLite (`2024/Solution`)
- HTML, CSS and JavaScript
- Chart.js for the admin dashboard chart
