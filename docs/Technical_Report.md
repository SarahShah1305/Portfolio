# Syeda Sara Shah Portfolio
## Technical Report

**Project type:** Individual, database-driven PHP portfolio  
**Stack:** PHP 8.5, PDO, MariaDB/MySQL, Bootstrap 5, JavaScript and CSS  
**Local demo:** `http://127.0.0.1:8000/` using `./start-local.sh`

## Abstract

This project presents Syeda Sara Shah’s education, experience, skills and projects in a four-page portfolio backed by a relational database. PHP renders database records, prepared statements protect database operations, and an authenticated admin area manages content. The contact form validates and stores messages. The interface follows the supplied visual references: a warm paper palette, large type, a spiral notepad, grayscale portrait, brass-accented doors and dark project rooms. Responsive screenshots and test results are included below and in `test-screenshots/`.

## Requirements analysis and scope

The course objectives require four connected pages, responsive Bootstrap/CSS styling, database-driven content, project CRUD, a validated contact form, meaningful JavaScript, secure PHP/database integration, testing evidence and local deployment. The implementation covers each objective. Resume data is the source for biography and work history. Where the resume gives only a year, seeded dates use an approximate month and are marked as assumptions in the README.

## System architecture

The browser requests a PHP page. Shared includes start the session, provide PDO access and helpers, and render common navigation/footer. Page controllers query MySQL/MariaDB and escape visible data. Admin forms use the same PDO layer and write changes back to the database. Browser JavaScript handles interactions and client-side validation.

```mermaid
flowchart LR
  Visitor[Visitor browser] --> Pages[PHP public pages]
  Admin[Admin browser] --> Gate[Session authentication and CSRF]
  Gate --> AdminPages[PHP admin pages]
  Pages --> Shared[Shared includes and helpers]
  AdminPages --> Shared
  Shared --> PDO[PDO prepared statements]
  PDO --> DB[(MariaDB / MySQL)]
  Pages --> JS[JavaScript interactions]
```

## Database design

All tables use InnoDB and utf8mb4. Indexes support unique admin names and category slugs, project ordering, category lookups, message chronology and project tags. Foreign keys link projects to doors/categories and tags to projects. Deleting a project cascades its project tags; deleting a category detaches projects safely.

```mermaid
erDiagram
  ADMIN_USERS { int id PK; string username; string password_hash }
  CATEGORIES { int id PK; string slug; string title; string color; text bullets }
  PROJECTS { int id PK; int category_id FK; string title; text description; string tech_tags }
  PROJECT_TAGS { int id PK; int project_id FK; string tag }
  SKILLS { int id PK; string name; string category; int proficiency }
  EDUCATION { int id PK; string institution; string qualification; date start_date }
  EXPERIENCE { int id PK; string role; string organization; date start_date }
  MESSAGES { int id PK; string name; string email; string subject; text message }
  PAINTINGS { int id PK; string title; string image_path }
  CATEGORIES ||--o{ PROJECTS : contains
  PROJECTS ||--o{ PROJECT_TAGS : tagged
```

The schema and seeded portfolio content are in `database/portfolio.sql`. Seed data includes ten portfolio projects, four doors, 22 skills, education, experience and the initial admin account.

## User interface and interaction design

The design recreates the reference’s composition and visual details while using Sara’s information and supplied portrait. The home page has a name-led headline, a six-role spiral notepad with one-sheet 3D flips and an idle advance about every 2.2 seconds, an enlarged, sharpened colour portrait with a grayscale brush trail, pill actions, an elastic pull-string and four arched doors with brass plates and hover checklists. Opening a door reveals the destination room itself behind the swinging door, then completes navigation to that same room. Door pages use a dark background, oversized heading, project description, tag chips and a monitor mockup. The My Story and skills sections also appear lower on the home page; the dedicated page presents the timeline and proficiency cards. Contact uses pill-shaped fields and clear validation feedback.

The dark theme follows the OS preference on first visit and persists the user’s choice. The role pad supports one flip per click, cursor gesture, swipe, wheel gesture or arrow key and auto-advances about every 2.2 seconds while idle. The notepad has no sound effect. The project list supports search and door filtering. Local time updates in the navigation. Reduced-motion preferences are respected for animations.

### Visual evidence

Home at desktop width:

![Home page at 1280 pixels](/Users/ashfaque/Documents/ChatGPT/NetAegis%20Security/portfolio/docs/test-screenshots/home-desktop.png)

App Development room:

![App project room at 1280 pixels](/Users/ashfaque/Documents/ChatGPT/NetAegis%20Security/portfolio/docs/test-screenshots/app-room-desktop.png)

Home at mobile width:

![Home page at 390 pixels](/Users/ashfaque/Documents/ChatGPT/NetAegis%20Security/portfolio/docs/test-screenshots/home-mobile.png)

Contact page and admin login screenshots are also in `test-screenshots/`.

## Implementation and security

The four public pages are `index.php`, `skills.php`, `projects.php` and `contact.php`. Shared modules under `includes/` provide database configuration, PDO, escaping, session setup, CSRF and upload validation. Admin modules provide login, logout, dashboard, and CRUD for projects, skills, education, experience and door categories, plus message review/deletion.

