# CCCM Somalia Website - Local Development Setup

## Overview
This guide will help you set up the CCCM Cluster Somalia WordPress website on your local Windows development environment.

## Prerequisites

### Required Software
1. **XAMPP** (recommended) or **WAMP** - Local server environment
2. **WordPress** - Latest version (6.x)
3. **Text Editor** - VS Code, Sublime Text, or similar
4. **Web Browser** - Chrome, Firefox, or Edge

## Step 1: Install Local Server Environment

### Option A: XAMPP (Recommended)
1. Download XAMPP from: https://www.apachefriends.org/
2. Install XAMPP to `C:\xampp\`
3. Start XAMPP Control Panel
4. Start **Apache** and **MySQL** services

### Option B: WAMP
1. Download WAMP from: https://www.wampserver.com/
2. Install and start WAMP
3. Ensure Apache and MySQL are running (green icon)

## Step 2: Create Database

1. Open your browser and go to: `http://localhost/phpmyadmin/`
2. Click **"New"** to create a new database
3. Database name: `cccm_somalia_local`
4. Collation: `utf8mb4_unicode_ci`
5. Click **"Create"**

## Step 3: Download and Setup WordPress

### Download WordPress
1. Go to: https://wordpress.org/download/
2. Download the latest WordPress ZIP file
3. Extract to your local server directory:
   - **XAMPP**: `C:\xampp\htdocs\cccm-somalia\`
   - **WAMP**: `C:\wamp64\www\cccm-somalia\`

### Copy CCCM Theme Files
1. Copy your `cccm-somalia` theme folder to:
   ```
   [WordPress Directory]\wp-content\themes\cccm-somalia\
   ```

2. Copy the configuration files:
   - Copy `wp-config.php` to WordPress root directory
   - Copy `.htaccess` to WordPress root directory

## Step 4: Configure WordPress for Local Development

### Update wp-config.php
Edit the `wp-config.php` file with local database settings:

```php
<?php
/**
 * WordPress Configuration File for Local Development
 */

// ** MySQL settings - Local Development ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'cccm_somalia_local' );

/** MySQL database username */
define( 'DB_USER', 'root' );

/** MySQL database password (usually empty for XAMPP) */
define( 'DB_PASSWORD', '' );

/** MySQL hostname */
define( 'DB_HOST', 'localhost' );

/** Database Charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The Database Collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication Unique Keys and Salts.
 * Generate these using: https://api.wordpress.org/secret-key/1.1/salt/
 */
define( 'AUTH_KEY',         'put your unique phrase here' );
define( 'SECURE_AUTH_KEY',  'put your unique phrase here' );
define( 'LOGGED_IN_KEY',    'put your unique phrase here' );
define( 'NONCE_KEY',        'put your unique phrase here' );
define( 'AUTH_SALT',        'put your unique phrase here' );
define( 'SECURE_AUTH_SALT', 'put your unique phrase here' );
define( 'LOGGED_IN_SALT',   'put your unique phrase here' );
define( 'NONCE_SALT',       'put your unique phrase here' );

/**#@-*/

/**
 * WordPress Database Table prefix.
 */
$table_prefix = 'cccm_';

/**
 * Local Development Settings
 */
// Enable debugging for local development
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );

// Disable file editing in admin (security)
define( 'DISALLOW_FILE_EDIT', true );

// Memory limit for local development
define( 'WP_MEMORY_LIMIT', '256M' );

// Disable automatic updates for local development
define( 'AUTOMATIC_UPDATER_DISABLED', true );

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
```

### Update .htaccess for Local Development
Create/update `.htaccess` file in WordPress root:

```apache
# WordPress Local Development .htaccess

# WordPress permalink structure
# BEGIN WordPress
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteBase /cccm-somalia/
RewriteRule ^index\.php$ - [L]
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule . /cccm-somalia/index.php [L]
</IfModule>
# END WordPress

# Security headers (optional for local)
<IfModule mod_headers.c>
    Header always set X-Content-Type-Options nosniff
    Header always set X-Frame-Options SAMEORIGIN
</IfModule>

