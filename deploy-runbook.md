# CCCM Cluster Somalia Website - Deployment Runbook

## Overview
This runbook provides step-by-step instructions for deploying the CCCM Cluster Somalia website from staging to production environment.

**Domain**: https://som-imcccmcluster.com/  
**Technology Stack**: WordPress 6.x, PHP 8.1+, MySQL 8.0+  
**Theme**: Custom CCCM Somalia Theme  

## Pre-Deployment Checklist

### 1. Staging Environment Verification
- [ ] All content has been reviewed and approved
- [ ] Custom post types are functioning correctly
- [ ] File uploads are working (PDF, Excel, ZIP)
- [ ] Dashboard embeds are displaying properly
- [ ] Contact forms are sending emails
- [ ] Newsletter signup is functional
- [ ] Search functionality is working
- [ ] Mobile responsiveness verified
- [ ] Cross-browser testing completed
- [ ] Performance tests passed (< 3 second load times)
- [ ] Security scan completed
- [ ] SSL certificate is valid
- [ ] Backup system is configured

### 2. Content Preparation
- [ ] Sample reports uploaded and categorized
- [ ] Dashboard embed URLs tested and verified
- [ ] Progress updates published
- [ ] Resource files uploaded
- [ ] Menu structure configured
- [ ] Widget areas populated
- [ ] Contact information updated
- [ ] Partner logos added

### 3. Technical Requirements
- [ ] DNS records configured for som-imcccmcluster.com
- [ ] SSL certificate installed and valid
- [ ] Server meets minimum requirements (PHP 8.1+, MySQL 8.0+)
- [ ] File permissions set correctly (755 for directories, 644 for files)
- [ ] .htaccess file configured with security and performance rules
- [ ] wp-config.php secured with proper database credentials
- [ ] Email delivery configured (SMTP settings)

## Deployment Process

### Phase 1: Server Preparation

#### 1.1 Server Environment Setup
```bash
# Verify PHP version
php -v

# Check MySQL version
mysql --version

# Verify required PHP extensions
php -m | grep -E "(mysqli|gd|curl|zip|xml|mbstring)"

# Set proper file permissions
find /path/to/website -type d -exec chmod 755 {} \;
find /path/to/website -type f -exec chmod 644 {} \;
chmod 600 wp-config.php
```

#### 1.2 Database Setup
```sql
-- Create database
CREATE DATABASE cccm_somalia_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Create database user
CREATE USER 'cccm_db_user'@'localhost' IDENTIFIED BY 'secure_password_here';

-- Grant privileges
GRANT ALL PRIVILEGES ON cccm_somalia_db.* TO 'cccm_db_user'@'localhost';
FLUSH PRIVILEGES;
```

#### 1.3 SSL Certificate Installation
```bash
# Install SSL certificate (example for Let's Encrypt)
certbot --apache -d som-imcccmcluster.com -d www.som-imcccmcluster.com

# Verify SSL installation
openssl s_client -connect som-imcccmcluster.com:443 -servername som-imcccmcluster.com
```

### Phase 2: File Deployment

#### 2.1 WordPress Core Installation
```bash
# Download WordPress
wget https://wordpress.org/latest.tar.gz
tar -xzf latest.tar.gz

# Copy WordPress files to web directory
cp -R wordpress/* /var/www/html/som-imcccmcluster.com/

# Set ownership
chown -R www-data:www-data /var/www/html/som-imcccmcluster.com/
```

#### 2.2 Custom Theme Deployment
```bash
# Copy custom theme
cp -R cccm-somalia-theme/ /var/www/html/som-imcccmcluster.com/wp-content/themes/cccm-somalia/

# Copy configuration files
cp wp-config.php /var/www/html/som-imcccmcluster.com/
cp .htaccess /var/www/html/som-imcccmcluster.com/

# Create uploads directory
mkdir -p /var/www/html/som-imcccmcluster.com/wp-content/uploads
chmod 755 /var/www/html/som-imcccmcluster.com/wp-content/uploads
```

#### 2.3 Configuration Files
Update `wp-config.php` with production settings:
```php
// Database settings
define('DB_NAME', 'cccm_somalia_db');
define('DB_USER', 'cccm_db_user');
define('DB_PASSWORD', 'production_password');
define('DB_HOST', 'localhost');

// Security keys (generate new ones for production)
define('AUTH_KEY', 'unique-key-here');
// ... (generate all security keys)

// Production settings
define('WP_DEBUG', false);
define('WP_DEBUG_LOG', false);
define('WP_DEBUG_DISPLAY', false);
```

