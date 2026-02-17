# Safe Nest Family - NGO Management Platform

A production-ready website and internal management system for Safe Nest Family, built with pure PHP, MySQL, and MVC architecture.

## Features

### Public Website
- **Dynamic Content**: Pages, Programs, and Blog posts managed via Admin
- **Donations**: Donation information and tracking
- **Contact Form**: Secure contact form with CSRF protection and validation
- **Responsive Design**: Modern, mobile-friendly interface
- **SEO Friendly**: Clean URLs and proper meta tags

### Admin Dashboard
- **Authentication**: Secure login with password hashing and session management
- **Role-Based Access**: Super Admin, Admin, Counselor, Viewer roles
- **User Management**: Add/Edit users and assign roles
- **Case Management**: Securely track cases with **AES-256 encryption** for sensitive notes
- **Content Management**: Manage Programs and Blog posts
- **Impact Tracking**: Track donations and impact metrics
- **Audit Logging**: Complete history of all user actions with IP tracking
- **Reports**: Export cases, donations, and metrics to CSV

## Architecture
- **Language**: Pure PHP 7.4+ (No frameworks)
- **Database**: MySQL with PDO (Secure singleton pattern)
- **Pattern**: Custom MVC (Model-View-Controller)
- **Security**: 
  - CSRF Protection on all forms
  - XSS Prevention (Output escaping everywhere)
  - SQL Injection Prevention (Prepared statements only)
  - AES-256 Encrypted Data Storage
  - Secure Session Management
  - Failed Login Attempt Tracking
  - Comprehensive Audit Logging

## Installation

See [DEPLOYMENT.md](DEPLOYMENT.md) for detailed production setup.

### Quick Local Dev Setup
1. Import `database.sql` to your local MySQL:
   ```bash
   mysql -u root -p < database.sql
   ```

2. Configure `config/database.php` with your credentials:
   ```php
   'host' => 'localhost',
   'dbname' => 'safe_nest_db',
   'username' => 'root',
   'password' => '',
   ```

3. Serve from `public/` directory:
   ```bash
   # Option 1: PHP built-in server
   php -S localhost:8000 -t public
   
   # Option 2: XAMPP/WAMP
   # Access via http://localhost/cd/public/
   ```

4. Login at `http://localhost:8000/login`
   - Username: `admin`
   - Password: `Admin@123`
   - **Change this immediately in production!**

## Directory Structure
```
/
├── app/
│   ├── controllers/     # Application controllers
│   ├── models/          # Database models
│   └── views/           # View templates
│       ├── admin/       # Admin panel views
│       ├── home/        # Public website views
│       └── layouts/     # Layout templates
├── config/
│   ├── config.php       # Application configuration
│   └── database.php     # Database credentials
├── core/
│   ├── Auth.php         # Authentication system
│   ├── Controller.php   # Base controller
│   ├── CSRF.php         # CSRF protection
│   ├── CSVExporter.php  # CSV export utility
│   ├── Database.php     # Database singleton
│   ├── Helpers.php      # Helper functions
│   ├── Middleware.php   # Route protection
│   ├── Model.php        # Base model
│   ├── Router.php       # URL routing
│   └── Security.php     # Encryption & validation
├── public/
│   ├── assets/          # CSS, JS, images
│   ├── uploads/         # User uploads
│   ├── .htaccess        # Apache rewrite rules
│   └── index.php        # Application entry point
├── storage/
│   └── logs/            # Application logs
├── database.sql         # Database schema + sample data
├── DEPLOYMENT.md        # Production deployment guide
├── SECURITY.md          # Security checklist
└── README.md            # This file
```

## User Roles

| Role | Permissions |
|------|-------------|
| **Super Admin** | Full access to everything including user management and audit logs |
| **Admin** | Manage content, cases, programs, blog, donations, impact metrics |
| **Counselor** | View and manage cases, view donations |
| **Viewer** | Read-only access to dashboard and cases |

## Key Features Explained

### Case Management
- Create and track cases with unique case numbers
- Assign cases to counselors
- Track case status (Open, In Progress, Closed, Follow-up)
- Set priority levels (Low, Medium, High, Urgent)
- **Encrypted notes** using AES-256 encryption
- Export cases to CSV

### Donation Tracking
- Record donations with donor information
- Track donation types (One-time, Monthly, Annual)
- Multiple currency support
- Payment method tracking
- Export donations to CSV
- Dashboard statistics

### Impact Metrics
- Track various impact types:
  - Families Helped
  - Children Protected
  - Counseling Sessions
  - Programs Run
- Date-based tracking
- Dashboard visualization
- CSV export

