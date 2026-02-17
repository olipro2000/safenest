@echo off
echo Importing Safe Nest Family Database...
echo.

REM Try different MySQL paths
if exist "C:\xampp\mysql\bin\mysql.exe" (
    "C:\xampp\mysql\bin\mysql.exe" -u root -e "CREATE DATABASE IF NOT EXISTS safe_nest_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    "C:\xampp\mysql\bin\mysql.exe" -u root safe_nest_db < database.sql
    echo Database imported successfully!
) else if exist "C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe" (
    "C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe" -u root -p -e "CREATE DATABASE IF NOT EXISTS safe_nest_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    "C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe" -u root -p safe_nest_db < database.sql
    echo Database imported successfully!
) else (
    echo MySQL not found. Please import manually:
    echo 1. Open phpMyAdmin or MySQL Workbench
    echo 2. Create database: safe_nest_db
    echo 3. Import database.sql file
)

pause
