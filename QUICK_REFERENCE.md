# Quick Reference Guide

## 🚀 Quick Start (5 Minutes)

```bash
# 1. Import database
mysql -u root -p < database.sql

# 2. Update config
nano config/database.php
# Change: username, password, dbname

# 3. Set permissions
chmod 777 storage/logs/

# 4. Access system
http://localhost/cd/public/

# 5. Login
Username: admin
Password: Admin@123
```

## 🔑 Default Credentials

**Admin Account:**
- Username: `admin`
- Password: `Admin@123`
- Role: Super Admin

**⚠️ CHANGE IMMEDIATELY IN PRODUCTION!**

## 📍 Important URLs

### Public Website
- Home: `/`
- About: `/about`
- Programs: `/programs`
- Impact: `/impact`
- Blog: `/blog`
- Contact: `/contact`
- Donate: `/donate`

### Admin Panel
- Login: `/login`
- Dashboard: `/admin`
- Users: `/admin/users`
- Cases: `/admin/cases`
- Programs: `/admin/programs`
- Blog: `/admin/blog`
- Donations: `/admin/donations`
- Impact: `/admin/impact`
- Audit Logs: `/admin/audit-logs`

### Exports
- Cases CSV: `/admin/cases/export`
- Donations CSV: `/admin/donations/export`
- Impact CSV: `/admin/impact/export`

## 🗄️ Database Quick Commands

```sql
-- View all users
SELECT id, username, email, role, is_active FROM users;

-- Reset admin password (Admin@123)
UPDATE users SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', failed_login_attempts = 0 WHERE username = 'admin';

-- View recent audit logs
SELECT * FROM audit_logs ORDER BY created_at DESC LIMIT 10;

-- Check donations total
SELECT SUM(amount) as total FROM donations;

-- View contact submissions
SELECT * FROM contact_submissions ORDER BY created_at DESC;

-- Create new user
INSERT INTO users (username, email, password, full_name, role) VALUES
('newuser', 'user@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'New User', 'admin');
```

## 🔐 Security Quick Tasks

### Change Admin Password
```sql
-- Generate new hash in PHP
php -r "echo password_hash('YourNewPassword', PASSWORD_DEFAULT);"

-- Update in database
UPDATE users SET password = 'HASH_FROM_ABOVE' WHERE username = 'admin';
```

### Generate Encryption Key
```php
// Run in PHP
php -r "echo bin2hex(random_bytes(16));"
```

### Update Encryption Key
1. Edit `core/Security.php` line 3
2. Edit `config/config.php` security section
3. **Do before adding production data!**

### Reset Failed Login Attempts
```sql
UPDATE users SET failed_login_attempts = 0 WHERE username = 'admin';
```

## 📁 File Permissions

```bash
# Standard permissions
find . -type f -exec chmod 644 {} \;
find . -type d -exec chmod 755 {} \;

# Writable directories
chmod 777 storage/logs/
chmod 755 public/uploads/

# Secure config
chmod 600 config/database.php
```

## 🐛 Troubleshooting

### Can't Login
```sql
-- Check user exists
SELECT * FROM users WHERE username = 'admin';

-- Reset password and attempts
UPDATE users SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', failed_login_attempts = 0 WHERE username = 'admin';
```

### 404 Errors
```bash
# Check .htaccess exists
ls -la public/.htaccess

# Enable mod_rewrite
sudo a2enmod rewrite
sudo service apache2 restart
```

### Database Connection Error
```bash
# Test connection
mysql -u root -p safe_nest_db

# Check config
cat config/database.php
```

### Permission Errors
```bash
# Make logs writable
chmod 777 storage/logs/

# Check ownership
ls -la storage/logs/
```

### View Error Logs
```bash
# Application errors
tail -f storage/logs/error.log

# PHP errors
tail -f /var/log/apache2/error.log
```

## 💾 Backup Commands

