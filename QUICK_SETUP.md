# Auth System - Complete Setup Guide

## Status
- ✅ **Redis**: Ready at `C:\redis`
- ❌ **XAMPP**: Need to download & install
- ❌ **MongoDB**: Need to download & install  
- ❌ **Composer**: Need to download & install

---

## Quick Manual Install

### Step 1: Download Tools
Go to these URLs and download:

| Tool | URL | Size |
|------|-----|------|
| **XAMPP** | https://www.apachefriends.org/download.html | ~150MB |
| **MongoDB** | https://www.mongodb.com/try/download/community | ~300MB |
| **Composer** | https://getcomposer.org/download/ | ~1MB |

### Step 2: Install XAMPP
1. Run the downloaded XAMPP installer
2. Install to `C:\xampp`
3. Open XAMPP Control Panel
4. Start **Apache** and **MySQL**

### Step 3: Setup Project
```cmd
copy V:\work\fullstack\StartUP\* C:\xampp\htdocs\auth\
cd C:\xampp\htdocs\auth
php composer require mongodb/mongodb
```

### Step 4: Create Database
1. Open: http://localhost/phpmyadmin
2. Create database: `auth_system`
3. Run SQL from below

### Step 5: Install & Start MongoDB
1. Run MongoDB installer
2. Create folder: `C:\data\db`
3. Run: `mongod.exe`

### Step 6: Start Redis
```cmd
C:\redis\redis-server.exe
```

### Step 7: Run Application
```cmd
php -S localhost:8000
```

Open: **http://localhost:8000**

---

## MySQL Database SQL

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

---

## Configuration (Already Done)

The PHP files are configured for:
- MySQL: `mysql` host, `root` / `root`
- MongoDB: `mongodb:27017`
- Redis: `redis:6379`

(These are Docker defaults - change to `localhost` for local XAMPP)
