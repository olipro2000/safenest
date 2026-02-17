# Safe Nest Family - Deployment Guide

## Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache with mod_rewrite enabled
- SSL certificate (for HTTPS)

## Deployment Steps

### 1. Upload Files
Upload all files to your hosting server, typically to `public_html` or `www` directory.

### 2. Configure Database
1. Create a MySQL database:
   ```sql
   CREATE DATABASE safe_nest_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. Import the database schema:
   ```bash
   mysql -u username -p safe_nest_db < database.sql
   ```

3. Update `config/database.php` with your credentials:
   ```php
   'host' => 'localhost',
   'dbname' => 'safe_nest_db',
   'username' => 'your_db_username',
   'password' => 'your_db_password',
   ```

### 3. Configure Application
1. Update `config/config.php`:
   - Set `encryption_key` to a random 32-character string
   - Set `app.url` to your domain
   - Set `app.env` to 'production'
   - Set `app.debug` to false

2. Update `core/Security.php`:
   - Replace the encryption key with your production key

### 4. Set Permissions
```bash
chmod 755 public/
chmod 755 storage/
chmod 777 storage/logs/
chmod 755 public/uploads/
```

### 5. Configure Apache
Ensure `.htaccess` files are in place:
- Root `.htaccess` (redirects to public/)
- `public/.htaccess` (handles routing)

Verify `mod_rewrite` is enabled:
```bash
a2enmod rewrite
service apache2 restart
```

### 6. Enable HTTPS
1. Install SSL certificate (Let's Encrypt recommended)
2. Uncomment HTTPS redirect in `public/.htaccess`:
   ```apache
   RewriteCond %{HTTPS} off
   RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
   ```

### 7. Production Security Settings
Update `public/index.php`:
```php
// Disable error display
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../storage/logs/php-error.log');
```

### 8. Test Installation
1. Visit your domain: `https://yourdomain.com`
2. Test login: `https://yourdomain.com/login`
   - Username: `admin`
   - Password: `Admin@123`
3. **IMPORTANT**: Change default admin password immediately!

## Post-Deployment Checklist

### Security
- [ ] Changed default admin password
- [ ] Updated encryption key in config
- [ ] HTTPS enabled and working
- [ ] Error display disabled in production
- [ ] File permissions set correctly
- [ ] Database credentials secured
- [ ] Removed or secured database.sql file

### Functionality
- [ ] All public pages load correctly
- [ ] Login system works
- [ ] Admin dashboard accessible
- [ ] Case management functional
- [ ] Donation tracking works
- [ ] CSV exports working
- [ ] Contact form submits successfully
- [ ] Audit logs recording actions

### Performance
- [ ] Enable PHP OPcache
- [ ] Configure MySQL query cache
- [ ] Set up regular database backups
- [ ] Configure log rotation

## Backup Strategy

### Database Backup
```bash
# Daily backup
mysqldump -u username -p safe_nest_db > backup_$(date +%Y%m%d).sql

# Automated backup (add to crontab)
0 2 * * * mysqldump -u username -p'password' safe_nest_db > /backups/db_$(date +\%Y\%m\%d).sql
```

### File Backup
```bash
# Backup uploads and logs
tar -czf backup_files_$(date +%Y%m%d).tar.gz public/uploads/ storage/logs/
```

## Troubleshooting

### 404 Errors
- Verify `.htaccess` files exist
- Check Apache `mod_rewrite` is enabled
- Verify `AllowOverride All` in Apache config

### Database Connection Errors
- Verify credentials in `config/database.php`
- Check MySQL service is running
- Verify database user has proper permissions

### Permission Errors
- Ensure `storage/logs/` is writable (777)
- Ensure `public/uploads/` is writable (755)

### Session Issues
- Check PHP session directory is writable
- Verify session settings in `php.ini`

## Maintenance

### Regular Tasks
- Monitor error logs: `storage/logs/error.log`
- Review audit logs in admin panel
- Backup database weekly
- Update PHP and MySQL as needed
- Monitor disk space for uploads

### Security Updates
- Regularly review user accounts
- Monitor failed login attempts
- Review audit logs for suspicious activity
- Keep PHP and MySQL updated

## Support
For technical support, contact: admin@safenestfamily.rw

---
**Safe Nest Family** - Production Ready NGO Management System
