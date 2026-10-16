# GSFC University Inhouse Library

A PHP/MySQL web application for GSFC University's internal library system — book browsing, book request submission, login/session management, and admin dashboard.

## Features

- Login with secure password hashing (bcrypt via `password_verify`)
- Session-based auth with session regeneration on login
- Book request form — saves to MySQL with prepared statements (no SQL injection)
- Admin dashboard — view and update all book requests (pending/approved/rejected)
- All HTML internal links fixed to use relative paths (works on any machine)
- Articles: Quantum Computing, Blockchain, Cloud Computing, Medical Science, etc.
- Books by branch: CS, Chemical Engineering, FEHS

## Pages

| File | Description |
|------|-------------|
| `login_page.php` | Login — bcrypt password verify, session start |
| `dashboard.php` | Home after login — stats + recent requests |
| `logout.php` | Destroys session, redirects to login |
| `request-1.php` | Book request form — saves to DB |
| `admin_requests.php` | Admin — view and update all book requests |
| `Inhouse_Library-1.html` | Library home with navigation |
| `nav_bar_books-1.html` | Books page with iframes |
| `config.php` | Central DB config + helper functions |
| `database.sql` | SQL schema — run this in phpMyAdmin |

## Local Setup (XAMPP)

### 1. Install XAMPP
Download from [https://www.apachefriends.org/](https://www.apachefriends.org/)

### 2. Place project in htdocs
```
C:\xampp\htdocs\GSFCU_Inhouse_Library\
```

### 3. Start XAMPP
Open XAMPP Control Panel → Start **Apache** and **MySQL**

### 4. Create the database
1. Open [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
2. Click **New** → name it `inhouse_library` → **Create**
3. Click the database → **SQL tab** → paste contents of `database.sql` → **Go**

### 5. Open the app
[http://localhost/GSFCU_Inhouse_Library/login_page.php](http://localhost/GSFCU_Inhouse_Library/login_page.php)

### Default Login
| Username | Password | Role |
|----------|----------|------|
| `admin` | `Admin@123` | Admin |

**Change the default password after first login.**

## Security Notes

- All DB queries use **prepared statements** — no SQL injection
- Passwords are stored as **bcrypt hashes** — never plain text
- Sessions use `session_regenerate_id(true)` on login to prevent session fixation
- All user output is escaped with `htmlspecialchars()` — no XSS
- The `requireLogin()` function protects all dashboard/admin pages

## File Structure

```
GSFCU_Inhouse_Library/
├── config.php              — DB config + helper functions
├── database.sql            — MySQL schema (run once)
├── login_page.php          — Login page (secure)
├── dashboard.php           — User dashboard after login
├── logout.php              — Session destroy + redirect
├── request-1.php           — Book request form
├── admin_requests.php      — Admin: manage all requests
├── Inhouse_Library-1.html  — Main library home page
├── nav_bar_books-1.html    — Books navigation page
├── nav_bar_articles-1.html — Articles page
├── *.html                  — Article and book content pages
├── in_house_library.ico    — Site favicon
└── GSFC_LOGIN_BACKGROUND.jpeg — Login background image
```
