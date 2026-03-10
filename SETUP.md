# Database Setup Instructions

## 1. MySQL Setup

### Create Database and Table

```sql
CREATE DATABASE IF NOT EXISTS auth_system;

USE auth_system;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Update MySQL Credentials in php/db_mysql.php

```php
private $host = 'localhost';
private $dbname = 'auth_system';
private $username = 'root';      // Change if needed
private $password = '';          // Change if needed
```

---

## 2. MongoDB Setup

### Install MongoDB PHP Extension

```bash
# Windows (XAMPP)
pecl install mongodb

# Add to php.ini
extension=mongodb
```

### Install MongoDB Library

```bash
composer require mongodb/mongodb
```

### MongoDB Connection

Default: `mongodb://localhost:27017`

Database: `user_profiles`
Collection: `profiles` (created automatically)

---

## 3. Redis Setup

### Install Redis

**Windows:**
- Download Redis from: https://github.com/microsoftarchive/redis/releases
- Or use Redis for Windows: https://github.com/tporadowski/redis/releases

**Linux:**
```bash
sudo apt-get install redis-server
```

**macOS:**
```bash
brew install redis
```

### Install PHP Redis Extension

```bash
# Windows (XAMPP)
pecl install redis

# Add to php.ini
extension=redis
```

### Start Redis Server

```bash
redis-server
```

Default: `127.0.0.1:6379`

---

## 4. Install Composer Dependencies

```bash
cd php
composer require mongodb/mongodb
```

---

## 5. Project Structure

```
project/
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       ├── register.js
│       ├── login.js
│       └── profile.js
├── php/
│   ├── db_mysql.php
│   ├── db_mongo.php
│   ├── redis.php
│   ├── register.php
│   ├── login.php
│   ├── profile.php
│   └── update_profile.php
├── register.html
├── login.html
├── profile.html
└── SETUP.md
```

---

## 6. Start Servers

### Start MySQL
```bash
# XAMPP - Start Apache and MySQL
# Or command line
mysql -u root -p
```

### Start Redis
```bash
redis-server
```

### Start PHP Server
```bash
php -S localhost:8000
```

### Access Application
```
http://localhost:8000/register.html
```

---

## Required Software

| Software | Version | Purpose |
|----------|---------|---------|
| PHP | 7.4+ | Backend |
| MySQL | 5.7+ | User data storage |
| MongoDB | 4.0+ | Profile data storage |
| Redis | 5.0+ | Session storage |
| Composer | Latest | PHP dependency manager |
| Bootstrap | 5.3 | Frontend styling |
| jQuery | 3.6+ | AJAX calls |
