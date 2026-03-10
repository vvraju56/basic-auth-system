@echo off
echo ========================================
echo   Auth System - Quick Setup Script
echo ========================================
echo.

echo This script will help you set up the development environment.
echo.

echo Step 1: Install XAMPP (PHP, Apache, MySQL)
echo Download: https://www.apachefriends.org/download.html
echo.
echo Step 2: Install Redis
echo Download: https://github.com/redis-windows/redis-windows/releases
echo - Download Redis-7.4.2.1-Windows-x64.zip
echo - Extract to C:\redis
echo.
echo Step 3: Install MongoDB
echo Download: https://www.mongodb.com/try/download/community
echo - Select: Windows x64, MSI
echo - Install to C:\Program Files\MongoDB\Server\8.2
echo - Create folder: C:\data\db
echo.
echo Step 4: Install Composer
echo Download: https://getcomposer.org/download/
echo.
echo ========================================
echo After installation, run these commands:
echo ========================================
echo.
echo 1. Start XAMPP Control Panel - Start Apache ^& MySQL
echo.
echo 2. Start Redis:
echo    cd C:\redis
echo    redis-server.exe
echo.
echo 3. Start MongoDB:
echo    cd C:\Program Files\MongoDB\Server\8.2\bin
echo    mongod.exe
echo.
echo 4. Install PHP dependencies:
echo    cd C:\xampp\htdocs\project
echo    php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
echo    php composer-setup.php
echo    php composer.phar require mongodb/mongodb
echo.
echo 5. Create MySQL database:
echo    Open phpMyAdmin: http://localhost/phpmyadmin
echo    Create database: auth_system
echo    Import SQL from SETUP.md
echo.
echo 6. Start PHP server:
echo    php -S localhost:8000
echo.
echo 7. Open browser:
echo    http://localhost:8000
echo.
pause
