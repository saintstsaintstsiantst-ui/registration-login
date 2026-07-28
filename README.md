# Registration / Login Demo (PHP + MySQL + HTML)

A minimal, security-conscious registration and login system:

- **Frontend:** static HTML pages (`register.html`, `login.html`) that submit
  via `fetch()` and show the result without a full page reload.
- **Backend:** PHP endpoints (`register.php`, `login.php`, `logout.php`) using
  PDO prepared statements and PHP's built-in password hashing.
- **Database:** a single MySQL table (`database.sql`).

## File structure

```
auth-system/
├── README.md
├── database.sql        # run this once to create the DB + table
├── config.php           # DB credentials + session helper
├── register.php         # backend: creates a user
├── login.php             # backend: verifies credentials, starts session
├── logout.php            # backend: destroys session
├── dashboard.php         # protected page, only reachable when logged in
├── register.html         # frontend: registration form
├── login.html             # frontend: login form
└── assets/
    ├── style.css
    └── app.js
```

## Requirements

You need PHP, MySQL (or MariaDB), and the PHP MySQL extension (`pdo_mysql`).
The easiest path on any OS is an all-in-one stack like **XAMPP** or **MAMP**,
but manual installs work just as well.

### Windows

1. Install [XAMPP](https://www.apachefriends.org/) — includes PHP, MySQL, and Apache.
2. Or install PHP manually: download from [windows.php.net](https://windows.php.net/download/), add it to your `PATH`, then install MySQL separately from [dev.mysql.com](https://dev.mysql.com/downloads/installer/).

### macOS

```bash
brew install php mysql
brew services start mysql
```

### Linux (Debian/Ubuntu)

```bash
sudo apt update
sudo apt install php php-mysql mysql-server
sudo systemctl start mysql
```

Confirm PHP is installed:

```bash
php -v
```

You need PHP **8.0 or later** (uses typed properties / `declare(strict_types=1)`, which work from PHP 7.0+, but 8.x is recommended).

## Setup

**1. Create the database and table.**

```bash
mysql -u root -p < database.sql
```

Or copy/paste this directly into a MySQL client — this is the query the project needs:

```sql
CREATE DATABASE IF NOT EXISTS auth_demo
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE auth_demo;

CREATE TABLE IF NOT EXISTS users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(50)  NOT NULL,
  email         VARCHAR(150) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_username (username),
  UNIQUE KEY uniq_email (email)
) ENGINE=InnoDB;
```

**2. Set your database credentials.**

Open `config.php` and update these to match your MySQL setup:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'auth_demo');
define('DB_USER', 'root');
define('DB_PASS', '');
```

**3. Run it.**

From inside the `auth-system` folder, start PHP's built-in server:

```bash
php -S localhost:8000
```

Then open:

- `http://localhost:8000/register.html` to create an account
- `http://localhost:8000/login.html` to log in
- After login you're redirected to `dashboard.php`, which requires a valid session

(If you're using XAMPP/MAMP instead, copy the `auth-system` folder into `htdocs`
and visit `http://localhost/auth-system/register.html` instead.)

## How the pieces fit together

1. `register.html` posts form data to `register.php`.
2. `register.php` validates the input, checks the username/email aren't taken, hashes the password with `password_hash()`, and inserts the row.
3. `login.html` posts to `login.php`, which looks the user up and checks the password with `password_verify()`.
4. On success, `login.php` starts a PHP session and stores the user's ID in it.
5. `dashboard.php` checks `$_SESSION['user_id']` on every load — no valid session means an immediate redirect back to `login.html`.
6. `logout.php` clears the session and its cookie.

## Security notes

Included:
- **Prepared statements** everywhere a value comes from the user (prevents SQL injection).
- **`password_hash()` / `password_verify()`** for storage/checking (salted bcrypt by default — never plain text, never a plain hash).
- **Same error message** for "no such user" and "wrong password" (prevents account enumeration).
- **`session_regenerate_id()`** on login (prevents session fixation).
- **`HttpOnly` + `SameSite=Lax`** session cookies.
- **`htmlspecialchars()`** when echoing the username back on the dashboard (prevents XSS).

Not included, worth adding before any real deployment:
- **HTTPS** — uncomment the `'secure' => true` cookie option in `config.php` once you're serving over HTTPS, and only deploy over HTTPS.
- **CSRF tokens** on the forms.
- **Rate limiting / account lockout** on login attempts.
- **Email verification** before an account is usable.
- A real password-strength policy beyond the 8-character minimum.