PDO prepared statements are used for data operations. Visible values pass through `htmlspecialchars`. Passwords are verified with `password_verify`; sessions regenerate on login and use HttpOnly/SameSite=Lax cookies. Every admin POST includes a CSRF token. Image uploads accept only validated image MIME types, use randomized names and a 5 MB limit, and uploads are configured not to execute PHP. The contact form checks fields in JavaScript and PHP, saves valid records, includes a honeypot, and enforces a cooldown.

## Test plan and results

Tests were run locally against the seeded MariaDB database and the XAMPP PHP runtime. Temporary test records were removed after each run. The seed database includes ten projects and 22 skills.

| Test | Result | Evidence |
|---|---|---|
| PHP syntax across all PHP files | Pass | `php -l` reported no syntax errors |
| JavaScript syntax | Pass | `node --check assets/js/app.js` |
| Database connection and seed read | Pass | PDO returned 10 projects and 22 skills |
| Public navigation and room page | Pass | Home and `projects.php?door=web` loaded |
| Project search/filter | Pass | “NASA” returned OlympusTrail; App filter returned PocketShield |
| Admin login and unauthorized redirect | Pass | Valid login opened dashboard; logged-out dashboard redirected to login |
| Project create, edit and delete | Pass | Temporary project created, updated, then deleted |
| Contact validation and persistence | Pass | Invalid email rejected client-side; valid test saved and appeared in admin inbox, then deleted |
| SQL injection/XSS display check | Pass | SQL metacharacters remained ordinary input; script markup rendered as escaped text and did not execute |
| Desktop, tablet and phone layouts | Pass with visual review | 1280×900, 768×1024 and 390×844 screenshots in `test-screenshots/` |
| CSRF rejection, cooldown timing, invalid image upload | Not fully exercised | Controls are implemented; repeat with a dedicated manual security session before public deployment |

## Deployment and configuration

Run `./start-local.sh` from this folder. The launcher uses `/Applications/XAMPP/bin/php` and XAMPP’s MariaDB tools, prepares/imports the database, and serves the site at `http://127.0.0.1:8000/`. MariaDB uses port 3307 because another MySQL service on this Mac occupies port 3306. Override `PORTFOLIO_DB_PORT` if the local database port changes. The project also works under XAMPP Apache after copying it into `htdocs`, importing the SQL file and configuring the matching database port. Setup details are in `README.md` and `USER_GUIDE.md`.

## Templates, libraries and assets

- Bootstrap 5.3.3 CSS from jsDelivr — MIT License.
- Manrope and DM Mono via Google Fonts — SIL Open Font License.
- Custom PHP, JavaScript and CSS; no third-party portfolio theme.
- Portrait image provided by the user.
- Door visuals, notepad, monitor and interface styling created for this project.

## Limitations and future work

Project demo links are included for OlympusTrail, HeatGuard, PocketShield and Sahara. No project screenshot files, painting photos or event photography were supplied, so the site uses a designed monitor fallback where screenshots are unavailable and leaves absent links out. Exact experience start dates are not available for several resume entries and seeded month/day values are approximate. CSRF, upload-boundary and cooldown tests should be repeated manually before any public deployment. Production deployment should use HTTPS, rotate the initial admin password, and set a dedicated database account rather than root.

## Conclusion

The portfolio meets the course’s core implementation objectives: four responsive PHP pages, MySQL-compatible dynamic content, secure project management, a working contact workflow, meaningful JavaScript interactions, setup documentation, a test plan and browser evidence. The reference design is adapted to the student’s own resume content and supplied portrait.

## References

- Apache Friends, XAMPP downloads and platform documentation: https://www.apachefriends.org/
- Bootstrap documentation and license: https://getbootstrap.com/
- PHP documentation: https://www.php.net/docs.php
- MariaDB documentation: https://mariadb.com/kb/en/documentation/

## Objective traceability

| Objective | Implementation | Evidence/status |
|---|---|---|
| 1. Four pages, semantic structure and consistent navigation | `index.php`, `skills.php`, `projects.php`, `contact.php`, shared `includes/header.php` and `includes/footer.php` | Implemented; navigation checked |
| 2. Responsive Bootstrap/CSS interface and accessible forms | Bootstrap 5.3.3, `assets/css/style.css`, `contact.php` | Implemented; desktop/tablet/mobile screenshots reviewed |
| 3. Dynamic relational data | `database/portfolio.sql`, `includes/db.php`, public PHP pages | Implemented; project and skills data verified from database |
| 4. Protected project CRUD | `admin/login.php`, `admin/projects.php`, `includes/auth.php`, `includes/csrf.php` | Implemented; add/edit/delete manually verified |
| 5. Contact validation and database persistence | `contact.php`, `admin/messages.php` | Implemented; invalid and valid submission checked |
| 6. Two or more meaningful JavaScript features | `assets/js/app.js` | Implemented: theme, notepad, portrait, filtering/search, validation, local time, and duration display |
| 7. PHP/database integration, prepared statements and escaping | `includes/db.php`, `includes/helpers.php`, page and admin handlers | Implemented; PHP lint and injection/XSS display checks passed |
| 8. Usability and testing evidence | `docs/TEST_PLAN.md`, `docs/test-screenshots/` | Main cases passed; CSRF rejection, cooldown timing and upload boundary tests remain pending |
| 9. Local deployment and setup documentation | `start-local.sh`, `README.md`, `docs/USER_GUIDE.md` | Implemented and launched with XAMPP PHP/MariaDB |
| 10. Personal information and design | Resume-derived entries, supplied portrait, custom implementation | Implemented with documented date and asset limitations |
| Source code deliverable | `portfolio/` | Complete project tree |
| Database deliverable | `database/portfolio.sql` | Schema and seed records imported and checked |
| User documentation | `README.md`, `docs/USER_GUIDE.md` | Complete setup and admin instructions |
| Demonstration | `docs/DEMO_SCRIPT.md` | 5–7 minute flow provided |
| Technical report | This report, DOCX and PDF copies | Includes diagrams, requirements map, screenshots, implementation and test results |

