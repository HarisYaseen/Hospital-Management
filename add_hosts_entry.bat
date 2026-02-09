@echo off
REM Add hosts entry for hms.local (run this script as Administrator)
set HOSTS_FILE=%SystemRoot%\System32\drivers\etc\hosts

echo Checking for existing hms.local entry in %HOSTS_FILE%
findstr /C:"hms.local" "%HOSTS_FILE%" >nul 2>&1
if %ERRORLEVEL%==0 (
  echo Hosts entry for hms.local already present.
  goto end
)

echo Backing up hosts file to %HOSTS_FILE%.bak
copy "%HOSTS_FILE%" "%HOSTS_FILE%.bak" >nul

echo Adding entry: 127.0.0.1    hms.local
echo 127.0.0.1    hms.local>>"%HOSTS_FILE%"
echo Hosts file updated. Please restart your browser or flush DNS if necessary.

:end
pause
