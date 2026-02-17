# Testing & Validation Guide

## System Validation Checklist

### Phase 1: Foundation ✅
- [x] Database connection working
- [x] Router handling requests
- [x] Autoloader loading classes
- [x] Base Controller rendering views
- [x] Base Model CRUD operations
- [x] Helper functions available
- [x] Error logging functional

### Phase 2: Authentication ✅
- [x] Login system working
- [x] Password verification
- [x] Session management
- [x] Failed login tracking
- [x] Account lockout (5 attempts)
- [x] Role-based access control
- [x] Logout functionality
- [x] Middleware protection

### Phase 3: Public Website ✅
- [x] Home page displays
- [x] About page loads
- [x] Programs listing
- [x] Impact metrics display
- [x] Blog listing
- [x] Blog post detail
- [x] Contact form
- [x] Contact form submission
- [x] Donate page
- [x] CSRF protection on forms
- [x] Input validation
- [x] Output escaping

### Phase 4: Admin Dashboard ✅
- [x] Dashboard statistics
- [x] User management (Super Admin/Admin)
- [x] Case management
- [x] Program management
- [x] Blog management
- [x] Donation tracking
- [x] Impact metrics
- [x] Audit logs (Super Admin)
- [x] Role-based menu display
- [x] All routes protected

### Phase 5: Security ✅
- [x] CSRF tokens on all forms
- [x] Prepared statements only
- [x] Output escaping everywhere
- [x] AES-256 encryption for case notes
- [x] Session security settings
- [x] Password hashing
- [x] Failed login tracking
- [x] Audit logging
- [x] Input sanitization

### Phase 6: Reporting ✅
- [x] CSV export for cases
- [x] CSV export for donations
- [x] CSV export for impact metrics
- [x] Export logging in audit

### Phase 7: Production Ready ✅
- [x] Configuration files
- [x] Deployment guide
- [x] Security checklist
- [x] README documentation
- [x] Database with sample data
- [x] .htaccess configured
- [x] Error handling

## Manual Testing Steps

### 1. Database Setup
```bash
# Import database
mysql -u root -p < database.sql

# Verify tables created
mysql -u root -p safe_nest_db -e "SHOW TABLES;"

# Check sample data
mysql -u root -p safe_nest_db -e "SELECT * FROM users;"
```

Expected: 9 tables created, 1 admin user exists

### 2. Configuration
```bash
# Update database config
nano config/database.php

# Update security config
nano core/Security.php
```

Expected: Credentials match your MySQL setup

### 3. File Permissions
```bash
# Set permissions
chmod 755 public/
chmod 777 storage/logs/
chmod 755 public/uploads/

# Verify
ls -la storage/logs/
```

Expected: logs directory is writable

### 4. Test Public Website

#### Home Page
- URL: `http://localhost/cd/public/`
- Expected: Hero section, programs grid, blog posts
- Check: No PHP errors, all content displays

#### About Page
- URL: `http://localhost/cd/public/about`
- Expected: About content, mission cards
- Check: Layout correct, navigation works

#### Programs
- URL: `http://localhost/cd/public/programs`
- Expected: 3 sample programs displayed
- Check: All program details visible

#### Impact
- URL: `http://localhost/cd/public/impact`
- Expected: Impact metrics with numbers
- Check: Statistics display correctly

#### Blog
- URL: `http://localhost/cd/public/blog`
- Expected: 2 sample blog posts
- Check: Posts listed with dates

#### Blog Post
- URL: `http://localhost/cd/public/blog/welcome-to-safe-nest-family`
- Expected: Full blog post content
- Check: Content displays, back link works

#### Contact Form
- URL: `http://localhost/cd/public/contact`
- Test: Submit form with all fields
- Expected: Success message, data in database
- Check: CSRF token present, validation works

```sql
-- Verify submission
SELECT * FROM contact_submissions ORDER BY created_at DESC LIMIT 1;
```

#### Donate Page
- URL: `http://localhost/cd/public/donate`
- Expected: Donation options, bank details
- Check: All information displays

