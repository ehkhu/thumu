@echo off
REM Build Preparation Script for Filament Registration Desktop App
REM This script helps prepare the environment for building the Windows application

echo ========================================
echo Filament Registration Build Preparation
echo ========================================
echo.

REM Check if we're in the desktop directory
if not exist "package.json" (
    echo ERROR: This script must be run from the desktop directory
    echo Please navigate to the desktop directory and try again
    pause
    exit /b 1
)

echo Step 1: Checking Node.js installation...
where node >nul 2>&1
if %ERRORLEVEL% NEQ 0 (
    echo ERROR: Node.js is not installed or not in PATH
    echo Please install Node.js from https://nodejs.org/
    pause
    exit /b 1
)
node --version
echo Node.js found!
echo.

echo Step 2: Checking PHP installation...
where php >nul 2>&1
if %ERRORLEVEL% NEQ 0 (
    echo WARNING: PHP is not in PATH
    echo This is OK if you're using a bundled PHP binary
) else (
    php --version
    echo PHP found!
)
echo.

echo Step 3: Installing Node.js dependencies...
call npm install
if %ERRORLEVEL% NEQ 0 (
    echo ERROR: Failed to install Node.js dependencies
    pause
    exit /b 1
)
echo Dependencies installed!
echo.

echo Step 4: Checking for PHP binary...
if exist "php-bin\php.exe" (
    echo PHP binary found at php-bin\php.exe
) else (
    echo WARNING: PHP binary not found at php-bin\php.exe
    echo Please add a portable PHP binary to the php-bin directory
    echo See php-bin\README.txt for instructions
)
echo.

echo Step 5: Checking for application icon...
if exist "build\icon.ico" (
    echo Application icon found at build\icon.ico
) else (
    echo WARNING: Application icon not found at build\icon.ico
    echo Please add an icon file to the build directory
    echo See build\ICON_INSTRUCTIONS.txt for details
)
echo.

echo Step 6: Checking Laravel setup...
cd ..
if exist "vendor" (
    echo Laravel vendor directory found
) else (
    echo WARNING: Laravel dependencies not installed
    echo Please run: composer install --no-dev --optimize-autoloader
)

if exist "database\database.sqlite" (
    echo SQLite database found
) else (
    echo WARNING: SQLite database not found
    echo Please run: php artisan migrate --force
)

if exist ".env" (
    echo Environment file found
) else (
    echo WARNING: .env file not found
    echo Please copy .env.example to .env and configure for production
)

if exist "LICENSE" (
    echo LICENSE file found
) else (
    echo WARNING: LICENSE file not found
    echo Consider adding a LICENSE file for distribution
)
cd desktop
echo.

echo ========================================
echo Build Preparation Summary
echo ========================================
echo.
echo Ready to build? Run one of these commands:
echo   npm run build          - Create installer
echo   npm run build:portable - Create portable executable
echo   npm run build:dir      - Create unpacked directory (for testing)
echo.
echo For detailed build instructions, see BUILD.md
echo.
pause
