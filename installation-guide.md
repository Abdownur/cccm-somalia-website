# CCCM Cluster Somalia Website - Installation Guide

## Prerequisites

Before installing the CCCM Cluster Somalia Website, ensure your hosting environment meets these requirements:

### Server Requirements
- **PHP Version**: 8.1 or higher
- **MySQL Version**: 8.0 or higher (or MariaDB 10.3+)
- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **SSL Certificate**: Valid SSL certificate for https://som-imcccmcluster.com/
- **Memory Limit**: Minimum 256MB PHP memory limit
- **File Upload Limit**: Minimum 64MB for report uploads

### Domain Configuration
- Domain: `som-imcccmcluster.com`
- SSL/HTTPS enabled and enforced
- Proper DNS configuration pointing to hosting server

## Installation Steps

### Step 1: Download WordPress Core
1. Download the latest WordPress version from https://wordpress.org/download/
2. Extract the WordPress files to your web server's document root
3. Ensure proper file permissions (755 for directories, 644 for files)

### Step 2: Database Setup
1. Create a new MySQL database named `cccm_somalia_db`
2. Create a database user with full privileges on the database
3. Note down the database credentials for configuration

### Step 3: WordPress Configuration
1. Copy the provided `wp-config.php` file to your WordPress root directory
2. Update the database connection settings:
   ```php
   define( 'DB_NAME', 'cccm_somalia_db' );
   define( 'DB_USER', 'your_db_username' );
   define( 'DB_PASSWORD', 'your_secure_password' );
   define( 'DB_HOST', 'localhost' );
   ```
3. Generate unique authentication keys using https://api.wordpress.org/secret-key/1.1/salt/
4. Replace the placeholder keys in wp-config.php with the generated ones

### Step 4: SSL/HTTPS Configuration
1. Copy the provided `.htaccess` file to your WordPress root directory
2. Verify SSL certificate is properly installed
3. Test HTTPS redirect functionality
4. Update WordPress URLs to use HTTPS:
   ```sql
   UPDATE wp_options SET option_value = 'https://som-imcccmcluster.com' WHERE option_name = 'home';
   UPDATE wp_options SET option_value = 'https://som-imcccmcluster.com' WHERE option_name = 'siteurl';
   ```

### Step 5: Theme Installation
1. Copy the `cccm-somalia` theme folder to `wp-content/themes/`
2. Ensure proper file permissions for the theme directory
3. The theme includes:
   - Custom post types for Reports, Dashboards, Updates, and Resources
   - CCCM Somalia branding and color scheme
   - Mobile-responsive design
   - Security enhancements

### Step 6: WordPress Installation
1. Navigate to `https://som-imcccmcluster.com/wp-admin/install.php`
2. Complete the WordPress installation wizard
3. Create the initial administrator account:
   - Username: `cccm_admin`
   - Email: Use official CCCM Somalia email address
   - Password: Generate a strong password

### Step 7: Theme Activation
1. Log into WordPress admin at `https://som-imcccmcluster.com/wp-admin/`
2. Navigate to Appearance > Themes
3. Activate the "CCCM Cluster Somalia" theme
4. The theme will automatically:
   - Register custom post types
   - Set up taxonomies
   - Configure security settings
   - Apply CCCM branding

### Step 8: Initial Configuration
1. **Permalinks**: Go to Settings > Permalinks and select "Post name" structure
2. **User Roles**: Create additional user accounts for CCCM staff with Editor roles
3. **File Uploads**: Verify file upload limits are set to 64MB
4. **Security**: Confirm file editing is disabled in admin

## Post-Installation Checklist

### Security Verification
- [ ] HTTPS is enforced site-wide
- [ ] File editing is disabled in WordPress admin
- [ ] Only allowed file types can be uploaded (PDF, Excel, ZIP, images)
- [ ] wp-config.php is protected from direct access
- [ ] WordPress version is hidden from public view

### Performance Verification
- [ ] Page load times are under 3 seconds
- [ ] Compression is enabled (.htaccess configuration)
- [ ] Browser caching is configured
- [ ] Images are optimized for web

### Functionality Verification
- [ ] Custom post types are available in admin
- [ ] Theme is displaying correctly
- [ ] Mobile responsiveness is working
- [ ] Contact forms are functional (when implemented)
- [ ] File uploads are working properly

## Next Steps

After successful installation, proceed with the remaining implementation tasks:

1. **Task 2**: Custom Theme Foundation and Branding Setup
2. **Task 3**: Header and Navigation Components
3. **Task 4**: Custom Post Types and Data Models (partially complete)
4. Continue with remaining tasks in the implementation plan

## Troubleshooting

### Common Issues

**Database Connection Error**
- Verify database credentials in wp-config.php
- Ensure database server is running
- Check database user permissions

**SSL/HTTPS Issues**
- Verify SSL certificate is properly installed
- Check .htaccess redirect rules
- Update WordPress URLs to use HTTPS

**File Upload Issues**
- Check PHP upload_max_filesize setting
- Verify post_max_size is larger than upload_max_filesize
- Ensure proper file permissions on uploads directory

**Theme Not Displaying**
- Verify theme files are in correct directory
- Check file permissions (755 for directories, 644 for files)
- Review error logs for PHP errors

## Support

For technical support during installation:
- Check WordPress error logs in wp-content/debug.log
- Review server error logs
- Verify all file permissions are correct
- Ensure all required PHP extensions are installed

## Security Notes

- Change default database table prefix from 'wp_' to 'cccm_'
- Use strong passwords for all user accounts
- Keep WordPress core and plugins updated
- Regular security monitoring is recommended
- Implement regular backup procedures