@echo off
echo Lost and Found System Setup Script
echo ==================================

REM Check if PHP is installed
php -v >nul 2>&1
if %errorlevel% neq 0 (
    echo PHP is not installed or not in PATH
    echo Please download and install PHP from https://windows.php.net/download/
    echo Extract it to C:\php and add C:\php to your PATH environment variable
    pause
    exit /b 1
)

echo PHP is installed. Checking MySQL...

REM Check if MySQL is running
sc query MySQL80 | findstr "RUNNING" >nul
if %errorlevel% neq 0 (
    echo MySQL service is not running
    echo Please start the MySQL80 service
    pause
    exit /b 1
)

echo MySQL is running.

echo.
echo Setting up database...
echo Please make sure you have created a database named 'lfis_db' in MySQL
echo You can do this by:
echo 1. Opening MySQL command line or MySQL Workbench
echo 2. Running: CREATE DATABASE lfis_db;
echo 3. Running: USE lfis_db;
echo 4. Running: SOURCE C:/Users/Pranav Bisht/Desktop/Lost-And-Found-main/database/lfis_db.sql;

echo.
echo Starting PHP development server...
echo The application will be available at http://localhost:8000
echo Admin panel: http://localhost:8000/admin
echo.
echo Press Ctrl+C to stop the server
echo.

cd /d "C:\Users\Pranav Bisht\Desktop\Lost-And-Found-main"
php -S localhost:8000