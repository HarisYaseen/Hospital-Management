@echo off
REM Import hms.sql into MySQL (XAMPP). Run this script as Administrator.
SETLOCAL ENABLEDELAYEDEXPANSION

REM Determine SQL file path relative to this script
set SQL_PATH=%~dp0sql\hms.sql

if not exist "%SQL_PATH%" (
  echo SQL file not found: %SQL_PATH%
  pause
  exit /b 1
)

REM Default XAMPP MySQL executable path (adjust if XAMPP installed elsewhere)
set MYSQL_EXE=C:\xampp\mysql\bin\mysql.exe

if not exist "%MYSQL_EXE%" (
  echo MySQL executable not found at %MYSQL_EXE%
  echo If XAMPP is installed elsewhere, edit this script to set MYSQL_EXE.
  pause
  exit /b 1
)

echo Importing %SQL_PATH% into MySQL (user: root)
"%MYSQL_EXE%" -u root < "%SQL_PATH%"
if %ERRORLEVEL% neq 0 (
  echo Import failed with error %ERRORLEVEL%
  pause
  exit /b 1
)

echo Import completed successfully.
pause