# Enable compression
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/plain
    AddOutputFilterByType DEFLATE text/html
    AddOutputFilterByType DEFLATE text/xml
    AddOutputFilterByType DEFLATE text/css
    AddOutputFilterByType DEFLATE application/xml
    AddOutputFilterByType DEFLATE application/xhtml+xml
    AddOutputFilterByType DEFLATE application/rss+xml
    AddOutputFilterByType DEFLATE application/javascript
    AddOutputFilterByType DEFLATE application/x-javascript
</IfModule>
```

## Step 5: Install WordPress

1. Open your browser and go to: `http://localhost/cccm-somalia/`
2. You should see the WordPress installation screen
3. Select your language and click **"Continue"**
4. WordPress will detect your database settings from wp-config.php
5. Fill in the site information:
   - **Site Title**: CCCM Cluster Somalia (Local)
   - **Username**: admin (or your preferred username)
   - **Password**: Create a strong password
   - **Your Email**: your-email@example.com
   - **Search Engine Visibility**: Check this box (for local development)
6. Click **"Install WordPress"**

## Step 6: Activate CCCM Theme

1. Login to WordPress admin: `http://localhost/cccm-somalia/wp-admin/`
2. Go to **Appearance → Themes**
3. Find "CCCM Cluster Somalia" theme
4. Click **"Activate"**
5. You should see a success notice about custom post types being created

## Step 7: Configure Basic Settings

### Permalinks
1. Go to **Settings → Permalinks**
2. Select **"Post name"**
3. Click **"Save Changes"**

### Site Settings
1. Go to **Settings → General**
2. Update:
   - **Site Title**: CCCM Cluster Somalia
   - **Tagline**: Coordinating humanitarian response and camp management across Somalia
   - **WordPress Address (URL)**: `http://localhost/cccm-somalia`
   - **Site Address (URL)**: `http://localhost/cccm-somalia`

### Create Navigation Menu
1. Go to **Appearance → Menus**
2. Create a new menu called "Primary Menu"
3. Add pages/links:
   - Home (Custom Link: `http://localhost/cccm-somalia`)
   - Reports (Custom Link: `http://localhost/cccm-somalia/reports`)
   - Dashboards (Custom Link: `http://localhost/cccm-somalia/dashboards`)
   - Progress Updates (Custom Link: `http://localhost/cccm-somalia/updates`)
   - Resources (Custom Link: `http://localhost/cccm-somalia/resources`)
   - Contact (Create a new page)
4. Assign to "Primary Menu" location
5. Save Menu

## Step 8: Add Sample Content

### Create Sample Reports
1. Go to **Reports → Add New**
2. Title: "Monthly Displacement Report - January 2024"
3. Content: Add a description of the report
4. In **Report Details**:
   - **File URL**: Upload a sample PDF and use its URL
   - **Publication Date**: Select a date
   - **Partner**: "CCCM Cluster Somalia"
   - **Language**: "English"
   - **Keywords**: "displacement, camps, coordination, Somalia"
5. Select **Report Categories**: Monthly
6. Click **Publish**

### Create Sample Dashboard
1. Go to **Dashboards → Add New**
2. Title: "Somalia Displacement Tracking Dashboard"
3. Content: Description of what the dashboard shows
4. In **Dashboard Details**:
   - **Embed URL**: Use a sample iframe URL (e.g., Google Maps embed)
   - **Platform**: Power BI
   - **Featured Dashboard**: Check this box
5. Click **Publish**

### Create Sample Update
1. Go to **Progress Updates → Add New**
2. Title: "Weekly Coordination Meeting - Mogadishu Hub"
3. Content: Meeting summary and action items
4. In **Update Details**:
   - **Event Date**: Select a recent date
   - **Location**: "Mogadishu"
   - **Status**: "Published"
5. Click **Publish**

### Create Sample Resource
1. Go to **Resources → Add New**
2. Title: "CCCM Coordination Handbook 2024"
3. Content: Description of the resource
4. In **Resource Details**:
   - **Resource Type**: "Guidance"
   - **File URL**: Upload a sample PDF
5. Select **Resource Categories**: Guidelines
6. Click **Publish**

## Step 9: Configure Widgets

1. Go to **Appearance → Widgets**
2. Add widgets to **Primary Sidebar**:
   - **CCCM Recent Reports**
   - **Search**
   - **CCCM Dashboard Links**