### Audit Logging
- All user actions logged
- IP address tracking
- Timestamp for every action
- Searchable and exportable
- Super Admin only access

## Security Features

### Authentication
- Password hashing with `password_hash()` (bcrypt)
- Session regeneration on login
- Account lockout after 5 failed attempts
- Secure session configuration
- Logout with complete session destruction

### Data Protection
- **AES-256 encryption** for sensitive case notes
- All database queries use prepared statements
- Output escaping on all user-generated content
- CSRF tokens on all forms
- Input sanitization and validation

### Infrastructure
- `.htaccess` security headers
- Directory browsing disabled
- PHP execution disabled in uploads
- Error logging (not displayed to users)
- Secure file permissions

## API Endpoints

### Public Routes
- `GET /` - Home page
- `GET /about` - About page
- `GET /programs` - Programs listing
- `GET /impact` - Impact metrics
- `GET /blog` - Blog listing
- `GET /blog/{slug}` - Single blog post
- `GET /contact` - Contact form
- `POST /contact` - Submit contact form
- `GET /donate` - Donation information

### Authentication
- `GET /login` - Login page
- `POST /login` - Process login
- `GET /logout` - Logout

### Admin Routes (Protected)
- `GET /admin` - Dashboard
- `GET /admin/users` - User management
- `GET /admin/cases` - Case management
- `GET /admin/cases/export` - Export cases CSV
- `GET /admin/programs` - Program management
- `GET /admin/blog` - Blog management
- `GET /admin/donations` - Donation management
- `GET /admin/donations/export` - Export donations CSV
- `GET /admin/impact` - Impact metrics
- `GET /admin/impact/export` - Export metrics CSV
- `GET /admin/audit-logs` - Audit logs (Super Admin only)

## Database Schema

### Tables
- `users` - System users with roles
- `audit_logs` - Action logging
- `pages` - CMS pages
- `programs` - Program listings
- `blog_posts` - Blog content
- `cases` - Case management (with encrypted notes)
- `donations` - Donation tracking
- `impact_metrics` - Impact data
- `contact_submissions` - Contact form submissions

## Configuration

### Database (`config/database.php`)
```php
return [
    'host' => 'localhost',
    'dbname' => 'safe_nest_db',
    'username' => 'your_username',
    'password' => 'your_password',
    'charset' => 'utf8mb4',
];
```

### Application (`config/config.php`)
```php
return [
    'app' => [
        'env' => 'production',
        'debug' => false,
    ],
    'security' => [
        'encryption_key' => 'your-32-char-key',
    ],
];
```

## Production Deployment

1. **Upload files** to your hosting
2. **Import database** from `database.sql`
3. **Configure** `config/database.php`
4. **Update encryption key** in `core/Security.php`
5. **Set permissions**: `chmod 777 storage/logs/`
6. **Enable HTTPS** and update `.htaccess`
7. **Change default admin password**
8. **Test all functionality**

See [DEPLOYMENT.md](DEPLOYMENT.md) for complete instructions.

## Security Checklist

Before going live:
- [ ] Change default admin password
- [ ] Update encryption key
- [ ] Enable HTTPS
- [ ] Disable error display
- [ ] Set proper file permissions
- [ ] Remove/secure database.sql
- [ ] Configure backups
- [ ] Review [SECURITY.md](SECURITY.md)

## Backup & Maintenance

### Database Backup
```bash
mysqldump -u username -p safe_nest_db > backup.sql
```

### File Backup
```bash
tar -czf backup.tar.gz public/uploads/ storage/logs/
```

### Log Monitoring
- Check `storage/logs/error.log` regularly
- Review audit logs in admin panel
- Monitor failed login attempts

## Troubleshooting

### 404 Errors
- Verify `.htaccess` files exist
- Check `mod_rewrite` is enabled
- Verify `AllowOverride All` in Apache config

### Database Connection
- Check credentials in `config/database.php`
- Verify MySQL is running
- Check user permissions

### Permission Errors
- Ensure `storage/logs/` is writable (777)
- Ensure `public/uploads/` is writable (755)

## Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Server**: Apache with mod_rewrite
- **Encryption**: OpenSSL (AES-256-CBC)
- **Session**: Native PHP sessions
- **Architecture**: Custom MVC

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers

## License

Proprietary - Safe Nest Family

## Support

For technical support:
- Email: admin@safenestfamily.rw
- Documentation: See DEPLOYMENT.md and SECURITY.md

---

**Safe Nest Family** - Building stronger families in Rwanda.

**Version**: 1.0.0  
**Last Updated**: 2024  
**Status**: Production Ready ✅