### 5. Test Authentication

#### Login Page
- URL: `http://localhost/cd/public/login`
- Expected: Login form with CSRF token
- Check: Form displays correctly

#### Valid Login
- Username: `admin`
- Password: `Admin@123`
- Expected: Redirect to `/admin`, session created
- Check: Dashboard loads, user name displays

```sql
-- Verify login logged
SELECT * FROM audit_logs WHERE action = 'login' ORDER BY created_at DESC LIMIT 1;
```

#### Invalid Login
- Username: `admin`
- Password: `wrong`
- Expected: Error message, failed attempt logged
- Check: No access granted

```sql
-- Check failed attempts
SELECT failed_login_attempts FROM users WHERE username = 'admin';
```

#### Account Lockout
- Try 5 failed logins
- Expected: Account locked message
- Check: Cannot login even with correct password

```sql
-- Reset if needed
UPDATE users SET failed_login_attempts = 0 WHERE username = 'admin';
```

#### Logout
- Click logout link
- Expected: Redirect to login, session destroyed
- Check: Cannot access admin without login

### 6. Test Admin Dashboard

#### Dashboard
- URL: `http://localhost/cd/public/admin`
- Expected: Statistics cards, recent donations, metrics
- Check: All data displays correctly

#### User Management
- URL: `http://localhost/cd/public/admin/users`
- Expected: User list with admin user
- Check: All columns display
- Role Check: Only Super Admin/Admin can access

#### Case Management
- URL: `http://localhost/cd/public/admin/cases`
- Expected: Empty table (no sample cases)
- Check: Export button present
- Test: Click export (should download empty CSV)

#### Programs
- URL: `http://localhost/cd/public/admin/programs`
- Expected: 3 sample programs
- Check: All program data visible
- Role Check: Only Super Admin/Admin can access

#### Blog Management
- URL: `http://localhost/cd/public/admin/blog`
- Expected: 2 sample blog posts
- Check: Status, dates display correctly
- Role Check: Only Super Admin/Admin can access

#### Donations
- URL: `http://localhost/cd/public/admin/donations`
- Expected: 3 sample donations
- Check: All donation details visible
- Test: Click export button

#### Impact Metrics
- URL: `http://localhost/cd/public/admin/impact`
- Expected: 4 sample metrics
- Check: All metrics display
- Test: Click export button
- Role Check: Only Super Admin/Admin can access

#### Audit Logs
- URL: `http://localhost/cd/public/admin/audit-logs`
- Expected: Login/logout events
- Check: User names, actions, IP addresses
- Role Check: Only Super Admin can access

### 7. Test Security Features

#### CSRF Protection
```bash
# Try POST without token
curl -X POST http://localhost/cd/public/contact \
  -d "name=Test&email=test@test.com&message=Test"
```
Expected: Error or redirect, no submission saved

#### SQL Injection Prevention
- Try: `admin' OR '1'='1` as username
- Expected: Login fails, no SQL error

#### XSS Prevention
- Submit contact form with: `<script>alert('XSS')</script>`
- Expected: Script tags escaped in database and display

```sql
SELECT message FROM contact_submissions ORDER BY created_at DESC LIMIT 1;
```

#### Session Security
```bash
# Check session cookie
# In browser DevTools > Application > Cookies
```
Expected: HttpOnly flag set, SameSite=Strict

#### Encryption Test
```php
// Test in PHP
require 'core/Security.php';
$encrypted = Security::encrypt('Test sensitive data');
echo $encrypted . "\n";
echo Security::decrypt($encrypted);
```
Expected: Encrypted string, then original text

### 8. Test CSV Exports

#### Export Cases
- Login as admin
- Go to Cases
- Click "Export CSV"
- Expected: Download cases_YYYY-MM-DD.csv
- Check: File opens in Excel/spreadsheet

#### Export Donations
- Go to Donations
- Click "Export CSV"
- Expected: Download donations_YYYY-MM-DD.csv
- Check: All donation data present

