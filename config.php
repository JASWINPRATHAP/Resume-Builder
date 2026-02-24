<?php
/**
 * Configuration File
 * Centralized configuration for the application
 */

// Application Settings
define('APP_NAME', 'AI Resume Builder');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/resumebuilder');

// Database Settings (can override db/connection.php)
define('DB_HOST', 'localhost');
define('DB_NAME', 'resume_builder');
define('DB_USER', 'root');
define('DB_PASS', '');

// File Upload Settings
define('UPLOAD_DIR', __DIR__ . '/assets/images/');
define('MAX_UPLOAD_SIZE', 10485760); // 10MB in bytes
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);

// Session Settings
define('SESSION_LIFETIME', 3600); // 1 hour in seconds
define('SESSION_NAME', 'resume_builder_session');

// Gemini API Settings
define('GEMINI_API_KEY', getenv('GEMINI_API_KEY') ?: 'YOUR_GEMINI_API_KEY_HERE');
define('GEMINI_API_URL', 'https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent');

// ATS Settings
define('ATS_MIN_SCORE', 70); // Minimum recommended ATS score
define('ATS_KEYWORDS', ['experience', 'skills', 'education', 'project', 'achievement', 'certification']);

// Portfolio Settings
define('PORTFOLIO_DIR', __DIR__ . '/portfolio/');
define('PORTFOLIO_BASE_URL', APP_URL . '/user/portfolio-view.php?slug=');

// Timezone
date_default_timezone_set('UTC');

// Error Reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Character Encoding
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');

?>

