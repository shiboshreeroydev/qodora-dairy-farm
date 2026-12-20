@echo off
title Qodora Dairy Farm - Setup and Run
cd /d %~dp0
echo ==============================================
echo   Qodora Dairy Farm - Dairy Farm Management
echo   Qodora Software Solution Service Ltd.
echo ==============================================
echo.
where php >nul 2>nul
if errorlevel 1 (
  echo [ERROR] PHP not found in PATH.
  echo Install XAMPP ^(PHP 8.2+^) and add C:\xampp\php to PATH, then run again.
  pause
  exit /b 1
)
where composer >nul 2>nul
if errorlevel 1 (
  echo [ERROR] Composer not found. Install from https://getcomposer.org then run again.
  pause
  exit /b 1
)
if not exist vendor (
  echo Installing dependencies ^(first run only^)...
  call composer install --no-interaction
  if errorlevel 1 ( echo [ERROR] composer install failed. & pause & exit /b 1 )
)
if not exist .env (
  echo Creating .env from .env.example...
  copy .env.example .env >nul
  php artisan key:generate
)
if not exist database\database.sqlite (
  echo Creating SQLite demo database...
  type nul > database\database.sqlite
  php artisan migrate --seed
  if errorlevel 1 ( echo [ERROR] Migration failed. Check .env database settings. & pause & exit /b 1 )
) else (
  echo Database exists - running pending migrations only ^(data kept^)...
  php artisan migrate --force
)
php artisan storage:link >nul 2>nul
echo.
echo ==============================================
echo   Starting server: http://localhost:8000
echo   Demo login: admin@qodora.local / admin123
echo   Press Ctrl+C to stop.
echo ==============================================
start http://localhost:8000
php artisan serve --port=8000
pause
