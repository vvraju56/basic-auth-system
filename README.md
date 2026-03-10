# Full-Stack Authentication and Profile Management System

A complete mini authentication system built with:

- HTML5 + CSS3 + Bootstrap 5
- JavaScript + jQuery AJAX (only)
- PHP API endpoints
- MySQL (credentials)
- MongoDB (profile details)
- Redis (session tokens)

## Flow

Register -> Login -> Profile (view/update) -> Logout

## Strict Architecture Rules Followed

- HTML/CSS/JS/PHP are separated into different files
- No PHP in HTML pages
- No normal form submission (AJAX only)
- Bootstrap-based responsive forms
- MySQL prepared statements only
- No PHP sessions
- Session handled by LocalStorage + Redis
- Profile data stored in MongoDB

## Folder Structure

```text
project/
  css/
    style.css
  js/
    register.js
    login.js
    profile.js
  php/
    db_mysql.php
    db_mongo.php
    redis.php
    register.php
    login.php
    profile.php
    update_profile.php
    logout.php
  register.html
  login.html
  profile.html
```

## MySQL Table

```sql
CREATE DATABASE IF NOT EXISTS auth_system;
USE auth_system;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);
```

## MongoDB Setup

1. Install MongoDB and start service.
2. Use database and collection:

```javascript
use user_profiles
db.profiles.insertOne({
  email: "demo@example.com",
  age: 22,
  dob: "2002-05-10",
  contact: "9876543210"
})
```

## Redis Setup

1. Install Redis and start service.
2. Verify:

```bash
redis-cli ping
```

Expected: `PONG`

Session storage format:

`session_user@email.com -> <secure_token>`

## API Endpoints

- `php/register.php`
- `php/login.php`
- `php/profile.php`
- `php/update_profile.php`
- `php/logout.php`

## Local Run (XAMPP/WAMP)

1. Place project inside web root (`htdocs` or equivalent).
2. Enable PHP extensions:
   - `pdo_mysql`
   - `mongodb`
   - `redis`
3. Start MySQL, MongoDB, Redis.
4. Create MySQL table using SQL above.
5. Open `http://localhost/<project-folder>/login.html`

## AWS EC2 Deployment

1. Launch EC2 (Amazon Linux 2023), open ports `22` and `80`.
2. SSH into the instance.
3. Install Apache, PHP, MySQL client, Redis, and MongoDB.
4. Copy project files to `/var/www/html/`.
5. Configure MySQL, MongoDB, and Redis services.
6. Set PHP environment variables in Apache or systemd:
   - `MYSQL_HOST`
   - `MYSQL_DATABASE`
   - `MYSQL_USER`
   - `MYSQL_PASSWORD`
   - `MONGO_URI`
   - `REDIS_HOST`
   - `REDIS_PORT`
7. Restart Apache and test with `http://<EC2_PUBLIC_IP>/login.html`.

## Security Features Implemented

- Password hashing: `password_hash()`
- Password verification: `password_verify()`
- Secure token generation: `bin2hex(random_bytes(32))`
- Redis token verification before profile read/update/logout
- Backend validation for username/email/password/age/dob/contact
- Consistent JSON error responses