### Phase 3: WordPress Installation

#### 3.1 Run WordPress Installation
1. Navigate to `https://som-imcccmcluster.com/wp-admin/install.php`
2. Complete the installation wizard:
   - **Site Title**: CCCM Cluster Somalia
   - **Username**: cccm_admin
   - **Password**: Generate strong password
   - **Email**: admin@som-imcccmcluster.com
   - **Search Engine Visibility**: Unchecked

#### 3.2 Theme Activation
```bash
# Via WP-CLI (if available)
wp theme activate cccm-somalia --path=/var/www/html/som-imcccmcluster.com/

# Or via WordPress admin:
# 1. Login to wp-admin
# 2. Go to Appearance > Themes
# 3. Activate "CCCM Cluster Somalia" theme
```

#### 3.3 Permalink Configuration
```bash
# Via WP-CLI
wp rewrite structure '/%postname%/' --path=/var/www/html/som-imcccmcluster.com/

# Or via WordPress admin:
# Settings > Permalinks > Post name > Save Changes
```

### Phase 4: Content Migration

#### 4.1 Database Import (if migrating from staging)
```bash
# Export from staging
wp db export staging-backup.sql --path=/path/to/staging/

# Import to production
wp db import staging-backup.sql --path=/var/www/html/som-imcccmcluster.com/

# Update URLs
wp search-replace 'https://staging.som-imcccmcluster.com' 'https://som-imcccmcluster.com' --path=/var/www/html/som-imcccmcluster.com/
```

#### 4.2 File Migration
```bash
# Copy uploaded files from staging
rsync -av staging:/path/to/staging/wp-content/uploads/ /var/www/html/som-imcccmcluster.com/wp-content/uploads/

# Set proper permissions
chown -R www-data:www-data /var/www/html/som-imcccmcluster.com/wp-content/uploads/
```

### Phase 5: Configuration & Testing

#### 5.1 Menu Configuration
1. Go to **Appearance > Menus**
2. Create "Primary Menu" with:
   - Home
   - Reports
   - Dashboards
   - Progress Updates
   - Resources
   - Contact
3. Assign to "Primary Menu" location

#### 5.2 Widget Configuration
1. Go to **Appearance > Widgets**
2. Configure sidebar widgets:
   - CCCM Recent Reports
   - Search
   - CCCM Dashboard Links
3. Configure footer widgets:
   - Contact information
   - Quick links
   - Newsletter signup
   - Social media links

#### 5.3 User Account Setup
```bash
# Create additional user accounts via WP-CLI
wp user create editor1 editor1@som-imcccmcluster.com --role=editor --path=/var/www/html/som-imcccmcluster.com/
wp user create editor2 editor2@som-imcccmcluster.com --role=editor --path=/var/www/html/som-imcccmcluster.com/
```

### Phase 6: Security Hardening

#### 6.1 File Permissions Audit
```bash
# WordPress core files
find /var/www/html/som-imcccmcluster.com/ -name "*.php" -exec chmod 644 {} \;

# Configuration files
chmod 600 /var/www/html/som-imcccmcluster.com/wp-config.php

# Uploads directory
chmod 755 /var/www/html/som-imcccmcluster.com/wp-content/uploads/

# Remove write permissions from wp-content
chmod 755 /var/www/html/som-imcccmcluster.com/wp-content/
```

#### 6.2 Security Plugin Configuration
```bash
# Install security monitoring (if using plugins)
wp plugin install wordfence --activate --path=/var/www/html/som-imcccmcluster.com/

# Configure firewall rules
# Update server firewall to allow only necessary ports (80, 443, 22)
```

#### 6.3 Backup System Setup
```bash
# Create backup directory
mkdir -p /var/backups/cccm-somalia/
chown www-data:www-data /var/backups/cccm-somalia/

# Set up automated backups (cron job)
echo "0 2 * * * /usr/local/bin/wp db export /var/backups/cccm-somalia/backup-$(date +\%Y\%m\%d).sql --path=/var/www/html/som-imcccmcluster.com/" | crontab -u www-data -
```

## Post-Deployment Verification

