# Legitimate Solutions — Company Website & Recruitment Portal

A full-stack company website and job application portal built for **Legitimate Solutions** (Chuka, Kenya). The platform showcases company services and engineering values while providing a complete career application workflow backed by PHP and MySQL.

## Features

- **Responsive Multi-Page Front End:** Clean, mobile-friendly layouts for **Home** (`index.html`), **Services** (`services.html`), and **Join Us** (`join.html`) styled with custom CSS (`design.css`).
- **Job Application Processing (`submit.php`):** Validates candidate details, restricts resume uploads to safe formats (`.pdf`, `.doc`, `.docx` up to 5 MB), renames files securely, and stores records in MySQL using PDO prepared statements.
- **Admin Dashboard (`admin.php`):** Session-authenticated portal allowing administrators to review candidate submissions, check specialization badges, and download uploaded resumes.
- **Privacy & Repository Hygiene:** Configured `.gitignore` prevents applicant resumes in `uploads/` from being exposed in version control.

## Tech Stack

- **Front End:** HTML5, CSS3 (CSS Grid, Flexbox, Custom Properties)
- **Back End:** PHP 8+ (PDO, Sessions, File Upload Handling)
- **Database:** MySQL / MariaDB
- **Local Server:** XAMPP (Apache + MariaDB)

## Project Structure

```text
legitimacy_solutions/
├── images/             # Brand logo and background assets
├── uploads/            # Stored applicant resumes (ignored by Git)
├── .gitignore          # Excludes sensitive uploads and OS files
├── admin.php           # Password-protected applicant dashboard
├── database.sql        # MySQL database and table setup script
├── design.css          # Global stylesheet and responsive rules
├── index.html          # Company overview, mission, and workflow
├── join.html           # Career application form
├── README.md           # Project documentation
└── services.html       # Service catalog and contact details
