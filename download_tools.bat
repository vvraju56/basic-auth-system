@echo off
setlocal enabledelayedexpansion

echo ========================================
echo   Auth Project - Download All Tools
echo ========================================
echo.

set "DOWNLOADS=%USERPROFILE%\Downloads\WebDevTools"
if not exist "%DOWNLOADS%" mkdir "%DOWNLOADS%"

echo [1/4] Downloading XAMPP...
echo This may take several minutes...
powershell -Command "Invoke-WebRequest -Uri 'https://sourceforge.net/projects/xampp/files/XAMPP%20Windows/8.2.12/xampp-windows-x64-8.2.12-0-VS16-installer.exe/download' -OutFile '%DOWNLOADS%\xampp-installer.exe'" 2>nul
if exist "%DOWNLOADS%\xampp-installer.exe" (
    echo     XAMPP: Downloaded
) else (
    echo     XAMPP: Download failed - Please download manually from: https://www.apachefriends.org/download.html
)

echo.
echo [2/4] Downloading Redis...
powershell -Command "Invoke-WebRequest -Uri 'https://github.com/zkteco-home/redis-windows/releases/download/7.4.2.1/Redis-7.4.2.1-Windows-x64.zip' -OutFile '%DOWNLOADS%\redis.zip'" 2>nul
if exist "%DOWNLOADS%\redis.zip" (
    echo     Redis: Downloaded
) else (
    echo     Redis: Download failed - Please download manually from: https://github.com/redis-windows/redis-windows/releases
)

echo.
echo [3/4] Downloading MongoDB...
powershell -Command "Invoke-WebRequest -Uri 'https://fastdl.mongodb.org/windows/mongodb-windows-x86_64-8.0.19.msi' -OutFile '%DOWNLOADS%\mongodb.msi'" 2>nul
if exist "%DOWNLOADS%\mongodb.msi" (
    echo     MongoDB: Downloaded
) else (
    echo     MongoDB: Download failed - Please download manually from: https://www.mongodb.com/try/download/community
)

echo.
echo [4/4] Downloading Composer...
powershell -Command "Invoke-WebRequest -Uri 'https://getcomposer.org/installer' -OutFile '%DOWNLOADS%\composer-setup.exe'" 2>nul
if exist "%DOWNLOADS%\composer-setup.exe" (
    echo     Composer: Downloaded
) else (
    echo     Composer: Download failed - Please download manually from: https://getcomposer.org/download/
)

echo.
echo ========================================
echo Downloads complete!
echo Location: %DOWNLOADS%
echo ========================================
echo.
echo Next steps:
echo 1. Run each installer from the Downloads folder
echo 2. See setup.bat for configuration instructions
echo.
pause
