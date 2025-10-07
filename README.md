# 💰 Home Finance Manager

A complete web-based personal finance management system built with PHP and MySQL. Track your expenses, manage assets and liabilities, and monitor your financial health with beautiful visualizations.

![Version](https://img.shields.io/badge/version-1.0.0-blue)
![PHP](https://img.shields.io/badge/PHP-7.4+-purple)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-orange)
![License](https://img.shields.io/badge/license-MIT-green)

---

## 📋 Table of Contents

- [Features](#features)
- [Screenshots](#screenshots)
- [Requirements](#requirements)
- [Installation](#installation)
- [File Structure](#file-structure)
- [Usage Guide](#usage-guide)
- [Security](#security)
- [API Reference](#api-reference)
- [Troubleshooting](#troubleshooting)
- [Contributing](#contributing)
- [License](#license)

---

## ✨ Features

### 📊 Financial Tracking
- **Expense Management** - Track income and expenses by category
- **Asset Management** - Monitor all your assets (property, investments, cash)
- **Liability Management** - Track loans, credit cards, and debts
- **Net Worth Calculation** - Automatic calculation of total net worth
- **Monthly Tracking** - Separate data for each month

### 📈 Analytics & Reports
- **Category Breakdown** - Visual breakdown of expenses by category
- **Trend Analysis** - Charts showing net worth and expense trends
- **Monthly Comparison** - Compare data across multiple months
- **Historical Data** - View and analyze past months

### 👥 User Management
- **Multi-User Support** - Admin and regular user roles
- **Secure Authentication** - Password hashing with bcrypt
- **Role-Based Access** - Admin-only features protected
- **Activity Logging** - Track user actions and logins

### 🎨 Master Templates
- **Expense Templates** - Pre-define recurring expenses
- **Asset Templates** - Standard asset categories
- **Liability Templates** - Common liability types
- **One-Click Month Creation** - Create new months from templates

### 🎯 User Experience
- **Beautiful UI** - Modern gradient design with smooth animations
- **Responsive Design** - Works on desktop, tablet, and mobile
- **Intuitive Navigation** - Tab-based interface
- **Real-time Updates** - Instant calculations and updates

---

## 📸 Screenshots

### Dashboard
![Dashboard](docs/screenshots/dashboard.png)
*Main dashboard showing expenses, assets, and net worth*

### Admin Panel
![Admin Panel](docs/screenshots/admin.png)
*Manage all financial data with easy-to-use forms*

### Templates
![Templates](docs/screenshots/templates.png)
*Create and manage master templates*

---

## 🔧 Requirements

### Server Requirements
- **PHP**: 7.4 or higher
- **MySQL**: 5.7 or higher
- **Apache/Nginx**: Web server with mod_rewrite
- **Extensions**: PDO, PDO_MySQL, JSON, Session

### Browser Requirements
- Modern browser (Chrome, Firefox, Safari, Edge)
- JavaScript enabled
- Cookies enabled

---

## 🚀 Installation

### Method 1: Quick Install (Recommended)

1. **Download & Extract**
   ```bash
   cd C:\xampp\htdocs
   # Extract expense-manager folder here
   ```

2. **Access Installer**
   ```
   http://localhost/expense-manager/organize-tests.php
   ```
   
3. **Follow Wizard**
   - Enter database credentials
   - Import database structure
   - Create admin account
   - Complete!

### Method 2: Manual Installation

1. **Create Database**
   ```sql
   CREATE DATABASE home_finance CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. **Import SQL Files**
   - Import `sql/database.sql`
   - Import `sql/users.sql`
   - Import `sql/templates.sql`

3. **Configure Application**
   - Edit `includes/config.php`
   - Set database credentials
   - Set application name and currency

4. **Set Permissions**
   ```bash
   chmod 755 includes/
   chmod 644 includes/config.php
   ```

5. **Access Application**
   ```
   http://localhost/expense-manager/login.php
   ```

---

## 📁 File Structure

```
expense-manager/
│
├── index.php                    # Main dashboard
├── login.php                    # Login page
├── logout.php                   # Logout handler
├── reset-data.php              # Database reset utility
├── organize-tests.php          # Test file organizer
│
├── pages/                       # Application pages
│   ├── admin.php               # Admin panel (CRUD operations)
│   ├── templates.php           # Master templates management
│   └── users.php               # User management (admin only)
│
├── includes/                    # PHP libraries
│   ├── config.php              # Configuration file
│   ├── auth.php                # Authentication functions
│   ├── db.php                  # Database functions
│   └── data-monthly.php        # Session-based data (backup)
│
├── assets/                      # Static assets
│   ├── css/
│   │   ├── styles.css          # Main stylesheet
│   │   └── admin-styles.css    # Admin panel styles
│   └── js/
│       ├── script.js           # Main JavaScript
│       └── admin-script.js     # Admin panel JavaScript
│
├── sql/                         # Database files
│   ├── database.sql            # Main database structure
│   ├── users.sql               # Users table
│   └── templates.sql           # Templates structure
│
├── docs/                        # Documentation
│   ├── README.md               # This file
│   ├── QUICK_START.md          # Quick start guide
│   ├── AUTH_SETUP.md           # Authentication setup
│   └── TEMPLATES_GUIDE.md      # Templates guide
│
└── tests/                       # Test files (optional)
    └── (test and debug files)
```

---

## 📖 Usage Guide

### Getting Started

1. **Login**
   ```
   URL: http://localhost/expense-manager/login.php
   Username: admin
   Password: admin123
   ```

2. **Change Password**
   - Go to User Management
   - Edit admin user
   - Set new secure password

### Managing Expenses

#### Add Expense
1. Go to Admin Panel
2. Click "Manage Expenses" tab
3. Click "+ Add Expense"
4. Fill in details:
   - Name (e.g., "Groceries")
   - Amount (e.g., 5000)
   - Category (e.g., "Food")
   - Type (Income/Expense)
5. Click "Save"

#### Edit Expense
1. Find expense in table
2. Click edit icon (✏️)
3. Modify details
4. Click "Save"

#### Delete Expense
1. Find expense in table
2. Click delete icon (🗑️)
3. Confirm deletion

### Managing Assets

#### Add Asset
1. Go to Admin Panel
2. Click "Manage Assets" tab
3. Click "+ Add Asset"
4. Fill in details:
   - Name (e.g., "House")
   - Value (e.g., 5000000)
   - Category (e.g., "Real Estate")
5. Click "Save"

### Managing Liabilities

#### Add Liability
1. Go to Admin Panel
2. Click "Manage Liabilities" tab
3. Click "+ Add Liability"
4. Fill in details:
   - Name (e.g., "Home Loan")
   - Amount (e.g., 2500000)
   - Category (e.g., "Loan")
   - Interest Rate (e.g., 8.5)
5. Click "Save"

### Using Templates

#### Create Templates
1. Go to Templates page
2. Click "+ Add Template"
3. Define default categories and values
4. Save templates

#### Create Month from Templates
1. Go to Templates page
2. Select month in "Quick Create"
3. Click "Create Month from Templates"
4. All templates copied to new month!

### Viewing Reports

#### Dashboard
- View current month summary
- See expense breakdown by category
- Check net worth

#### History
- Click "History" tab
- View monthly comparison table
- See trend charts

---

## 🔒 Security

### Authentication
- **Password Hashing**: Bcrypt with cost factor 10
- **Session Management**: Secure PHP sessions
- **CSRF Protection**: Ready for implementation
- **SQL Injection**: PDO prepared statements

### Access Control
- **Role-Based**: Admin and User roles
- **Page Protection**: Login required for all pages
- **Admin-Only**: Sensitive features protected
- **Activity Logging**: All actions logged

### Best Practices
1. **Change Default Passwords** immediately
2. **Use Strong Passwords** (min 8 characters, mixed case, numbers)
3. **Enable HTTPS** in production
4. **Regular Backups** of database
5. **Update PHP** to latest version
6. **Restrict File Permissions** (644 for files, 755 for directories)

### Production Checklist
- [ ] Change all default passwords
- [ ] Enable HTTPS/SSL
- [ ] Set secure session settings
- [ ] Disable error display
- [ ] Enable error logging
- [ ] Remove test files
- [ ] Set proper file permissions
- [ ] Configure database backups
- [ ] Add .htaccess security rules
- [ ] Update config.php with production values

---

## 🔌 API Reference

### Authentication Functions

#### `loginUser($username, $password)`
Authenticate user and create session.
```php
$result = loginUser('admin', 'password');
if ($result['success']) {
    // Login successful
}
```

#### `logoutUser()`
Destroy session and logout user.
```php
logoutUser();
```

#### `isLoggedIn()`
Check if user is logged in.
```php
if (isLoggedIn()) {
    // User is logged in
}
```

#### `isAdmin()`
Check if user has admin role.
```php
if (isAdmin()) {
    // User is admin
}
```

#### `requireLogin()`
Require login, redirect if not authenticated.
```php
requireLogin(); // Redirects to login if not logged in
```

#### `requireAdmin()`
Require admin access, redirect if not admin.
```php
requireAdmin(); // Redirects if not admin
```

### Database Functions

#### Expenses

```php
// Add expense
addExpense($name, $amount, $category, $type, $month);

// Update expense
updateExpense($id, $name, $amount, $category, $type);

// Delete expense
deleteExpense($id);

// Get expenses by month
$expenses = getExpensesByMonth('2025-10');

// Get total expenses
$total = getTotalExpensesByMonth('2025-10');

// Get expenses by category
$breakdown = getExpensesByCategoryByMonth('2025-10');
```

#### Assets

```php
// Add asset
addAsset($name, $value, $category, $month);

// Update asset
updateAsset($id, $name, $value, $category);

// Delete asset
deleteAsset($id);

// Get assets by month
$assets = getAssetsByMonth('2025-10');

// Get total assets
$total = getTotalAssetsByMonth('2025-10');
```

#### Liabilities

```php
// Add liability
addLiability($name, $amount, $category, $interest_rate, $month);

// Update liability
updateLiability($id, $name, $amount, $category, $interest_rate);

// Delete liability
deleteLiability($id);

// Get liabilities by month
$liabilities = getLiabilitiesByMonth('2025-10');

// Get total liabilities
$total = getTotalLiabilitiesByMonth('2025-10');
```

#### Calculations

```php
// Get net worth
$netWorth = getNetWorthByMonth('2025-10');

// Get monthly comparison
$comparison = getMonthlyComparison();

// Get available months
$months = getAvailableMonths();

// Check if month has data
$hasData = monthHasData('2025-10');
```

---

## 🐛 Troubleshooting

### Common Issues

#### Cannot Login
**Problem**: Invalid username or password

**Solutions**:
1. Check credentials (default: admin/admin123)
2. Reset password via phpMyAdmin
3. Run `pages/setup-users.php` to reset

#### Database Connection Failed
**Problem**: Cannot connect to MySQL

**Solutions**:
1. Check MySQL is running
2. Verify credentials in `includes/config.php`
3. Check database exists
4. Test connection with `tests/test-connection.php`

#### Page Not Found (404)
**Problem**: Pages not loading

**Solutions**:
1. Check file paths are correct
2. Verify .htaccess is working
3. Enable mod_rewrite in Apache
4. Check file permissions

#### Blank Page
**Problem**: White screen, no content

**Solutions**:
1. Enable error display in php.ini
2. Check PHP error logs
3. Verify all required files exist
4. Check file permissions

#### Charts Not Showing
**Problem**: Trend charts not displaying

**Solutions**:
1. Add data for multiple months
2. Check JavaScript console for errors
3. Verify data exists in database
4. Clear browser cache

### Error Messages

#### "Access Denied"
- You need admin privileges
- Login with admin account
- Check user role in database

#### "Month has no data"
- No data for selected month
- Add data via Admin Panel
- Or create from templates

#### "Failed to add/update"
- Check database connection
- Verify data format
- Check required fields
- Review error logs

---

## 📊 Database Schema

### Tables

#### `expenses`
```sql
id INT PRIMARY KEY AUTO_INCREMENT
name VARCHAR(100)
amount DECIMAL(10,2)
category VARCHAR(50)
type ENUM('income', 'expense')
month VARCHAR(7)  -- Format: YYYY-MM
description TEXT
created_at TIMESTAMP
```

#### `assets`
```sql
id INT PRIMARY KEY AUTO_INCREMENT
name VARCHAR(100)
value DECIMAL(12,2)
category VARCHAR(50)
month VARCHAR(7)
description TEXT
created_at TIMESTAMP
```

#### `liabilities`
```sql
id INT PRIMARY KEY AUTO_INCREMENT
name VARCHAR(100)
amount DECIMAL(12,2)
category VARCHAR(50)
interest_rate DECIMAL(5,2)
month VARCHAR(7)
description TEXT
created_at TIMESTAMP
```

#### `users`
```sql
id INT PRIMARY KEY AUTO_INCREMENT
username VARCHAR(50) UNIQUE
email VARCHAR(100) UNIQUE
password VARCHAR(255)  -- Bcrypt hash
full_name VARCHAR(100)
role ENUM('admin', 'user')
is_active TINYINT(1)
created_at TIMESTAMP
last_login TIMESTAMP
```

#### `expense_templates`
```sql
id INT PRIMARY KEY AUTO_INCREMENT
name VARCHAR(100)
amount DECIMAL(10,2)
category VARCHAR(50)
type ENUM('income', 'expense')
sort_order INT
is_active TINYINT(1)
```

#### `asset_templates`
```sql
id INT PRIMARY KEY AUTO_INCREMENT
name VARCHAR(100)
value DECIMAL(12,2)
category VARCHAR(50)
sort_order INT
is_active TINYINT(1)
```

#### `liability_templates`
```sql
id INT PRIMARY KEY AUTO_INCREMENT
name VARCHAR(100)
amount DECIMAL(12,2)
category VARCHAR(50)
interest_rate DECIMAL(5,2)
sort_order INT
is_active TINYINT(1)
```

#### `activity_log`
```sql
id INT PRIMARY KEY AUTO_INCREMENT
user_id INT
action VARCHAR(100)
description TEXT
ip_address VARCHAR(45)
created_at TIMESTAMP
```

---

## 🎨 Customization

### Change Currency
Edit `includes/config.php`:
```php
define('CURRENCY_SYMBOL', '₹');  // Change to $, €, £, etc.
```

### Change App Name
Edit `includes/config.php`:
```php
define('APP_NAME', 'Your App Name');
```

### Customize Colors
Edit `assets/css/styles.css`:
```css
:root {
    --primary-color: #4f46e5;      /* Main color */
    --secondary-color: #7c3aed;    /* Secondary color */
    --success-color: #10b981;      /* Success color */
    --danger-color: #ef4444;       /* Danger color */
}
```

### Add Custom Categories
1. Go to Admin Panel
2. Add expenses with new categories
3. Categories auto-populate in dropdowns

### Modify Templates
1. Go to Templates page
2. Add/Edit/Delete templates
3. Set default values
4. Organize with sort order

---

## 🔄 Backup & Restore

### Backup Database
```bash
# Via command line
mysqldump -u root -p home_finance > backup.sql

# Via phpMyAdmin
1. Select home_finance database
2. Click "Export"
3. Choose "Quick" method
4. Click "Go"
```

### Restore Database
```bash
# Via command line
mysql -u root -p home_finance < backup.sql

# Via phpMyAdmin
1. Select home_finance database
2. Click "Import"
3. Choose backup.sql file
4. Click "Go"
```

### Backup Files
```bash
# Create zip archive
zip -r expense-manager-backup.zip expense-manager/

# Exclude unnecessary files
zip -r backup.zip expense-manager/ -x "*/tests/*" "*.log"
```

---

## 🚀 Deployment

### Production Deployment

1. **Prepare Files**
   ```bash
   # Remove test files
   rm -rf tests/
   
   # Remove setup files
   rm organize-tests.php
   rm reset-data.php
   ```

2. **Configure Server**
   - Enable HTTPS/SSL
   - Set PHP memory limit
   - Configure session settings
   - Enable OPcache

3. **Secure Application**
   - Change all passwords
   - Update config.php
   - Set file permissions
   - Add security headers

4. **Test Everything**
   - Login functionality
   - CRUD operations
   - Reports and charts
   - User management

### Server Configuration

#### Apache .htaccess
```apache
# Enable rewrite engine
RewriteEngine On

# Force HTTPS
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Protect sensitive files
<FilesMatch "^(config\.php|\.env)$">
    Order allow,deny
    Deny from all
</FilesMatch>

# Security headers
Header set X-Content-Type-Options "nosniff"
Header set X-Frame-Options "SAMEORIGIN"
Header set X-XSS-Protection "1; mode=block"
```

#### PHP Configuration
```ini
; php.ini settings
display_errors = Off
log_errors = On
error_log = /path/to/error.log
session.cookie_httponly = 1
session.cookie_secure = 1
session.use_strict_mode = 1
upload_max_filesize = 10M
post_max_size = 10M
memory_limit = 256M
```

---

## 📝 Changelog

### Version 1.0.0 (2025-01-04)
- ✅ Initial release
- ✅ Expense, Asset, Liability management
- ✅ User authentication system
- ✅ Master templates feature
- ✅ Monthly tracking
- ✅ Trend charts and analytics
- ✅ Responsive design
- ✅ Role-based access control

---

## 🤝 Contributing

Contributions are welcome! Please follow these guidelines:

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

### Code Style
- Follow PSR-12 coding standards
- Use meaningful variable names
- Comment complex logic
- Write clean, readable code

---

## 📄 License

This project is licensed under the MIT License.

```
MIT License

Copyright (c) 2025 Home Finance Manager

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

---

## 📞 Support

### Documentation
- [Quick Start Guide](docs/QUICK_START.md)
- [Authentication Setup](docs/AUTH_SETUP.md)
- [Templates Guide](docs/TEMPLATES_GUIDE.md)

### Resources
- GitHub Issues: Report bugs and request features
- Email Support: support@example.com
- Documentation: Full docs in `/docs` folder

---

## 🙏 Acknowledgments

- Font Awesome for icons
- Google Fonts for typography
- PHP community for excellent documentation
- MySQL for reliable database

---

## 📈 Roadmap

### ✅ Recently Added Features (v2.0.0)
- ✅ **Financial Forecasting** - 12-month predictions with AI
- ✅ **Investment Projections** - 20-year compound growth analysis
- ✅ **Goal-Based Planning** - Education, retirement, home purchase
- ✅ **Loan Management** - Quick closure strategies and optimization
- ✅ **Market Scenario Analysis** - Conservative, moderate, aggressive scenarios
- ✅ **Financial Health Score** - AI-powered assessment
- ✅ **Smart Alerts** - Proactive financial warnings
- ✅ **Advanced Reports** - Budget analysis, cash flow, category trends
- ✅ **Debt Strategies** - Avalanche vs Snowball methods
- ✅ **Export Functionality** - PDF, Excel, CSV export

### 🚀 Planned Features (v3.0.0)
- [ ] Recurring transactions automation
- [ ] Multi-currency support
- [ ] Mobile app (React Native)
- [ ] Email notifications and alerts
- [ ] Bill reminders and calendar
- [ ] Investment portfolio tracking
- [ ] Tax calculation and planning
- [ ] Bank account integration
- [ ] Cryptocurrency tracking
- [ ] Advanced budgeting tools

---

**Made with ❤️ for better financial management**

---

*Last Updated: January 4, 2025*
*Version: 1.0.0*
