# Test Cases and Results

Local verification used the XAMPP PHP 8.5.13 runtime and XAMPP MariaDB 10.11 on port 3307. Seed database: 10 projects, 19 skills. Temporary records were deleted after tests.

| Case | Action | Expected result | Result |
|---|---|---|---|
| Navigation | Open Home, My story, Projects, Contact and a door room | Correct page loads and nav remains consistent | Pass |
| Responsive | Capture desktop 1280×900, tablet 768×1024, phone 390×844 | Nav collapses; content fits narrow screens | Pass; see screenshots |
| Search | Search “NASA” | OlympusTrail remains; other cards hide | Pass |
| Category filter | Select App | PocketShield appears | Pass |
| Admin login | Sign in with private seed credentials | Dashboard opens | Pass |
| Unauthorized access | Log out; request `/admin/dashboard.php` | Redirect to login | Pass |
| Project CRUD | Create, edit, then delete temporary project | DB and list update | Pass |
| Contact invalid input | Enter malformed email | Client validation blocks submission | Pass |
| Contact valid input | Submit local test message | Success shown, DB row appears in inbox | Pass; row removed after |
| Injection/XSS | Use SQL metacharacters and script markup as a test project | Input is treated as text; no script execution | Pass; test row removed after |
| PHP parse | Run `php -l` on all PHP files | No syntax errors | Pass |
| JavaScript parse | Run `node --check` on app script | No syntax errors | Pass |
| CSRF rejection | POST with missing/invalid CSRF token | Request rejected | Implemented; manual test pending |
| Cooldown | Submit twice within 30 seconds | Second request is limited | Implemented; timing test pending |
| Upload boundary | Try invalid and oversized image | Rejected by MIME/size validation | Implemented; upload test pending |

Screenshots: `home-desktop.png`, `home-tablet.png`, `home-mobile.png`, `web-room-desktop.png`, `app-room-desktop.png`, `contact-desktop.png`, and `admin-login.png`.