## Test screenshot appendix

The following browser captures document the rendered pages. Desktop captures show the updated six-role notepad, portrait and project-room links; responsive captures show tablet and mobile layouts. They are also included in the DOCX and PDF report.

![Desktop home](/Users/ashfaque/Documents/ChatGPT/NetAegis%20Security/portfolio/docs/test-screenshots/home-desktop.png)

![Responsive tablet home](/Users/ashfaque/Documents/ChatGPT/NetAegis%20Security/portfolio/docs/test-screenshots/home-tablet.png)

![Mobile home](/Users/ashfaque/Documents/ChatGPT/NetAegis%20Security/portfolio/docs/test-screenshots/home-mobile.png)

![Project room](/Users/ashfaque/Documents/ChatGPT/NetAegis%20Security/portfolio/docs/test-screenshots/web-room-desktop.png)

![Contact page](/Users/ashfaque/Documents/ChatGPT/NetAegis%20Security/portfolio/docs/test-screenshots/contact-desktop.png)


## Portfolio and source code evidence

The figures are labeled by page or implementation area. Browser captures document desktop, tablet, mobile, room, contact and admin views. The source-code images are readable excerpts for the corresponding submitted files; the complete editable files remain in the project folder.

### Portfolio page screenshots

Home page — desktop:

![Home page — desktop](/Users/ashfaque/Documents/ChatGPT/NetAegis%20Security/portfolio/docs/test-screenshots/home-desktop.png)

Home page — doors section:

![Home page — doors section](/Users/ashfaque/Documents/ChatGPT/NetAegis%20Security/portfolio/docs/test-screenshots/doors-desktop.png)

Home page — tablet:

![Home page — tablet](/Users/ashfaque/Documents/ChatGPT/NetAegis%20Security/portfolio/docs/test-screenshots/home-tablet.png)

Home page — mobile:

![Home page — mobile](/Users/ashfaque/Documents/ChatGPT/NetAegis%20Security/portfolio/docs/test-screenshots/home-mobile.png)

Projects page — Web Development room:

![Web Development room](/Users/ashfaque/Documents/ChatGPT/NetAegis%20Security/portfolio/docs/test-screenshots/web-room-desktop.png)

Projects page — App Development room:

![App Development room](/Users/ashfaque/Documents/ChatGPT/NetAegis%20Security/portfolio/docs/test-screenshots/app-room-desktop.png)

Contact page:

![Contact page](/Users/ashfaque/Documents/ChatGPT/NetAegis%20Security/portfolio/docs/test-screenshots/contact-desktop.png)

Admin page — password-protected sign-in:

![Admin sign-in](/Users/ashfaque/Documents/ChatGPT/NetAegis%20Security/portfolio/docs/test-screenshots/admin-login.png)

### Source code screenshots

PHP database connection and prepared statements:

![PHP database access source](/Users/ashfaque/Documents/ChatGPT/NetAegis%20Security/portfolio/docs/test-screenshots/source-database-php.png)

Dynamic database-backed project rendering:

![Dynamic project rendering source](/Users/ashfaque/Documents/ChatGPT/NetAegis%20Security/portfolio/docs/test-screenshots/source-dynamic-content.png)

Password-protected project CRUD:

![Admin CRUD source](/Users/ashfaque/Documents/ChatGPT/NetAegis%20Security/portfolio/docs/test-screenshots/source-admin-crud.png)

Contact form validation and message storage:

![Contact validation source](/Users/ashfaque/Documents/ChatGPT/NetAegis%20Security/portfolio/docs/test-screenshots/source-contact-validation.png)

JavaScript interactions:

![JavaScript interactions source](/Users/ashfaque/Documents/ChatGPT/NetAegis%20Security/portfolio/docs/test-screenshots/source-javascript-interactions.png)

Responsive styling:

![Responsive CSS source](/Users/ashfaque/Documents/ChatGPT/NetAegis%20Security/portfolio/docs/test-screenshots/source-responsive-css.png)

Relational database schema:

![Database schema source](/Users/ashfaque/Documents/ChatGPT/NetAegis%20Security/portfolio/docs/test-screenshots/source-database-schema.png)