### 1. Functional Testing
- [ ] Homepage loads correctly with hero section
- [ ] All menu items work and lead to correct pages
- [ ] Reports archive displays and filtering works
- [ ] Dashboard embeds load properly
- [ ] Progress updates display in timeline format
- [ ] Resources are downloadable
- [ ] Contact form sends emails successfully
- [ ] Newsletter signup functions
- [ ] Search returns relevant results
- [ ] 404 page displays correctly

### 2. Performance Testing
```bash
# Test page load speeds
curl -w "@curl-format.txt" -o /dev/null -s "https://som-imcccmcluster.com/"

# Check Core Web Vitals
# Use Google PageSpeed Insights: https://pagespeed.web.dev/
```

### 3. Security Testing
- [ ] SSL certificate is valid and properly configured
- [ ] Security headers are present
- [ ] File upload restrictions are working
- [ ] Login rate limiting is active
- [ ] Admin area is secured
- [ ] Sensitive files are not accessible

### 4. Mobile Testing
- [ ] Site displays correctly on mobile devices
- [ ] Touch interactions work properly
- [ ] Mobile menu functions correctly
- [ ] Forms are usable on mobile
- [ ] Dashboard embeds are responsive

### 5. Cross-Browser Testing
Test on:
- [ ] Chrome (latest)
- [ ] Firefox (latest)
- [ ] Safari (latest)
- [ ] Edge (latest)

## Monitoring & Maintenance

### 1. Set Up Monitoring
```bash
# Server monitoring
# Configure server monitoring tools (e.g., Nagios, Zabbix)

# Website uptime monitoring
# Set up external monitoring service (e.g., Pingdom, UptimeRobot)

# Performance monitoring
# Configure performance monitoring (e.g., New Relic, GTmetrix)
```

### 2. Backup Verification
```bash
# Test backup restoration
wp db import /var/backups/cccm-somalia/backup-latest.sql --path=/var/www/html/som-imcccmcluster.com/

# Verify backup integrity
wp db check --path=/var/www/html/som-imcccmcluster.com/
```

### 3. Update Schedule
- **WordPress Core**: Update within 48 hours of release
- **Theme Updates**: Test on staging first, deploy weekly
- **Security Updates**: Apply immediately
- **Content Updates**: As needed by CCCM staff

## Rollback Procedures

### Emergency Rollback
If critical issues are discovered post-deployment:

```bash
# 1. Restore database from backup
wp db import /var/backups/cccm-somalia/backup-pre-deployment.sql --path=/var/www/html/som-imcccmcluster.com/

# 2. Restore files from backup
rsync -av /var/backups/cccm-somalia/files-pre-deployment/ /var/www/html/som-imcccmcluster.com/

# 3. Clear any caches
wp cache flush --path=/var/www/html/som-imcccmcluster.com/

# 4. Verify site functionality
curl -I https://som-imcccmcluster.com/
```

## Contact Information

### Technical Support
- **Primary Contact**: [Technical Lead Name]
- **Email**: [tech-support@som-imcccmcluster.com]
- **Phone**: [Emergency Contact Number]

### CCCM Somalia Team
- **Content Manager**: [Content Manager Name]
- **Email**: [content@som-imcccmcluster.com]

### Hosting Provider
- **Provider**: [Hosting Provider Name]
- **Support**: [Hosting Support Contact]
- **Account**: [Account Details]

## Appendix

### A. Server Requirements
- **PHP**: 8.1 or higher
- **MySQL**: 8.0 or higher (or MariaDB 10.3+)
- **Memory**: 256MB minimum, 512MB recommended
- **Disk Space**: 1GB minimum for WordPress + theme
- **SSL**: Valid certificate required

### B. DNS Configuration
```
som-imcccmcluster.com.     A     [Server IP Address]
www.som-imcccmcluster.com. CNAME som-imcccmcluster.com.
```

### C. Email Configuration
- **SMTP Server**: [SMTP Server Details]
- **Port**: 587 (TLS) or 465 (SSL)
- **Authentication**: Required
- **From Address**: noreply@som-imcccmcluster.com

### D. Backup Locations
- **Database Backups**: /var/backups/cccm-somalia/
- **File Backups**: /var/backups/cccm-somalia/files/
- **Offsite Backup**: [Cloud Storage Location]

---

**Document Version**: 1.0  
**Last Updated**: [Current Date]  
**Next Review**: [Review Date]