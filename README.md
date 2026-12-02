# Syeda Sara Shah — Personal Portfolio

A responsive PHP and MySQL portfolio with four public pages, editable portfolio data, project filtering, a contact inbox and an admin area. The visual direction uses a warm paper palette, sculpted door panels, a six-role flip pad that advances about every three seconds while idle, and a larger grayscale portrait that colourises on interaction.

## Requirements

- PHP 8.1+ with PDO MySQL (installed XAMPP provides PHP 8.5.13)
- MySQL 8.0+ or MariaDB 10.5+
- Apache (XAMPP/MAMP) or PHP's built-in development server
- Internet access for the Bootstrap 5.3.3 stylesheet and Manrope/DM Mono fonts; the app remains usable without them

## Quick start (XAMPP runtime)

The included launcher uses XAMPP PHP and MariaDB, initializes the local database once, imports the seed records, and starts PHP's development server. From this folder, run `./start-local.sh`, then visit `http://127.0.0.1:8000`. The local MariaDB test service uses port 3307 because another MySQL service already occupies port 3306 on this Mac.

To use XAMPP Apache/phpMyAdmin instead, copy the folder into XAMPP `htdocs`, start Apache and MariaDB from the XAMPP manager, import `database/portfolio.sql`, and set `DB_PORT` in `includes/config.php` or `PORTFOLIO_DB_PORT` to the MariaDB port. Set the other database values in that file or with `PORTFOLIO_DB_HOST`, `PORTFOLIO_DB_NAME`, `PORTFOLIO_DB_USER`, `PORTFOLIO_DB_PASS`. Then open `http://localhost/portfolio/`.

Admin login: `/admin/login.php`. For a fresh database import, create your own admin login after import; no password or preconfigured admin account is published in this repository. Generate a hash locally with `/Applications/XAMPP/bin/php -r 'echo password_hash(readline("New admin password: "), PASSWORD_DEFAULT), PHP_EOL;'`, then insert it with `INSERT INTO admin_users (username, password_hash) VALUES ('admin', 'PASTE_GENERATED_HASH');`.

## Admin and content

Sign in at `/admin/login.php`. The dashboard links to projects, skills, education, experience, doors and messages. The admin can add, edit and delete projects, skills, education, experience and door categories, and review or delete contact messages. Project image uploads are validated and stored under randomized filenames. Changes are read from the database by the public pages.

## Security and configuration

PDO prepared statements are used for dynamic database operations; output is escaped with `htmlspecialchars`. Admin POST actions use session CSRF tokens; passwords use `password_hash` and `password_verify`. The contact form includes server/client validation, a hidden honeypot and a 30-second per-IP cooldown. Sessions use HttpOnly and SameSite=Lax cookies. Use HTTPS in production and set the cookie secure flag via the server environment before deployment. The local private admin-credentials file is excluded from this public repository. Configure production database credentials through environment variables, not committed source.

## Libraries and assets

- Bootstrap 5.3.3 CSS from jsDelivr (MIT)
- Manrope and DM Mono from Google Fonts (OFL)
- Custom PHP, JavaScript and CSS; no third-party theme template
- Supplied transparent portrait copied to `assets/img/sara-shah.png`

## Content notes and placeholders

Resume facts were used as supplied. The resume lists PocketShield as React Native/Expo/TypeScript, while the course prompt mentions Flutter work at NetAegis. NetAegis is represented as an experience entry; no specific shipped feature or impact was stated, so none is invented. Project links are included where you provided them for OlympusTrail, HeatGuard, PocketShield and Sahara. Project screenshots, paintings/gallery pieces, AWS event photos, and exact start dates not specified in the resume are omitted or represented without invented values. Date month/day defaults in seeded rows are approximate where the resume only specifies a year; replace these with exact dates where available. UI/UX descriptions for PocketShield and PharmaLens follow the user's prompt. Experience duration is calculated from seeded start dates, so replace approximate dates to make it exact.

## Project structure

- `index.php`, `skills.php`, `projects.php`, `contact.php`, `404.php` — the four public pages and not-found page
- `admin/` — sign-in, dashboard, and content/message management pages
- `includes/` — shared database connection, configuration, security helpers, uploads, and page header/footer
- `assets/css/` and `assets/js/` — site styles and browser interactions
- `assets/img/` — portrait and favicon
- `database/portfolio.sql` — relational schema and sample content
- `docs/` — setup/user guide, demo flow, testing notes, screenshots, and technical report

### Code organization and style

The public pages load shared services from `includes/bootstrap.php`, handle page-specific data, then render their page content between the shared header and footer. Admin pages use the shared authentication helpers and keep each content area in its own file. CSS and JavaScript are kept separate from PHP templates under `assets/`. PHP, HTML templates, CSS, and JavaScript use readable line breaks and consistent indentation; repeated database and security helpers live in `includes/` rather than being copied between pages.

## Requirements traceability

- [x] Semantic HTML, shared nav and active styling — `includes/header.php`, `includes/footer.php`
- [x] Responsive layout and mobile nav — `assets/css/style.css`, `assets/js/app.js`
- [x] DB-backed projects, skills, education, experience, doors — `database/portfolio.sql`, public PHP pages
- [x] Admin login, sessions, CSRF and password verification — `admin/`, `includes/`
- [x] Contact validation, persistence, honeypot and cooldown — `contact.php`
- [x] Theme, notepad, photo interaction, filtering, local time, experience calculation — `assets/js/app.js`
- [x] Prepared statements and HTML escaping — `includes/db.php`, `includes/helpers.php`
- [x] Setup and user documentation — this file and `docs/USER_GUIDE.md`
- [x] Admin CRUD for projects, skills, education, experience, and doors, with image upload validation — `admin/`, `includes/uploads.php`
- [x] Manual browser checks and desktop/mobile screenshots — `docs/TEST_PLAN.md`, `docs/test-screenshots/`
- [x] Technical report DOCX/PDF with architecture and ER diagrams, requirements mapping, implementation, test results and embedded screenshots — `docs/Technical_Report.docx`, `docs/Technical_Report.pdf`, `docs/Technical_Report.md`
- [x] Custom favicon and 404 page — `assets/img/favicon.svg`, `404.php`
