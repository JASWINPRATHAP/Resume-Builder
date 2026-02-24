# Quick Setup Guide

## Step-by-Step Installation

### 1. Prerequisites
- XAMPP installed (Download from https://www.apachefriends.org/)
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Modern web browser (Chrome, Firefox, Edge)

### 2. Installation Steps

#### Step 1: Extract Project
1. Extract the project folder to: `C:\xampp\htdocs\resumebuilder`
   - Or your XAMPP htdocs directory

#### Step 2: Start XAMPP Services
1. Open XAMPP Control Panel
2. Click "Start" for **Apache**
3. Click "Start" for **MySQL**
4. Wait for both services to show "Running" status

#### Step 3: Create Database
1. Open your browser
2. Go to: `http://localhost/phpmyadmin`
3. Click on "Import" tab
4. Click "Choose File"
5. Select: `db/schema.sql` from the project folder
6. Click "Go" button
7. Wait for "Import has been successfully finished" message

#### Step 4: Verify Installation
1. Open browser
2. Navigate to: `http://localhost/resumebuilder`
3. You should see the login page

### 3. First Time Setup

#### Create Admin Account (Optional)
The default admin account is already created:
- **Username**: `admin`
- **Password**: `admin123`

⚠️ **Change this password immediately!**

To change admin password:
1. Login to phpMyAdmin
2. Select `resume_builder` database
3. Go to `admin` table
4. Edit the password field
5. Use PHP to generate hash:
   ```php
   <?php echo password_hash('your_new_password', PASSWORD_DEFAULT); ?>
   ```
6. Replace the password hash in database

#### Create User Account
1. Go to: `http://localhost/resumebuilder/auth/register.php`
2. Fill in your details
3. Click "Register"
4. Login with your credentials

### 4. Configure Gemini API (Optional)

For AI optimization features:

1. Get API key from: https://makersuite.google.com/app/apikey
2. Edit `api/ai-optimize.php`
3. Find this line:
   ```php
   $GEMINI_API_KEY = 'YOUR_GEMINI_API_KEY_HERE';
   ```
4. Replace with your actual API key:
   ```php
   $GEMINI_API_KEY = 'your_actual_api_key_here';
   ```

**OR** set environment variable:
- Windows: `set GEMINI_API_KEY=your_key`
- Linux/Mac: `export GEMINI_API_KEY=your_key`

### 5. File Permissions

Ensure these folders are writable:
- `assets/images/` - For template preview uploads
- `portfolio/` - For generated portfolio pages

**Windows**: Usually no action needed
**Linux/Mac**: Run:
```bash
chmod 755 assets/images/
chmod 755 portfolio/
```

### 6. Test the Application

1. **Login**: `http://localhost/resumebuilder/auth/login.php`
2. **Dashboard**: Should show after login
3. **Create Resume**: Click "Create New Resume"
4. **Choose Template**: Select any template
5. **Fill Information**: Add your details
6. **Save Resume**: Click "Save Resume"
7. **Check ATS**: Click "Check ATS Score"
8. **Download PDF**: Click "Download" button

## Troubleshooting

### Problem: "Database connection failed"
**Solution**:
- Check MySQL is running in XAMPP
- Verify database `resume_builder` exists
- Check credentials in `db/connection.php`

### Problem: "Page not found" or 404 errors
**Solution**:
- Ensure project is in `htdocs` folder
- Check Apache is running
- Verify URL: `http://localhost/resumebuilder`

### Problem: "Cannot upload files"
**Solution**:
- Check folder permissions
- Verify `assets/images/` exists
- Check PHP upload settings in `php.ini`

### Problem: "AI Optimization not working"
**Solution**:
- Verify Gemini API key is set
- Check internet connection
- API may have rate limits

### Problem: "Session errors"
**Solution**:
- Clear browser cookies
- Check PHP session settings
- Restart Apache

## Default URLs

- **Home/Login**: `http://localhost/resumebuilder`
- **Register**: `http://localhost/resumebuilder/auth/register.php`
- **Dashboard**: `http://localhost/resumebuilder/user/dashboard.php`
- **Admin Login**: `http://localhost/resumebuilder/admin/admin-login.php`

## Next Steps

1. ✅ Complete setup
2. ✅ Create user account
3. ✅ Create your first resume
4. ✅ Test ATS checker
5. ✅ Try AI optimization
6. ✅ Generate portfolio
7. ✅ Download PDF resume

## Support

If you encounter issues:
1. Check error logs in XAMPP
2. Check browser console (F12)
3. Verify all steps in this guide
4. Check README.md for detailed documentation

---

**Happy Resume Building! 🚀**

