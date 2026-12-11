<div align="center">

# 📰 Newstech Midsem

### The journal of what comes next

<a href="https://readme-typing-svg.demolab.com"><img src="https://readme-typing-svg.demolab.com?font=Georgia&weight=500&size=22&pause=1200&color=A6382A&center=true&vCenter=true&width=700&lines=Curious+minds.+Clear+reporting.;Technology+news+for+the+midsem.;A+PHP%2C+PDO+and+Bootstrap+news+app." alt="Animated Newstech tagline" /></a>

**Mid-semester News App · Maithrayi M S · 24UG00360**

![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![PDO](https://img.shields.io/badge/Database-PDO%20%2B%20MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/UI-Bootstrap%205-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)

</div>

---

## Project brief

Newstech Midsem is a technology and science news application for the mid-semester practical. It uses PHP with PDO prepared statements, MySQL/MariaDB, semantic HTML, and Bootstrap 5. The public edition reads published stories from the database. A sign-in protected editor desk supports article CRUD, form validation, publication status, and image uploads.

**Download the complete source:** [newstech-midsem-source.zip](newstech-midsem-source.zip)

| Student | Registration number | Assessment |
|---|---|---|
| Maithrayi M S | `24UG00360` | Mid-semester News App |

## Screens included

- Front page
- Category / section listing
- Article details
- Search results
- Editor login
- Admin article list
- Add and edit article form

The app screens are built with HTML and Bootstrap components and responsive grid classes. **This repository does not include paper or Moqups wireframes**; those are kept separate from the coded app as requested.

## Assessment mapping

### Part A — HTML and Bootstrap

The seven requested screen types are rendered as semantic HTML in `app/views/` and styled with Bootstrap 5 and `assets/css/newstech.css`. The navigation links connect the public screens, and the editor links lead to the protected sign-in and article forms. There are no paper scans or Moqups files in this repository.

### Part B — First News App

- **Public pages (6 marks):** front page, section page, story page, and search results read published content from MySQL.
- **Admin CRUD (8 marks):** create, read, update, and delete stories; validate required fields; choose draft or published state; validate and store JPG, PNG, or WebP image uploads up to 5 MB.
- **PDO prepared statements and login (3 marks):** database operations use PDO, exceptions, native prepared statements, password hashing, and a session based editor login.
- **Code walkthrough (3 marks):** see the file map and walkthrough notes below.

## Run locally with XAMPP

### Requirements

- XAMPP with Apache, MySQL/MariaDB, and PHP 8.2 or later
- PHP extensions `pdo_mysql`, `fileinfo`, and `mbstring`
- A modern web browser with internet access for the Bootstrap CDN

### Install

1. Download [newstech-midsem-source.zip](newstech-midsem-source.zip), then extract the archive to `C:\xampp\htdocs\Newstech-midsem`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Copy `.env.example` to `.env`. The sample settings match the standard XAMPP root account with no MySQL password.
4. Open phpMyAdmin at [http://localhost/phpmyadmin](http://localhost/phpmyadmin) and import `database/schema.sql`. It creates the `newstech_midsem` database, six sections, and starter stories.
5. From PowerShell, create the local editor account:

   ```powershell
   cd C:\xampp\htdocs\Newstech-midsem
   C:\xampp\php\php.exe scripts\create_admin.php
   ```

6. Open [http://localhost/Newstech-midsem/](http://localhost/Newstech-midsem/). If Apache does not serve the folder URL, use [http://localhost/Newstech-midsem/index.php](http://localhost/Newstech-midsem/index.php).

If your MySQL root user has a password, update `DB_PASSWORD` in `.env`. For another folder location, update `APP_URL` too.

### Local editor demo

Run the setup script once after importing the database. It creates the first account only when no editor exists:

- **Email:** `admin@newstech.local`
- **Password:** `Midsem@123`

This is a classroom-only local demo account. Change its password before deploying to any public server.

## Code walkthrough

| File | Responsibility |
|---|---|
| `index.php` | Routes public and admin requests; validates forms and calls parameterized SQL |
| `app/bootstrap.php` | PDO connection, escaping, CSRF, session, image upload, and rendering helpers |
| `app/config.php` | Reads local database and app settings from `.env` |
| `app/views/` | Shared layout plus home, category, story, search, login, admin list, and editor form screens |
| `assets/css/newstech.css` | Responsive newspaper theme and small project-specific styles |
| `database/schema.sql` | Database tables, categories, and starter articles |
| `scripts/create_admin.php` | Creates a password-hashed local editor account |
| `uploads/.htaccess` | Prevents uploaded script files from executing |

Database queries that use form values pass them as parameters, such as `WHERE email=?`. Passwords are verified with `password_verify()`, never compared as plain text. User supplied output is HTML escaped. Uploads are checked with PHP Fileinfo for allowed MIME types, limited to 5 MB, assigned random file names, and stored in a folder that denies PHP execution.

## Main routes

The app uses query routes so it works in XAMPP without URL rewrite configuration:

- `index.php` — front page
- `index.php?page=category&slug=technology` — section stories
- `index.php?page=article&id=1` — story details
- `index.php?page=search&q=AI` — search results
- `index.php?page=login` — editor login
- `index.php?page=admin` — editor article list
- `index.php?page=form` — create story
- `index.php?page=form&id=1` — edit story

## Database and images

Starter images for all six sections are in `uploads/`. Images uploaded through the editor use random filenames and are not committed by Git. The `.env` file is also ignored so local database credentials stay on the local machine.

## Scope note

This is a mid-semester classroom project. It is designed for local XAMPP use and demonstration. Configure a unique editor password and review the deployment settings before using it on a public server.
