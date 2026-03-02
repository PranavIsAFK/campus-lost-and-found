# Lost and Found System Setup Script
Write-Host "Lost and Found System Setup Script" -ForegroundColor Green
Write-Host "==================================" -ForegroundColor Green

# Check if PHP is installed
try {
    $phpVersion = php -v 2>$null
    if ($phpVersion) {
        Write-Host "✓ PHP is installed" -ForegroundColor Green
        Write-Host $phpVersion.Split("`n")[0]
    }
} catch {
    Write-Host "✗ PHP is not installed or not in PATH" -ForegroundColor Red
    Write-Host "Please download and install PHP from https://windows.php.net/download/" -ForegroundColor Yellow
    Write-Host "Extract it to C:\php and add C:\php to your PATH environment variable" -ForegroundColor Yellow
    pause
    exit 1
}

# Check if MySQL is running
$mysqlService = Get-Service -Name "MySQL80" -ErrorAction SilentlyContinue
if ($mysqlService -and $mysqlService.Status -eq "Running") {
    Write-Host "✓ MySQL service is running" -ForegroundColor Green
} else {
    Write-Host "✗ MySQL service is not running" -ForegroundColor Red
    Write-Host "Please start the MySQL80 service" -ForegroundColor Yellow
    pause
    exit 1
}

Write-Host ""
Write-Host "Database Setup Instructions:" -ForegroundColor Cyan
Write-Host "1. Open MySQL command line or MySQL Workbench" -ForegroundColor White
Write-Host "2. Run: CREATE DATABASE lfis_db;" -ForegroundColor White
Write-Host "3. Run: USE lfis_db;" -ForegroundColor White
Write-Host "4. Run: SOURCE C:/Users/Pranav Bisht/Desktop/Lost-And-Found-main/database/lfis_db.sql;" -ForegroundColor White

Write-Host ""
Write-Host "Starting PHP development server..." -ForegroundColor Green
Write-Host "The application will be available at http://localhost:8000" -ForegroundColor Yellow
Write-Host "Admin panel: http://localhost:8000/admin" -ForegroundColor Yellow
Write-Host "Press Ctrl+C to stop the server" -ForegroundColor Yellow

Set-Location "C:\Users\Pranav Bisht\Desktop\Lost-And-Found-main"
php -S localhost:8000