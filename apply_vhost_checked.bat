@echo off
REM Safely add vhost block to XAMPP httpd-vhosts.conf (run as Administrator)
set SRC=%~dp0config\hosts\httpd-vhosts.conf
set DEST=C:\xampp\apache\conf\extra\httpd-vhosts.conf

if not exist "%SRC%" (
  echo Source vhost file not found: %SRC%
  pause
  exit /b 1
)

if not exist "%DEST%" (
  echo Destination not found: %DEST%
  echo Edit this script to set the correct XAMPP path and re-run as Administrator.
  pause
  exit /b 1
)

echo Checking if ServerName hms.local already exists in %DEST%
findstr /I /C:"ServerName hms.local" "%DEST%" >nul 2>&1
if %ERRORLEVEL%==0 (
  echo A vhost for hms.local already exists in %DEST%.
  echo Please check the file or remove the existing block if you want to replace it.
  pause
  exit /b 0
)

echo Backing up %DEST% to %DEST%.bak
copy "%DEST%" "%DEST%.bak" >nul

echo Appending vhost block from project to %DEST%
type "%SRC%" >> "%DEST%"

echo Vhost appended. Please restart Apache from XAMPP Control Panel.
pause
