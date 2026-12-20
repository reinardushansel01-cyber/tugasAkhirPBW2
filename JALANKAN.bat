@echo off
cd /d "%~dp0"
set "PHP=C:\xampp\php\php.exe"
if not exist "%PHP%" set "PHP=php"
"%PHP%" pasang.php
if errorlevel 1 (
  pause
  exit /b 1
)
echo.
echo Buka http://localhost:8080 di browser. Jangan tutup jendela ini.
"%PHP%" spark serve
pause
