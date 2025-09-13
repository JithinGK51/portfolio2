# 🔐 Hacking-Themed Admin Login System Guide

## 🎯 Overview
A complete admin login system with hacking theme, security features, and secret key management.

## 🚀 Features

### 🎨 Visual Features
- **Matrix Rain Effect**: Animated background with falling characters
- **Terminal Interface**: Command-line style input fields
- **Glowing Effects**: Neon green borders and text effects
- **Scanlines**: Moving scanline overlay for authentic hacker feel
- **Responsive Design**: Works on all screen sizes

### 🔒 Security Features
- **6-Attempt Lockout**: Account locks after 6 failed login attempts
- **8-Hour Lockout Duration**: Account remains locked for 8 hours
- **Secret Key Unlock**: Use secret key to unlock account immediately
- **Password Hashing**: Secure password storage using PHP's password_hash()
- **Session Management**: Proper session handling and cleanup
- **Input Validation**: Sanitized user inputs

### 🔑 Secret Key Management
- **Auto-Generation**: Creates new keys every 7 days
- **Format**: `ADMIN-2024-KEY-001` (year-based with random number)
- **Expiration**: Keys expire after 7 days
- **API Management**: Full CRUD operations via API
- **Dashboard Integration**: Manage keys from admin panel

## 📁 File Structure

```
admin/
├── login.php                    # Hacking-themed login page
├── index.php                    # Admin dashboard (updated)
├── secret_keys_api.php          # Secret key management API
├── reset_password.php           # Password reset API
├── logout.php                   # Logout handler
├── test_login_system.php        # Test suite
└── generate_secret_key_cron.php # Auto-generation script
```

## 🗄️ Database Tables

### Users Table
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Secret Keys Table
```sql
CREATE TABLE secret_keys (
    id INT AUTO_INCREMENT PRIMARY KEY,
    key_value VARCHAR(255) UNIQUE NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NOT NULL
);
```

## 🎮 How to Use

### 1. Access the Login Page
Visit: `http://your-domain.com/portfolio/admin/login.php`

### 2. Default Credentials
- **Email**: `admin@portfolio.com`
- **Password**: `admin123`

### 3. Login Process
1. Enter email and password
2. If correct, redirect to admin dashboard
3. If incorrect, attempt counter increases
4. After 6 failed attempts, account locks for 8 hours

### 4. Unlocking Account
1. When locked, secret key field appears
2. Enter a valid secret key to unlock immediately
3. Secret keys are shown in admin dashboard

### 5. Admin Dashboard Features
- **Secret Keys Management**: View, create, deactivate keys
- **Password Reset**: Change admin password
- **Image Cleanup**: Remove orphaned images
- **Content Management**: Manage portfolio content

## 🔧 Configuration

### 1. Database Setup
The system automatically creates tables and default data on first run.

### 2. Secret Key Auto-Generation
Set up a cron job to run every 7 days:
```bash
# Add to crontab
0 0 * * 0 php /path/to/portfolio/admin/generate_secret_key_cron.php
```

### 3. Security Settings
- **Max Attempts**: 6 (configurable in login.php)
- **Lockout Duration**: 8 hours (configurable in login.php)
- **Key Expiration**: 7 days (configurable in functions.php)

## 🧪 Testing

### 1. Run Test Suite
Visit: `http://your-domain.com/portfolio/admin/test_login_system.php`

### 2. Manual Testing
1. **Normal Login**: Test with correct credentials
2. **Failed Login**: Test with wrong password 6 times
3. **Lockout**: Verify account locks after 6 attempts
4. **Secret Key Unlock**: Test unlocking with secret key
5. **Password Reset**: Test password change from dashboard
6. **Key Management**: Test creating and deactivating keys

## 🎨 Customization

### 1. Visual Theme
Edit `admin/login.php` to modify:
- Colors (search for color codes)
- Animations (CSS keyframes)
- Fonts (Google Fonts import)
- Effects (Matrix rain, scanlines)

### 2. Security Settings
Edit `admin/login.php` to modify:
- `$maxAttempts = 6;` (max login attempts)
- `$lockoutTime = 28800;` (lockout duration in seconds)

### 3. Secret Key Format
Edit `includes/functions.php` in `generateSecretKey()`:
```php
return "ADMIN-{$year}-KEY-{$random}";
```

## 🔍 Troubleshooting

### 1. Login Not Working
- Check database connection
- Verify user exists in database
- Check password hash format
- Enable error logging

### 2. Secret Keys Not Working
- Check secret_keys table exists
- Verify key expiration dates
- Check is_active status
- Run test suite

### 3. Session Issues
- Check PHP session configuration
- Verify session_start() calls
- Check session storage permissions

## 📊 API Endpoints

### Secret Keys API (`admin/secret_keys_api.php`)
- **GET**: Retrieve all active secret keys
- **POST**: Create new secret key (`action=create`)
- **POST**: Deactivate key (`action=deactivate&key_id=X`)

### Reset Password API (`admin/reset_password.php`)
- **POST**: Reset admin password (`new_password=XXX`)

## 🛡️ Security Best Practices

1. **Change Default Password**: Immediately change admin password
2. **Secure Secret Keys**: Store secret keys securely
3. **Regular Key Rotation**: Use cron job for automatic generation
4. **Monitor Logs**: Check error logs regularly
5. **HTTPS**: Use HTTPS in production
6. **Backup**: Regular database backups

## 🚀 Production Deployment

1. **Database**: Ensure MySQL/MariaDB is running
2. **PHP**: Version 7.4+ required
3. **Permissions**: Set proper file permissions
4. **Cron Job**: Set up secret key auto-generation
5. **SSL**: Enable HTTPS for security
6. **Monitoring**: Set up error monitoring

## 📞 Support

If you encounter any issues:
1. Run the test suite first
2. Check error logs
3. Verify database connection
4. Test with default credentials
5. Check file permissions

---

**Your hacking-themed admin login system is now fully functional!** 🎉
