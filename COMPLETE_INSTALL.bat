@echo off
title Auth System - Complete Installer
color 0A

echo ========================================
echo   AUTH SYSTEM - INSTALL ALL TOOLS
echo ========================================
echo.

echo [1/5] Creating directories...
if not exist "C:\xampp" mkdir "C:\xampp"
if not exist "C:\redis" mkdir "C:\redis"
if not exist "C:\mongodb" mkdir "C:\mongodb"
if not exist "C:\data\db" mkdir "C:\data\db"
echo      Done.

echo.
echo [2/5] Starting Redis (if installed)...
if exist "C:\redis\redis-server.exe" (
    start /b C:\redis\redis-server.exe
    echo      Redis started
) else (
    echo      Redis not found - will be installed below
)

echo.
echo [3/5] ========================================
echo.
echo   DOWNLOAD & INSTALL INSTRUCTIONS
echo.
echo ========================================
echo.
echo STEP 1: Download XAMPP (Apache + PHP + MySQL)
echo   Link: https://www.apachefriends.org/download.html
echo   File: xampp-windows-x64-8.2.12.exe (~150MB)
echo   Install to: C:\xampp
echo.
echo STEP 2: Download Redis (already extracted to C:\redis)
echo   Or: https://github.com/tporadowski/redis/releases
echo.
echo STEP 3: Download MongoDB
echo   Link: https://www.mongodb.com/try/download/community
echo   Select: Windows x64, MSI package
echo   Install to: C:\Program Files\MongoDB\Server\8.0
echo.
echo STEP 4: Download Composer
echo   Link: https://getcomposer.org/download/
echo.
echo ========================================
echo.
echo AFTER INSTALLING ALL TOOLS:
echo.
echo 1. Copy project to web root:
echo    copy V:\work\fullstack\StartUP\* C:\xampp\htdocs\project\
echo.
echo 2. Install PHP dependencies:
echo    cd C:\xampp\htdocs\project
echo    php composer require mongodb/mongodb
echo.
echo 3. Create MySQL database:
echo    Open: http://localhost/phpmyadmin
echo    Create database: auth_system
echo.
echo 4. Start servers:
echo    - XAMPP Control Panel: Start Apache ^& MySQL
echo    - Redis: C:\redis\redis-server.exe
echo    - MongoDB: C:\Program Files\MongoDB\Server\8.0\bin\mongod.exe
echo.
echo 5. Open browser:
echo    http://localhost/project/index.html
echo.
echo ========================================
echo.
pause