### Database Backup
```bash
# Create backup
mysqldump -u root -p safe_nest_db > backup_$(date +%Y%m%d).sql

# Restore backup
mysql -u root -p safe_nest_db < backup_20240101.sql
```

### File Backup
```bash
# Backup uploads
tar -czf uploads_backup.tar.gz public/uploads/

# Backup logs
tar -czf logs_backup.tar.gz storage/logs/

# Full backup
tar -czf full_backup_$(date +%Y%m%d).tar.gz --exclude='storage/logs/*' .
```

## 🔧 Common Modifications

### Add New User (via Database)
```sql
INSERT INTO users (username, email, password, full_name, role, is_active) VALUES
('username', 'email@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Full Name', 'admin', 1);
```

### Add New Program
```sql
INSERT INTO programs (title, slug, description, is_active) VALUES
('Program Name', 'program-slug', 'Program description here', 1);
```

### Add Blog Post
```sql
INSERT INTO blog_posts (title, slug, content, excerpt, author_id, is_published, published_at) VALUES
('Post Title', 'post-slug', 'Full content here', 'Short excerpt', 1, 1, NOW());
```

### Add Donation
```sql
INSERT INTO donations (donor_name, donor_email, amount, currency, donation_type, donated_at) VALUES
('Donor Name', 'donor@example.com', 50000, 'RWF', 'one_time', NOW());
```

### Add Impact Metric
```sql
INSERT INTO impact_metrics (metric_name, metric_value, metric_type, description, recorded_at) VALUES
('Families Helped', 100, 'families_helped', 'Total families assisted', CURDATE());
```

## 📊 Useful Queries

### Dashboard Statistics
```sql
-- Total cases
SELECT COUNT(*) FROM cases;

-- Open cases
SELECT COUNT(*) FROM cases WHERE status = 'open';

-- Total donations
SELECT SUM(amount) FROM donations;

-- Recent donations
SELECT * FROM donations ORDER BY donated_at DESC LIMIT 5;

-- Impact summary
SELECT metric_type, SUM(metric_value) as total FROM impact_metrics GROUP BY metric_type;
```

### User Activity
```sql
-- Recent logins
SELECT u.username, a.created_at FROM audit_logs a 
JOIN users u ON a.user_id = u.id 
WHERE a.action = 'login' 
ORDER BY a.created_at DESC LIMIT 10;

-- Failed login attempts
SELECT u.username, COUNT(*) as attempts FROM audit_logs a 
JOIN users u ON a.user_id = u.id 
WHERE a.action = 'failed_login' 
GROUP BY u.username;
```

## 🌐 Production Checklist

```bash
# 1. Update config
nano config/database.php
nano config/config.php

# 2. Update encryption key
nano core/Security.php

# 3. Disable debug mode
nano public/index.php
# Set: ini_set('display_errors', 0);

# 4. Enable HTTPS redirect
nano public/.htaccess
# Uncomment HTTPS redirect lines

# 5. Set permissions
chmod 777 storage/logs/
chmod 755 public/uploads/

# 6. Change admin password
# Login and change via admin panel

# 7. Test everything
# Visit all pages, test all features

# 8. Set up backups
# Add to crontab
```

## 📞 Quick Help

**Can't access admin?**
→ Check you're logged in at `/login`

**Forgot password?**
→ Reset via database (see Security section)

**404 on all pages?**
→ Check `.htaccess` and `mod_rewrite`

**Database error?**
→ Check `config/database.php` credentials

**Permission denied?**
→ `chmod 777 storage/logs/`

**Need to export data?**
→ Use export buttons in admin panel

**Want to add content?**
→ Use admin panel or insert via SQL

## 📚 Documentation

- **README.md** - Full system documentation
- **DEPLOYMENT.md** - Deployment instructions
- **SECURITY.md** - Security checklist
- **TESTING.md** - Testing procedures
- **PROJECT_COMPLETE.md** - Project summary

---

**Need more help?** Check the full documentation files above!
