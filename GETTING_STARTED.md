# 🚀 Getting Started - Safe Nest Family

## Welcome!

You now have a complete, production-ready NGO management system. Follow these steps to get started.

## ⚡ Quick Start (5 Minutes)

### Step 1: Import Database
Open your terminal/command prompt and run:

```bash
# Navigate to project directory
cd c:\xampp\htdocs\cd

# Import database
mysql -u root -p < database.sql
# Enter your MySQL password when prompted
```

### Step 2: Configure Database Connection
Edit `config/database.php`:

```php
return [
    'host' => 'localhost',
    'dbname' => 'safe_nest_db',
    'username' => 'root',        // Change if needed
    'password' => '',            // Add your MySQL password
    'charset' => 'utf8mb4',
];
```

### Step 3: Start Your Server

**Option A: XAMPP (Recommended for Windows)**
1. Open XAMPP Control Panel
2. Start Apache
3. Start MySQL
4. Visit: `http://localhost/cd/public/`

**Option B: PHP Built-in Server**
```bash
cd public
php -S localhost:8000
# Visit: http://localhost:8000
```

### Step 4: Login
1. Go to: `http://localhost/cd/public/login`
2. Username: `admin`
3. Password: `Admin@123`
4. Click "Login"

### Step 5: Explore!
You're in! Explore the admin dashboard and all features.

## 🎯 What You Can Do Now

### Public Website
- ✅ View home page with programs
- ✅ Read about the organization
- ✅ Browse programs
- ✅ See impact metrics
- ✅ Read blog posts
- ✅ Submit contact form
- ✅ View donation information

### Admin Dashboard
- ✅ View dashboard statistics
- ✅ Manage users (Super Admin/Admin)
- ✅ Track cases with encrypted notes
- ✅ Manage programs
- ✅ Create/edit blog posts
- ✅ Track donations
- ✅ Record impact metrics
- ✅ View audit logs (Super Admin)
- ✅ Export data to CSV

## 📊 Sample Data Included

The system comes with sample data:
- 1 admin user
- 3 programs
- 2 blog posts
- 3 donations
- 4 impact metrics

You can modify or delete this data as needed.

## 🔐 Important Security Steps

### 1. Change Admin Password (CRITICAL!)
1. Login as admin
2. Go to User Management
3. Change password from `Admin@123` to something secure

Or via database:
```sql
-- Generate new password hash
php -r "echo password_hash('YourNewPassword', PASSWORD_DEFAULT);"

-- Update in database
UPDATE users SET password = 'HASH_FROM_ABOVE' WHERE username = 'admin';
```

### 2. Update Encryption Key
Edit `core/Security.php` line 3:
```php
private static $encryptionKey = 'your-new-32-character-key-here';
```

Generate a secure key:
```php
php -r "echo bin2hex(random_bytes(16));"
```

### 3. Set Proper Permissions
```bash
# Make logs writable
chmod 777 storage/logs/

# Or on Windows via File Explorer:
# Right-click storage/logs > Properties > Security > Edit > Allow Full Control
```

## 📚 Learn the System

### Explore Admin Features

**Dashboard** (`/admin`)
- View key statistics
- Recent donations
- Impact metrics summary

**User Management** (`/admin/users`)
- View all users
- See roles and status
- Check last login times

**Case Management** (`/admin/cases`)
- Track client cases
- Assign to counselors
- Export to CSV
- Notes are encrypted!

**Programs** (`/admin/programs`)
- Manage program listings
- Activate/deactivate programs
- Edit descriptions

**Blog** (`/admin/blog`)
- Create blog posts
- Publish/unpublish
- Manage content

**Donations** (`/admin/donations`)
- Track all donations
- View totals
- Export reports

**Impact Metrics** (`/admin/impact`)
- Record impact data
- Track over time
- Export metrics

**Audit Logs** (`/admin/audit-logs`)
- View all user actions
- Track logins/logouts
- Monitor system activity

## 🎓 Common Tasks

### Add a New User
```sql
INSERT INTO users (username, email, password, full_name, role) VALUES
('newuser', 'user@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'User Name', 'admin');
```
Password will be: `Admin@123` (change after first login)

### Add a Program
```sql
INSERT INTO programs (title, slug, description, is_active) VALUES
('New Program', 'new-program', 'Program description here', 1);
```

### Add a Blog Post
```sql
INSERT INTO blog_posts (title, slug, content, excerpt, author_id, is_published, published_at) VALUES
('Post Title', 'post-slug', 'Full content', 'Short excerpt', 1, 1, NOW());
```

### Record a Donation
```sql
INSERT INTO donations (donor_name, donor_email, amount, currency, donation_type, donated_at) VALUES
('Donor Name', 'donor@example.com', 50000, 'RWF', 'one_time', NOW());
```

### Add Impact Metric
```sql
INSERT INTO impact_metrics (metric_name, metric_value, metric_type, description, recorded_at) VALUES
('Families Helped', 25, 'families_helped', 'Q1 2024', CURDATE());
```

## 🐛 Troubleshooting

### Can't Access Website
- Check XAMPP Apache is running
- Verify URL: `http://localhost/cd/public/`
- Check `.htaccess` files exist

### Database Connection Error
- Verify MySQL is running
- Check credentials in `config/database.php`
- Ensure database `safe_nest_db` exists

### 404 on All Pages
- Check `.htaccess` in public folder
- Verify Apache `mod_rewrite` is enabled
- Check `AllowOverride All` in Apache config

### Can't Login
```sql
-- Reset admin password
UPDATE users SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', failed_login_attempts = 0 WHERE username = 'admin';
```

### Permission Errors
```bash
# Make logs writable
chmod 777 storage/logs/
```

## 📖 Documentation

Read these files for detailed information:

1. **README.md** - Complete system overview and features
2. **DEPLOYMENT.md** - Production deployment instructions
3. **SECURITY.md** - Security checklist and best practices
4. **TESTING.md** - Testing and validation procedures
5. **QUICK_REFERENCE.md** - Quick commands and SQL queries

## 🎯 Next Steps

### For Development
1. ✅ Explore all admin features
2. ✅ Add your own content
3. ✅ Customize as needed
4. ✅ Test all functionality

### For Production
1. ✅ Follow DEPLOYMENT.md
2. ✅ Complete SECURITY.md checklist
3. ✅ Set up HTTPS
4. ✅ Configure backups
5. ✅ Change all default passwords
6. ✅ Update encryption keys

## 💡 Tips

- **Backup regularly**: Database and uploads
- **Monitor logs**: Check `storage/logs/error.log`
- **Review audit logs**: Track user activity
- **Keep updated**: PHP and MySQL versions
- **Test before production**: Use staging environment

## 🆘 Need Help?

1. Check documentation files
2. Review error logs
3. Check QUICK_REFERENCE.md for common tasks
4. Verify database connection
5. Check file permissions

## 🎉 You're Ready!

Your Safe Nest Family system is fully functional and ready to use. Start by:

1. ✅ Logging in
2. ✅ Exploring the dashboard
3. ✅ Adding your content
4. ✅ Customizing as needed

**Enjoy your new NGO management system!**

---

**Safe Nest Family** - Building stronger families in Rwanda.

For questions: See documentation files or check QUICK_REFERENCE.md
