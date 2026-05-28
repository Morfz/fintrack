# FinTrack Startup Script
# Run this before starting the dev server to ensure MariaDB is running

$mysqld = "C:\Program Files\MariaDB 12.2\bin\mysqld.exe"
$mysql = "C:\Program Files\MariaDB 12.2\bin\mysql.exe"

# Check if already running
$port = netstat -an | Select-String ":3306" | Where-Object { $_ -match "LISTENING" }
if ($port) {
    Write-Host "MariaDB already running on port 3306" -ForegroundColor Green
} else {
    Write-Host "Starting MariaDB..." -ForegroundColor Yellow
    Start-Process -FilePath $mysqld -WindowStyle Hidden
    Start-Sleep 8
    Write-Host "MariaDB started!" -ForegroundColor Green
}

# Create DB if not exists
& $mysql -u root -e "CREATE DATABASE IF NOT EXISTS fintrack_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>&1
Write-Host "Database ready!" -ForegroundColor Green
