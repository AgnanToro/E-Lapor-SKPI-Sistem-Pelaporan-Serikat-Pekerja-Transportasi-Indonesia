@echo off
echo ========================================
echo   SWITCHING TO DOCKER ENVIRONMENT
echo ========================================
echo.

REM Check if .env.docker exists
if not exist ".env.docker" (
    echo ERROR: .env.docker file not found!
    echo Please create .env.docker file first.
    pause
    exit /b 1
)

REM Backup current .env if exists
if exist ".env" (
    echo Backing up current .env to .env.backup...
    copy .env .env.backup >nul
)

REM Copy docker environment configuration
echo Copying .env.docker to .env...
copy .env.docker .env >nul

if %errorlevel% == 0 (
    echo SUCCESS: Environment switched to DOCKER
    echo.
    echo Configuration:
    echo - Base URL: http://localhost:8070/
    echo - Database: docker container (db)
    echo.
    echo Starting Docker containers...
    docker-compose up --build -d
    
    if %errorlevel% == 0 (
        echo.
        echo ========================================
        echo   DOCKER CONTAINERS STARTED
        echo ========================================
        echo Application: http://localhost:8070
        echo Database: localhost:3320
        echo.
        echo To view logs: docker-compose logs -f
        echo To stop: docker-compose down
        echo.
    ) else (
        echo ERROR: Failed to start Docker containers
        pause
    )
) else (
    echo ERROR: Failed to copy environment file
    pause
)