3. Add widgets to **Footer Widget Areas**:
   - Footer 1: Contact information
   - Footer 2: Quick links
   - Footer 3: Newsletter signup
   - Footer 4: Social media (when available)

## Step 10: Test Functionality

### Test Pages
- [ ] Homepage loads with hero section
- [ ] Reports archive displays with filtering
- [ ] Dashboard page shows embedded content
- [ ] Progress updates display in timeline
- [ ] Resources page shows categorized files
- [ ] Search functionality works
- [ ] Contact page displays (if created)

### Test Forms
- [ ] Contact form (use shortcode `[cccm_contact_form]`)
- [ ] Newsletter signup (use shortcode `[cccm_newsletter]`)

### Test Mobile Responsiveness
- [ ] Open site in mobile view (F12 → Device toolbar)
- [ ] Test navigation menu
- [ ] Verify all content displays properly

## Troubleshooting

### Common Issues

**"Error establishing a database connection"**
- Check that MySQL is running in XAMPP/WAMP
- Verify database name and credentials in wp-config.php
- Ensure database `cccm_somalia_local` exists

**Theme not displaying correctly**
- Check that all theme files are in the correct directory
- Verify file permissions (should be readable)
- Check for PHP errors in WordPress debug log

**Custom post types not showing**
- Ensure the theme is activated
- Go to Settings → Permalinks and click "Save Changes"
- Check that functions.php is loading correctly

**Images/CSS not loading**
- Check file paths in browser developer tools
- Verify .htaccess rewrite rules
- Clear browser cache

**Forms not working**
- Check that AJAX is enabled
- Verify nonce values are correct
- Check browser console for JavaScript errors

### Debug Information

**Enable WordPress Debug Mode**
Already enabled in the local wp-config.php. Check debug log at:
`wp-content/debug.log`

**Check PHP Errors**
- XAMPP: Check `C:\xampp\apache\logs\error.log`
- WAMP: Check WAMP error logs

**Browser Developer Tools**
- Press F12 to open developer tools
- Check Console tab for JavaScript errors
- Check Network tab for failed requests

## Local Development URLs

- **Website**: `http://localhost/cccm-somalia/`
- **Admin**: `http://localhost/cccm-somalia/wp-admin/`
- **phpMyAdmin**: `http://localhost/phpmyadmin/`
- **Reports**: `http://localhost/cccm-somalia/reports/`
- **Dashboards**: `http://localhost/cccm-somalia/dashboards/`
- **Updates**: `http://localhost/cccm-somalia/updates/`
- **Resources**: `http://localhost/cccm-somalia/resources/`

## File Structure Verification

Ensure your local directory structure looks like this:

```
C:\xampp\htdocs\cccm-somalia\
├── wp-admin/
├── wp-content/
│   └── themes/
│       └── cccm-somalia/
│           ├── style.css
│           ├── functions.php
│           ├── index.php
│           ├── front-page.php
│           ├── header.php
│           ├── footer.php
│           ├── sidebar.php
│           ├── search.php
│           ├── 404.php
│           ├── page.php
│           ├── archive-cccm_report.php
│           ├── single-cccm_report.php
│           ├── archive-cccm_dashboard.php
│           ├── archive-cccm_update.php
│           ├── searchform.php
│           ├── js/
│           │   └── main.js
│           └── inc/
│               ├── widgets.php
│               ├── menus.php
│               ├── meta.php
│               ├── template-tags.php
│               ├── filters.php
│               ├── forms.php
│               ├── performance.php
│               ├── seo.php
│               └── security.php
├── wp-includes/
├── wp-config.php
├── .htaccess
└── index.php
```

## Next Steps

Once you have the local site running:

1. **Customize Content**: Add your own reports, dashboards, and updates
2. **Test Features**: Try all the filtering, search, and form functionality
3. **Modify Styling**: Adjust colors, fonts, or layout in `style.css`
4. **Add Functionality**: Extend the theme with additional features
5. **Prepare for Production**: Follow the deployment guide when ready

## Support

If you encounter issues:
1. Check the troubleshooting section above
2. Review WordPress debug logs
3. Verify all files are in the correct locations
4. Ensure XAMPP/WAMP services are running

---

**Happy Local Development!** 🚀

Your CCCM Cluster Somalia website should now be running locally at:
`http://localhost/cccm-somalia/`