# CampusPulse — Campus Event Discovery & Registration

A responsive, database-driven campus event portal built with **HTML, CSS, PHP 8+, and MySQL**. The application helps students discover campus events, reserve a place, and cancel a registration. An admin area provides event CRUD operations and visibility controls.

## 1. Features

### Student experience
- Create an account and sign in securely.
- Explore upcoming published events in a responsive card layout.
- Search by title, description, venue, or organiser and filter by category.
- Open an event detail page with date, venue, organiser, and live seat availability.
- Register for an event, view personal registrations, and cancel a registration.
- Re-register after cancelling, while retaining a single registration row per student/event.

### Admin experience
- Admin dashboard with event, student, and active-registration totals.
- Create, read, update, and delete events.
- Save an event as a draft or publish it to the student calendar.
- Set event capacity and view current sign-ups.

### Quality and security
- PDO prepared statements for database access.
- `password_hash()` / `password_verify()` for password storage and checking.
- Session ID regeneration on sign-in and sign-up.
- CSRF tokens on state-changing forms.
- Role checks for administrative pages.
- Server-side validation and HTML output escaping.
- A database transaction and event-row lock when reserving a seat to protect event capacity during concurrent registrations.
- Foreign keys, unique constraints, and indexes in the MySQL schema.

## 2. Technology stack

| Layer | Technology | Purpose |
|---|---|---|
| Structure | HTML5 + PHP templates | Semantic pages and server-rendered content |
| Styling | CSS3 | Responsive layout, visual system, event artwork, mobile navigation |
| Interaction | Vanilla JavaScript | Small progressive-enhancement behaviours |
| Server | PHP 8.0+ (8.2/8.3/8.4 recommended) | Authentication, validation, routing, CRUD |
| Database | MySQL 8.0+ / MariaDB 10.5+ | Persistent users, events, registrations |
| Connectivity | PDO MySQL | Prepared statements and transactions |

No framework, Composer package, or Node build step is required. Google Fonts are optional; the layout has local system fallbacks.

## 3. Run locally with XAMPP

1. Install and open **XAMPP**. Start **Apache** and **MySQL**.
2. Extract this folder into `C:\xampp\htdocs\campuspulse`.
3. Open `http://localhost/phpmyadmin` in your browser.
4. Select **Import**, choose `database/campuspulse.sql`, and click **Import**. The SQL file creates the `campuspulse` database and its three tables, then inserts synthetic demo records.
5. Check `config/database.php`. XAMPP defaults are already configured (`127.0.0.1`, port `3306`, user `root`, blank password). Change the values if your MySQL setup differs.
6. Visit `http://localhost/campuspulse/`.

### Demo accounts

| Role | Email | Password |
|---|---|---|
| Student | `student@campuspulse.test` | `Student@123` |
| Admin | `admin@campuspulse.test` | `Admin@123` |

The sample accounts and event details are fictional. Change demo passwords and remove sample data before any public deployment. The demo password is only for local classroom demonstration.

## 4. Folder structure

```text
campuspulse/
├── actions/
│   ├── register-event.php
│   └── cancel-registration.php
├── admin/
│   ├── index.php
│   ├── events.php
│   ├── event-form.php
│   ├── save-event.php
│   └── delete-event.php
├── assets/
│   ├── css/style.css
│   └── js/app.js
├── config/database.php
├── database/campuspulse.sql
├── docs/PROJECT-REPORT.docx
├── includes/
│   ├── functions.php
│   ├── header.php
│   └── footer.php
├── event.php
├── index.php
├── login.php
├── logout.php
├── my-events.php
└── signup.php
```

## 5. Database design

The schema has three entities:

- **users**: one row per student or administrator. `email` and `student_id` are unique. `role` distinguishes student and admin access.
- **events**: one row per event, including category, organiser, venue, date/time, capacity, and publication status.
- **registrations**: associative entity joining users and events. `(user_id, event_id)` is unique. `status` is either `active` or `cancelled`, so cancellation is recorded without allowing duplicate rows.

Relationship summary: `users 1 — many registrations`; `events 1 — many registrations`. Deleting a user or event cascades to its registration rows. Indexes support date/status filtering, category filtering, registration counts by event, and a student's registration list.

## 6. CRUD and form mapping

| Requirement | Implementation |
|---|---|
| Create | Student account, event, and event registration |
| Read | Event list, event details, dashboard, and My Events |
| Update | Admin edits events; student reactivates a previously cancelled registration |
| Delete / cancel | Admin deletes event; student changes registration status to `cancelled` |

All write requests use POST. Search and category filtering use GET because they do not change server data.

## 7. Presentation demo flow

1. Open the home page and explain the problem: campus information is scattered.
2. Search for **AI** and choose the **Technology** category.
3. Open **Build the Future: AI & Innovation Summit** and point out venue, schedule, and remaining seats.
4. Sign in with the student demo account, register, and open **My events**.
5. Cancel the registration and show that the event remains in the list with a Cancelled state. Re-register to demonstrate the status transition.
6. Sign out; sign in with the admin account; open **Admin studio**.
7. Create a short sample event, edit its title or capacity, publish it, then delete it if appropriate. Return to the home page to show the published event.

## 8. Troubleshooting

- **Database connection error:** confirm MySQL is running and the host, port, database name, username, and password in `config/database.php` are correct.
- **404 page:** ensure the extracted project folder is exactly `C:\xampp\htdocs\campuspulse` and use `http://localhost/campuspulse/`.
- **Blank page / PHP error:** check the Apache error log in XAMPP. Confirm PHP 8+ is enabled with the `pdo_mysql` extension.
- **No event cards:** import the provided SQL again or use the admin account to publish events. Seed dates are future-dated for the supplied classroom demo dataset.
- **Fonts do not load:** the page uses fallback fonts; Google Fonts requires an internet connection but is not necessary for functionality.

## 9. Important deployment note

This is a classroom prototype, not a production-ready university registration service. A real deployment should use HTTPS, environment-based secrets, verified university email, rate limiting, audit logs, privacy and retention rules approved by the institution, backups, and a reviewed administrator provisioning process. Do not use the demo credentials on a public server.
