@echo off
rem EduPortal: install all dependencies and start the site.
rem Usage: start.bat [-Port 8000] [-Sqlite] [-MySql] [-RootPassword "..."] [-Fresh] [-NoServe]
chcp 65001 >nul
cd /d "%~dp0"
powershell.exe -NoProfile -ExecutionPolicy Bypass -File "%~dp0setup.ps1" %*
if errorlevel 1 (
  echo.
  echo Setup failed. See the messages above.
  pause
)
