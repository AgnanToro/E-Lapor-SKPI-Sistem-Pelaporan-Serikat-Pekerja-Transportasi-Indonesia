@echo off
echo ========================================
echo   ENVIRONMENT SWITCHER FOR SKPI
echo ========================================
echo.
echo Choose your environment:
echo.
echo 1. LOCAL DEVELOPMENT (localhost:8080)
echo 2. DOCKER ENVIRONMENT (localhost:8070)
echo 3. EXIT
echo.
set /p choice="Enter your choice (1-3): "

if "%choice%"=="1" (
    echo.
    echo Starting local development environment...
    call run-local.bat
) else if "%choice%"=="2" (
    echo.
    echo Starting Docker environment...
    call run-docker.bat
) else if "%choice%"=="3" (
    echo Goodbye!
    exit /b 0
) else (
    echo.
    echo Invalid choice! Please enter 1, 2, or 3.
    pause
    goto :start
)

:start
goto :eof
