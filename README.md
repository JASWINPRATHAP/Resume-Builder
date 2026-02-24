# AI-Powered Resume Builder + ATS Analyzer + AI Optimizer + Portfolio Generator

A complete production-ready web application built with HTML, CSS, PHP, and MySQL that runs on XAMPP.

## Features

### 🔐 Authentication System
- User registration with comprehensive profile fields
- Secure login/logout with password hashing
- Session management

### 🏠 User Dashboard
- View all created resumes
- Resume management (Edit, View, Download, Delete)
- Statistics display (Total resumes, Average ATS score)
- Create new resume button

### 🖼️ Template Selection
- Browse templates by category
- Categories: ATS-Friendly, Minimal, Developer, Designer, Fresher, Creative
- Template preview and selection

### 🧱 Resume Builder
- Two-column layout: Form on left, Live preview on right
- Real-time preview updates
- Comprehensive sections:
  - Personal Information
  - Professional Summary
  - Skills
  - Education
  - Work Experience
  - Projects
  - Internships
  - Certifications
  - And more...
- Auto-save functionality
- Data stored as JSON in database

### 📊 ATS Score Checker
- Comprehensive ATS analysis
- Scoring algorithm (0-100)
- Identifies strengths and weaknesses
- Keyword matching
- Structure and formatting analysis

### 🤖 AI Resume Optimizer
- Integration with Google Gemini API
- Improves grammar and clarity
- Adds action verbs
- Enhances bullet points
- Adds measurable achievements
- Accept/Reject optimization

### 📄 PDF Resume Generator
- Generate professional PDF resumes
- Print-friendly HTML output
- Browser-based PDF generation

### 🌐 Portfolio Generator
- Multiple themes and color palettes
- Auto-fills from resume data
- Generates public portfolio webpage
- Unique URL slug for sharing

### 🧑‍💼 Profile Management
- Edit personal information
- Update contact details
- Manage social links
- Changes reflect across all resumes

### 🛠️ Admin Panel
- Template management
- Add/Edit/Delete templates
- Upload preview images
- Set template categories
- Mark ATS-friendly templates

## Tech Stack

- **Frontend**: HTML5, CSS3 (Glassmorphism Design), JavaScript
- **Backend**: PHP 7.4+
- **Database**: MySQL
- **Server**: XAMPP (Apache + MySQL)
- **AI**: Google Gemini API (optional)

## Installation & Setup

### 1. Install XAMPP
Download and install XAMPP from https://www.apachefriends.org/

### 2. Clone/Extract Project
Place the project folder in `C:\xampp\htdocs\resumebuilder` (or your XAMPP htdocs directory)

### 3. Database Setup
1. Start XAMPP Control Panel
2. Start Apache and MySQL services
3. Open phpMyAdmin (http://localhost/phpmyadmin)
4. Import the SQL file: `db/schema.sql`
   - Click "Import" tab
   - Choose file: `db/schema.sql`
   - Click "Go"

### 4. Database Configuration
Edit `db/connection.php` if needed (default settings work for XAMPP):
```php
private $host = 'localhost';
private $db_name = 'resume_builder';
private $username = 'root';
private $password = '';
```

### 5. Gemini API (Optional)
For AI optimization features:
1. Get API key from https://makersuite.google.com/app/apikey
2. Edit `api/ai-optimize.php`:
   ```php
   $GEMINI_API_KEY = 'YOUR_API_KEY_HERE';
   ```
   Or set environment variable:
   ```bash
   set GEMINI_API_KEY=your_key_here
   ```

### 6. File Permissions
Ensure these directories are writable:
- `assets/images/` (for template previews)
- `portfolio/` (for generated portfolios)

### 7. Access the Application
Open your browser and navigate to:
```
http://localhost/resumebuilder
```

## Default Admin Credentials

**Username**: admin  
**Password**: admin123

⚠️ **IMPORTANT**: Change the admin password immediately after first login!

To change password, update in `db/schema.sql`:
```sql
-- Generate new hash using PHP:
-- echo password_hash('your_new_password', PASSWORD_DEFAULT);
```

## Project Structure

```
resumebuilder/
├── assets/
│   ├── css/
│   │   ├── style.css          # Global styles
│   │   ├── auth.css           # Authentication pages
│   │   ├── dashboard.css      # Dashboard styles
│   │   ├── builder.css        # Resume builder styles
│   │   └── portfolio.css      # Portfolio styles
│   ├── js/
│   │   ├── main.js            # Main JavaScript utilities
│   │   └── builder.js          # Resume builder logic
│   └── images/                 # Template preview images
├── templates/                  # Template files
├── portfolio/                  # Generated portfolio pages
├── admin/
│   ├── admin-login.php
│   ├── admin-dashboard.php
│   └── add-template.php
├── auth/
│   ├── login.php
│   ├── register.php
│   └── logout.php
├── user/
│   ├── dashboard.php
│   ├── profile.php
│   ├── create-resume.php
│   ├── resume-builder.php
│   ├── portfolio-setup.php
│   └── view-resume.php
├── api/
│   ├── ats-check.php
│   ├── ai-optimize.php
│   ├── generate-pdf.php
│   ├── save-resume.php
│   ├── delete-resume.php
│   └── delete-template.php
├── db/
│   ├── connection.php
│   └── schema.sql
└── index.php
```

## Usage Guide

### Creating a Resume
1. Register/Login to your account
2. Click "Create New Resume"
3. Choose a template
4. Fill in your information in the builder
5. Use "Check ATS Score" to analyze
6. Use "AI Optimize" to improve content
7. Click "Save Resume"
8. Download as PDF when ready

### Generating Portfolio
1. Go to "Portfolio" in navigation
2. Choose theme, colors, and layout
3. Click "Generate Portfolio"
4. Share your unique portfolio URL

### Admin Functions
1. Login at `/admin/admin-login.php`
2. Add new templates
3. Upload preview images
4. Manage existing templates

## Features in Detail

### ATS Score Algorithm
- Contact Information: 10 points
- Professional Summary: 15 points
- Skills Section: 15 points
- Work Experience: 25 points
- Education: 10 points
- Projects: 10 points
- Structure: 10 points
- Keywords: 5 points

### AI Optimization
- Grammar and clarity improvements
- Action verb suggestions
- Measurable achievement additions
- ATS compliance enhancements
- Professional language refinement

## Browser Support

- Chrome (recommended)
- Firefox
- Edge
- Safari

## Security Notes

- All passwords are hashed using PHP `password_hash()`
- Prepared statements prevent SQL injection
- Session-based authentication
- Input validation and sanitization
- XSS protection with `htmlspecialchars()`

## Troubleshooting

### Database Connection Error
- Ensure MySQL is running in XAMPP
- Check database credentials in `db/connection.php`
- Verify database `resume_builder` exists

### File Upload Issues
- Check folder permissions
- Ensure `assets/images/` is writable
- Check PHP `upload_max_filesize` in php.ini

### AI Optimization Not Working
- Verify Gemini API key is set
- Check internet connection
- API has rate limits - wait if exceeded

### PDF Generation Issues
- Use browser's "Print to PDF" feature
- Ensure pop-ups are enabled
- For server-side PDF, install DOMPDF library

## Future Enhancements

- [ ] Multiple resume formats (Word, LaTeX)
- [ ] Resume sharing via email
- [ ] Advanced analytics
- [ ] Resume versioning
- [ ] Collaborative editing
- [ ] Mobile app

## License

This project is open source and available for educational and commercial use.

## Support

For issues or questions, please check the code comments or create an issue in the repository.

---

**Built with ❤️ using PHP, MySQL, and Modern Web Technologies**

