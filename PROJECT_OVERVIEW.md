# Project Overview

## User Authentication and Profile Management System

This project is a full-stack authentication system that supports:
- User registration
- User login with token-based session
- Profile fetch and profile update

## Tech Stack

- **Frontend:** HTML, CSS, Bootstrap, JavaScript (jQuery)
- **Backend:** PHP (API endpoints)
- **MySQL:** Authentication data (users table)
- **MongoDB:** Profile data (profiles collection)
- **Redis:** Session token storage
- **LocalStorage:** Client-side session persistence

## Architecture

Browser (AJAX via jQuery) -> PHP APIs -> MySQL / MongoDB / Redis

## Main Flow

1. User registers (`register.html` -> `php/register.php`) and data is saved to MySQL.
2. User logs in (`login.html` -> `php/login.php`).
3. On success, backend creates secure token and stores it in Redis (`session_email -> token`).
4. Frontend stores `token` and `email` in LocalStorage.
5. User is redirected to profile page (`profile.html`).
6. Profile fetch/update uses token verification against Redis.
7. Profile details are stored in MongoDB.

## Folder Highlights

- `index.html` - entry page
- `register.html`, `login.html`, `profile.html` - frontend pages
- `assets/js/register.js`, `assets/js/login.js`, `assets/js/profile.js` - frontend logic
- `assets/css/style.css` - styles
- `php/db_mysql.php` - MySQL connection and auth methods
- `php/db_mongo.php` - MongoDB profile operations
- `php/redis.php` - Redis session helpers
- `php/register.php` - register API
- `php/login.php` - login API
- `php/profile.php` - get profile API
- `php/update_profile.php` - update profile API
- `php/logout.php` - logout API

## Security Notes

- Passwords are hashed using `password_hash()`.
- Login verification uses `password_verify()`.
- MySQL operations use prepared statements.
- Sessions are stateless and token-based (Redis + LocalStorage).
- No PHP native session is required.
