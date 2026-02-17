#!/bin/bash
# Safe Nest Family - Installation Verification Script

echo "=========================================="
echo "Safe Nest Family - Installation Check"
echo "=========================================="
echo ""

# Color codes
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Check PHP version
echo -n "Checking PHP version... "
PHP_VERSION=$(php -r "echo PHP_VERSION;")
if [ $? -eq 0 ]; then
    echo -e "${GREEN}✓${NC} PHP $PHP_VERSION"
else
    echo -e "${RED}✗${NC} PHP not found"
fi

# Check MySQL
echo -n "Checking MySQL... "
if command -v mysql &> /dev/null; then
    MYSQL_VERSION=$(mysql --version | awk '{print $5}' | sed 's/,//')
    echo -e "${GREEN}✓${NC} MySQL $MYSQL_VERSION"
else
    echo -e "${RED}✗${NC} MySQL not found"
fi

# Check Apache
echo -n "Checking Apache... "
if command -v apache2 &> /dev/null || command -v httpd &> /dev/null; then
    echo -e "${GREEN}✓${NC} Apache installed"
else
    echo -e "${YELLOW}!${NC} Apache not found (may be using different server)"
fi

echo ""
echo "Checking directory structure..."

# Check directories
DIRS=("app" "config" "core" "public" "storage/logs")
for dir in "${DIRS[@]}"; do
    if [ -d "$dir" ]; then
        echo -e "${GREEN}✓${NC} $dir/"
    else
        echo -e "${RED}✗${NC} $dir/ missing"
    fi
done

echo ""
echo "Checking critical files..."

# Check files
FILES=("public/index.php" "config/database.php" "database.sql" "routes.php")
for file in "${FILES[@]}"; do
    if [ -f "$file" ]; then
        echo -e "${GREEN}✓${NC} $file"
    else
        echo -e "${RED}✗${NC} $file missing"
    fi
done

echo ""
echo "Checking permissions..."

# Check writable directories
if [ -w "storage/logs" ]; then
    echo -e "${GREEN}✓${NC} storage/logs/ is writable"
else
    echo -e "${RED}✗${NC} storage/logs/ is not writable"
    echo "   Run: chmod 777 storage/logs/"
fi

if [ -w "public/uploads" ]; then
    echo -e "${GREEN}✓${NC} public/uploads/ is writable"
else
    echo -e "${YELLOW}!${NC} public/uploads/ is not writable"
    echo "   Run: chmod 755 public/uploads/"
fi

echo ""
echo "Checking configuration..."

# Check if database config has been updated
if grep -q "root" config/database.php && grep -q "safe_nest_db" config/database.php; then
    echo -e "${YELLOW}!${NC} Database config appears to be default"
    echo "   Update config/database.php with your credentials"
else
    echo -e "${GREEN}✓${NC} Database config appears customized"
fi

echo ""
echo "=========================================="
echo "Next Steps:"
echo "=========================================="
echo ""
echo "1. Import database:"
echo "   mysql -u root -p < database.sql"
echo ""
echo "2. Update config/database.php with your credentials"
echo ""
echo "3. Set permissions:"
echo "   chmod 777 storage/logs/"
echo "   chmod 755 public/uploads/"
echo ""
echo "4. Access the system:"
echo "   http://localhost/cd/public/"
echo ""
echo "5. Login with:"
echo "   Username: admin"
echo "   Password: Admin@123"
echo ""
echo "6. IMPORTANT: Change admin password immediately!"
echo ""
echo "=========================================="
echo "Documentation:"
echo "=========================================="
echo ""
echo "- README.md          - System overview"
echo "- DEPLOYMENT.md      - Deployment guide"
echo "- SECURITY.md        - Security checklist"
echo "- TESTING.md         - Testing procedures"
echo "- QUICK_REFERENCE.md - Quick commands"
echo ""
echo "=========================================="
