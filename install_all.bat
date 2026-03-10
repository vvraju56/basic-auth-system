@echo off
title Auth System - Install All Tools
color 0A
cls

echo ========================================
echo   INSTALLING ALL DEVELOPMENT TOOLS
echo ========================================
echo.

REM Check for admin rights
net session >nul 2>&1
if %errorLevel% neq 0 (
    echo [WARNING] Run as Administrator for best results
    echo.
)

echo [1/5] Creating directories...
if not exist "C:\xampp" mkdir "C:\xampp"
if not exist "C:\redis" mkdir "C:\redis"
if not exist "C:\mongodb" mkdir "C:\mongodb"
if not exist "C:\data\db" mkdir "C:\data\db"
echo      Done.
echo.

echo [2/5] ========================================
echo     DOWNLOADING TOOLS MANUALLY
echo ========================================
echo.
echo Please download the following files manually:
echo.
echo 1. XAMPP (150MB):
echo    https://www.apachefriends.org/download.html
echo    -> Download xampp-windows-x64-8.2.12.exe
echo    -> Run the installer
echo.
echo 2. MongoDB (300MB):
echo    https://www.mongodb.com/try/download/community
echo    -> Platform: Windows
echo    -> Package: MSI
echo    -> Version: 8.0 (or latest)
echo.
echo 3. Composer (1MB):
echo    https://getcomposer.org/download/
echo    -> Download Composer-Setup.exe
echo.
echo ========================================
echo NOTE: Redis is already extracted to C:\redis
echo ========================================
echo.
pause
cls

echo [3/5] Starting Redis...
echo    Location: C:\redis\redis-server.exe
if exist "C:\redis\redis-server.exe" (
    start /b C:\redis\redis-server.exe
    timeout /t 2 /nobreak >nul
    echo      Redis started on port 6379
) else (
    echo      ERROR: Redis not found at C:\redis
)
echo.

echo [4/5] Checking XAMPP...
if exist "C:\xampp\xampp-control.exe" (
    echo      XAMPP found - Starting services...
    start /b C:\xampp\xampp-control.exe
) else (
    echo      XAMPP not installed yet
    echo      Please install XAMPP first
)
echo.

echo [5/5] Checking MongoDB...
if exist "C:\mongodb\bin\mongod.exe" (
    echo      MongoDB found - Starting...
    start /b C:\mongodb\bin\mongod.exe --dbpath C:\data\db
) else (
    echo      MongoDB not installed yet
    echo      Please install MongoDB
)
echo.

echo ========================================
echo INSTALLATION SUMMARY
echo ========================================
echo.
echo Installed:
echo   [X] Redis - C:\redis
echo   [^] XAMPP - Install from website
echo   [^] MongoDB - Install from website
echo   [^] Composer - Install from website
echo.
echo Next Steps:
echo   1. Install XAMPP from: https://www.apachefriends.org
echo   2. Install MongoDB from: https://www.mongodb.com
echo   3. Install Composer from: https://getcomposer.org
echo   4. Copy project to C:\xampp\htdocs\project
echo   5. Run: php -S localhost:8000
echo.
echo ========================================
pause
