@echo off
REM Append project's vhost block to XAMPP httpd-vhosts.conf
REM Run this script as Administrator. Edit DEST if XAMPP is installed elsewhere.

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

echo Backing up %DEST% to %DEST%.bak
copy "%DEST%" "%DEST%.bak" >nul

echo Appending vhost block from project to %DEST%
type "%SRC%" >> "%DEST%"

echo Vhost appended. Restart Apache from XAMPP Control Panel.
pause