#### Export Impact
- Go to Impact Metrics
- Click "Export CSV"
- Expected: Download impact_metrics_YYYY-MM-DD.csv
- Check: All metrics exported

### 9. Test Role-Based Access

#### Create Test Users (via database)
```sql
-- Counselor user
INSERT INTO users (username, email, password, full_name, role) VALUES
('counselor', 'counselor@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Test Counselor', 'counselor');

-- Viewer user
INSERT INTO users (username, email, password, full_name, role) VALUES
('viewer', 'viewer@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Test Viewer', 'viewer');
```

#### Test Counselor Access
- Login as: `counselor` / `Admin@123`
- Can access: Dashboard, Cases, Donations
- Cannot access: Users, Programs, Blog, Impact, Audit Logs
- Expected: 403 or redirect on restricted pages

#### Test Viewer Access
- Login as: `viewer` / `Admin@123`
- Can access: Dashboard, Cases (read-only)
- Cannot access: Most admin functions
- Expected: Limited menu options

### 10. Performance Testing

#### Page Load Times
```bash
# Test with curl
time curl http://localhost/cd/public/
time curl http://localhost/cd/public/admin
```
Expected: < 1 second for most pages

#### Database Query Performance
```sql
-- Enable query log
SET GLOBAL general_log = 'ON';

-- Check slow queries
SHOW VARIABLES LIKE 'slow_query_log';
```

### 11. Error Handling

#### 404 Pages
- Visit: `http://localhost/cd/public/nonexistent`
- Expected: 404 message

#### Database Error
- Stop MySQL
- Try to load page
- Expected: Generic error message, error logged

```bash
# Check error log
tail -f storage/logs/error.log
```

#### Invalid Route Parameters
- Visit: `http://localhost/cd/public/blog/invalid-slug`
- Expected: "Post not found" message

## Automated Testing Script

```bash
#!/bin/bash
# test.sh - Basic automated tests

echo "Testing Safe Nest Family System..."

# Test public pages
echo "Testing public pages..."
curl -s http://localhost/cd/public/ | grep -q "Safe Nest Family" && echo "✓ Home page" || echo "✗ Home page"
curl -s http://localhost/cd/public/about | grep -q "About" && echo "✓ About page" || echo "✗ About page"
curl -s http://localhost/cd/public/programs | grep -q "Programs" && echo "✓ Programs page" || echo "✗ Programs page"

# Test login page
curl -s http://localhost/cd/public/login | grep -q "Login" && echo "✓ Login page" || echo "✗ Login page"

# Test admin redirect (should redirect to login)
STATUS=$(curl -s -o /dev/null -w "%{http_code}" http://localhost/cd/public/admin)
[ "$STATUS" = "302" ] && echo "✓ Admin protected" || echo "✗ Admin not protected"

echo "Basic tests complete!"
```

## Production Validation

Before going live:

1. **Security Scan**
   - [ ] Run security scanner
   - [ ] Check for exposed files
   - [ ] Verify HTTPS working
   - [ ] Test SSL certificate

2. **Performance**
   - [ ] Enable OPcache
   - [ ] Test under load
   - [ ] Optimize database queries
   - [ ] Enable compression

3. **Backup**
   - [ ] Test database backup
   - [ ] Test file backup
   - [ ] Test restore process
   - [ ] Document backup schedule

4. **Monitoring**
   - [ ] Set up error monitoring
   - [ ] Configure log rotation
   - [ ] Set up uptime monitoring
   - [ ] Configure alerts

## Known Issues & Limitations

- No pagination on large datasets (add if needed)
- No file upload for blog images (can be added)
- No email notifications (can be integrated)
- No two-factor authentication (future enhancement)
- No API endpoints (can be added)

## Support & Troubleshooting

If tests fail:
1. Check error logs: `storage/logs/error.log`
2. Verify database connection
3. Check file permissions
4. Review Apache error log
5. Verify PHP version (7.4+)

---
**All tests passing = System ready for production! ✅**
