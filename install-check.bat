@echo off
REM Safe Nest Family - Installation Verification Script (Windows)

echo ==========================================
echo Safe Nest Family - Installation Check
echo ==========================================
echo.

REM Check PHP
echo Checking PHP version...
php -v >nul 2>&1
if %errorlevel% equ 0 (
    php -r "echo 'PHP ' . PHP_VERSION . ' installed';"
    echo.
) else (
    echo [ERROR] PHP not found
)

REM Check MySQL
echo Checking MySQL...
mysql --version >nul 2>&1
if %errorlevel% equ 0 (
    echo MySQL installed
) else (
    echo [WARNING] MySQL not found or not in PATH
)

echo.
echo Checking directory structure...

REM Check directories
if exist "app\" (echo [OK] app/) else (echo [ERROR] app/ missing)
if exist "config\" (echo [OK] config/) else (echo [ERROR] config/ missing)
if exist "core\" (echo [OK] core/) else (echo [ERROR] core/ missing)
if exist "public\" (echo [OK] public/) else (echo [ERROR] public/ missing)
if exist "storage\logs\" (echo [OK] storage/logs/) else (echo [ERROR] storage/logs/ missing)

echo.
echo Checking critical files...

REM Check files
if exist "public\index.php" (echo [OK] public/index.php) else (echo [ERROR] public/index.php missing)
if exist "config\database.php" (echo [OK] config/database.php) else (echo [ERROR] config/database.php missing)
if exist "database.sql" (echo [OK] database.sql) else (echo [ERROR] database.sql missing)
if exist "routes.php" (echo [OK] routes.php) else (echo [ERROR] routes.php missing)

echo.
echo ==========================================
echo Next Steps:
echo ==========================================
echo.
echo 1. Import database:
echo    mysql -u root -p ^< database.sql
echo.
echo 2. Update config\database.php with your credentials
echo.
echo 3. Start XAMPP Apache and MySQL
echo.
echo 4. Access the system:
echo    http://localhost/cd/public/
echo.
echo 5. Login with:
echo    Username: admin
echo    Password: Admin@123
echo.
echo 6. IMPORTANT: Change admin password immediately!
echo.
echo ==========================================
echo Documentation:
echo ==========================================
echo.
echo - README.md          - System overview
echo - DEPLOYMENT.md      - Deployment guide
echo - SECURITY.md        - Security checklist
echo - TESTING.md         - Testing procedures
echo - QUICK_REFERENCE.md - Quick commands
echo.
echo ==========================================

pause
