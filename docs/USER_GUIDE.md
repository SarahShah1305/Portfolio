# User Guide

## Start locally

1. Confirm XAMPP is installed at `/Applications/XAMPP`.
2. From this folder, run `./start-local.sh`.
3. Open `http://127.0.0.1:8000/`.
4. Admin: `http://127.0.0.1:8000/admin/login.php`.

The launcher uses XAMPP PHP and MariaDB. This Mac’s port 3306 is occupied by another MySQL service, so the local portfolio database uses 3307. The launcher creates/imports the portfolio database if it is missing. To stop the PHP server, press Ctrl+C in its terminal. Stop the local MariaDB service with `mariadb-admin -h127.0.0.1 -P3307 -uroot shutdown` if needed.

For XAMPP Apache, copy the `portfolio` folder into `htdocs`, start Apache and MariaDB, import `database/portfolio.sql` with phpMyAdmin, and set the matching `PORTFOLIO_DB_PORT` in `includes/config.php` or the environment. phpMyAdmin is available at `http://localhost/phpmyadmin/` when its service is running.

## Admin access

The public repository does not include an admin account or password. After importing the database, generate a password hash locally with `/Applications/XAMPP/bin/php -r 'echo password_hash(readline("New admin password: "), PASSWORD_DEFAULT), PHP_EOL;'`, then insert it with `INSERT INTO admin_users (username, password_hash) VALUES ('admin', 'PASTE_GENERATED_HASH');`. Sign in at `/admin/login.php`. Use the dashboard to add, edit or delete projects, skills, education, experience and doors, or review and delete contact messages. Project images accept JPG, PNG, WebP or GIF up to 5 MB.

## Contact messages

Visitors submit name, email, subject and message. Browser and server validation both run. Successful submissions are stored in the Messages table and appear under Admin → Messages. A honeypot and per-IP cooldown provide basic spam protection.

## Troubleshooting

- **Port 3307 in use:** change `PORTFOLIO_DB_PORT` and `PORT` in `start-local.sh` to a free port.
- **Port 8000 in use:** change the PHP server address at the bottom of `start-local.sh`.
- **Database server won’t start:** review `/private/tmp/net-aegis-mariadb/server.log`.
- **Database access fails:** check the configured host, port, database, user and password.
- **External fonts/Bootstrap are missing:** CDN access is needed; core content still works without it.
