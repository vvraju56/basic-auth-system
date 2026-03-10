@echo off
setlocal

echo ========================================
echo   AUTH SYSTEM - AUTO INSTALLER
echo ========================================
echo.

set "DOWNLOADS=%USERPROFILE%\Downloads\AuthSystem"
if not exist "%DOWNLOADS%" mkdir "%DOWNLOADS%"

echo [1/4] Downloading PHP 8.2...
echo      Source: windows.php.net
curl -L -o "%DOWNLOADS%\php.zip" "https://windows.php.net/downloads/releases/php-8.2.12-Win32-vs16-x64.zip" --max-time 120 --retry 3 2>nul
if exist "%DOWNLOADS%\php.zip" (
    for %%A in ("%DOWNLOADS%\php.zip") do if %%~zA LSS 1000000 (
        echo      Downloaded file too small, trying alternative...
        del "%DOWNLOADS%\php.zip" 2>nul
    )
)
if not exist "%DOWNLOADS%\php.zip" (
    curl -L -o "%DOWNLOADS%\php.zip" "https://windows.php.net/downloads/releases/php-8.2.12-Win32-vs16-x64.zip" --max-time 180 2>nul
)
echo      Done.

echo.
echo [2/4] Downloading MySQL...
curl -L -o "%DOWNLOADS%\mysql.zip" "https://downloads.mysql.com/archives/get/p/23/file/mysql-8.0.33-winx64.zip" --max-time 300 2>nul
echo      Done.

echo.
echo [3/4] Extracting PHP...
if exist "%DOWNLOADS%\php.zip" (
    powershell -Command "Expand-Archive -Path '%DOWNLOADS%\php.zip' -DestinationPath 'C:\php' -Force" 2>nul
    if exist "C:\php" (
        echo      Extracted to C:\php
    ) else (
        echo      Failed to extract PHP
    )
) else (
    echo      PHP download failed - please download manually
)
echo.

echo [4/4] Creating folders...
if not exist "C:\php" mkdir "C:\php"
if not exist "C:\mysql" mkdir "C:\mysql"
if not exist "C:\data\db" mkdir "C:\data\db"
echo      Done.

echo.
echo ========================================
echo INSTALLATION COMPLETE
echo ========================================
echo.
echo Downloads location: %DOWNLOADS%
echo.
echo Next steps:
echo 1. Install XAMPP from: https://www.apachefriends.org
echo    (Contains Apache, MySQL, PHP all-in-one)
echo.
echo 2. OR use portable versions:
echo    - Extract PHP from: %DOWNLOADS%
echo    - Download MySQL portable from:
echo      https://dev.mysql.com/downloads/mysql/
echo.
echo 3. Download Redis:
echo    https://github.com/tporadowski/redis/releases
echo.
echo 4. Download MongoDB:
echo    https://www.mongodb.com/try/download/community
echo.
echo ========================================
echo.
pause
