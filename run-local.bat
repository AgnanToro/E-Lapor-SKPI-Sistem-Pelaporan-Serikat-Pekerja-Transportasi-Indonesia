@echo off
echo ========================================
echo   SWITCHING TO LOCAL ENVIRONMENT
echo ========================================
echo.

REM Check if .env.local exists
if not exist ".env.local" (
    echo ERROR: .env.local file not found!
    echo Please create .env.local file first.
    pause
    exit /b 1
)

REM Backup current .env if exists
if exist ".env" (
    echo Backing up current .env to .env.backup...
    copy .env .env.backup >nul
)

REM Copy local environment configuration
echo Copying .env.local to .env...
copy .env.local .env >nul

if %errorlevel% == 0 (
    echo SUCCESS: Environment switched to LOCAL
    echo.
    echo Configuration:
    echo - Base URL: http://localhost:8080/
    echo - Database: localhost:3306
    echo.
    echo Starting local development server...
    echo Press Ctrl+C to stop the server
    echo.
    php spark serve --port=8080
) else (
    echo ERROR: Failed to copy environment file
    pause
)
