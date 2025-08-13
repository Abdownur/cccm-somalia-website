# CCCM Cluster Somalia Website - Production Ready

## Overview
Complete WordPress website for CCCM Cluster Somalia (https://som-imcccmcluster.com/) featuring secure content management, responsive design, and humanitarian-focused functionality.

## 🚀 What's Implemented

### ✅ **Core Infrastructure (Tasks 1-2)**
- **WordPress 6.x** with secure configuration
- **Custom CCCM Somalia theme** with full branding
- **SSL/HTTPS enforcement** with security headers
- **Performance optimizations** (caching, compression, minification)
- **Mobile-first responsive design**

### ✅ **Navigation & Menus (Task 3)**
- **Accessible navigation** with ARIA attributes and skip links
- **Primary and footer menus** with custom walker
- **Mobile hamburger menu** with JavaScript functionality
- **Breadcrumb navigation** with structured data

### ✅ **Content Management (Task 4)**
- **Custom Post Types**: Reports, Dashboards, Updates, Resources
- **Meta Fields System**: File URLs, publication dates, partners, languages
- **Admin Interface**: Custom meta boxes with validation
- **Template Tags**: Easy access functions for developers

### ✅ **Search & Filtering (Task 5)**
- **Enhanced search** across all content types with relevance scoring
- **Faceted filtering** by year, type, partner, language, platform
- **Server-side filtering** with nonce protection
- **Admin list columns** with sortable meta data

### ✅ **Forms & Email (Task 6)**
- **Contact Form Shortcode** `[cccm_contact_form]` with validation
- **Newsletter Signup** `[cccm_newsletter]` with confirmation emails
- **Spam Protection**: Honeypot fields and nonce verification
- **SMTP Configuration** hooks for email delivery
- **Database Logging**: Contact submissions and newsletter subscribers

### ✅ **Performance Optimization (Task 7)**
- **Image Optimization**: Custom sizes, lazy loading, quality optimization
- **Critical CSS Inlining** for above-the-fold content
- **Resource Preloading**: Fonts, logos, and critical assets
- **Script Deferring**: Non-critical JavaScript optimization
- **GZIP Compression** and cache headers
- **HTML Minification** (optional)

### ✅ **SEO Implementation (Task 8)**
- **OpenGraph & Twitter Cards** for social sharing
- **JSON-LD Structured Data**: Organization, Website, Article schemas
- **XML Sitemap Generation** (if no plugin present)
- **Robots.txt Optimization** with proper directives
- **Breadcrumb Schema** for enhanced search results
- **Meta Tags & Canonical URLs**

### ✅ **Security Hardening (Task 9)**
- **Login Rate Limiting** with IP-based blocking
- **Strong Password Enforcement** with visual indicators
- **2FA Hook Points** for easy integration
- **File Upload Security** with malware scanning
- **Security Headers**: CSP, HSTS, X-Frame-Options, etc.
- **Activity Monitoring** with security event logging
- **Automated Backups** with cleanup

### ✅ **Documentation & Training**
- **Editor Guide** (`docs/editor-guide.md`): Complete user manual
- **Deploy Runbook** (`docs/deploy-runbook.md`): Production deployment guide
- **Code Documentation**: Inline comments and function descriptions

## 📁 File Structure

```
wp-content/themes/cccm-somalia/
├── style.css                 # Main stylesheet with CCCM branding
├── functions.php             # Theme setup and includes
├── index.php                 # Default template
├── front-page.php           # Homepage template
├── page.php                 # Static page template
├── header.php               # Site header
├── footer.php               # Site footer
├── sidebar.php              # Sidebar template
├── search.php               # Search results
├── 404.php                  # Error page
├── searchform.php           # Search form template
├── archive-cccm_report.php  # Reports archive
├── single-cccm_report.php   # Single report
├── archive-cccm_dashboard.php # Dashboards archive
├── archive-cccm_update.php  # Updates archive
├── js/
│   └── main.js              # Theme JavaScript
└── inc/
    ├── widgets.php          # Widget areas and custom widgets
    ├── menus.php            # Navigation and menu functions
    ├── meta.php             # Custom meta fields registration
    ├── template-tags.php    # Helper functions for templates
    ├── filters.php          # Search and filtering functionality
    ├── forms.php            # Contact and newsletter forms
    ├── performance.php      # Performance optimizations
    ├── seo.php              # SEO and structured data
    └── security.php         # Security enhancements

docs/
├── editor-guide.md          # User manual for content editors
└── deploy-runbook.md        # Production deployment guide

.htaccess                    # Apache configuration
wp-config.php               # WordPress configuration
installation-guide.md       # Setup instructions
```

## 🎨 CCCM Somalia Branding

### Color Palette
- **Primary**: Dark Blue (#2C3E50), Blue Accent (#3C84BC), Sky Blue (#3498DB)
- **Secondary**: Red Alert (#E74C3C), Orange (#F39C12), Green (#27AE60)
- **Background**: Light Gray (#F8F9FC)

### Typography
- **Headings**: Montserrat (bold)
- **Body**: Open Sans (regular, 14-16px)
- **UI Elements**: Roboto (medium)

### Design Elements
- **Border Radius**: 12px
- **Card Shadows**: 0 4px 15px rgba(0,0,0,0.1)
- **Section Padding**: 20px minimum
- **Professional humanitarian styling**

## 🔧 Custom Post Types

### Reports (`cccm_report`)
- **Meta Fields**: file_url, pub_date, partner, language, keywords, file_size
- **Taxonomy**: report_category (Monthly, Quarterly, Annual, Thematic)
- **Features**: File download tracking, filtering, search

### Dashboards (`cccm_dashboard`)
- **Meta Fields**: embed_url, platform, featured_dashboard
- **Taxonomy**: dashboard_type (Power BI, R Shiny, ArcGIS, etc.)
- **Features**: Iframe embedding, responsive display

### Progress Updates (`cccm_update`)
- **Meta Fields**: event_date, location, status, attachments
- **Features**: Timeline display, status badges, search/sort

### Resources (`cccm_resource`)
- **Meta Fields**: resource_type, file_url, file_size
- **Taxonomy**: resource_category (Training, SOPs, Guidelines, Tools)
- **Features**: Categorized display, download tracking

## 🛠️ Template Tags

### Reports
```php
cccm_report_download_link($post_id)     // Get download button HTML
cccm_the_report_download_link($post_id) // Display download button
cccm_report_meta($post_id)              // Get all report metadata
cccm_formatted_pub_date($post_id)       // Get formatted publication date
```

### Dashboards
```php
cccm_dashboard_embed($post_id)          // Get iframe embed HTML
cccm_the_dashboard_embed($post_id)      // Display dashboard embed
cccm_dashboard_platform_badge($post_id) // Get platform badge HTML
cccm_is_featured_dashboard($post_id)    // Check if dashboard is featured
```

### Updates
```php
cccm_update_status_badge($post_id)      // Get status badge HTML
cccm_update_location_date($post_id)     // Get location and date info
```

### Resources
```php
cccm_resource_download_link($post_id)   // Get download button HTML
cccm_resource_type_badge($post_id)      // Get resource type badge HTML
```

### General
```php
cccm_breadcrumbs()                      // Get breadcrumb navigation
cccm_get_content_type_label($post_type) // Get human-readable content type
```

## 📝 Shortcodes

### Contact Form
```php
[cccm_contact_form title="Contact Us" submit_text="Send Message"]
```

### Newsletter Signup
```php
[cccm_newsletter title="Stay Updated" description="Subscribe for updates"]
```

## 🔒 Security Features

- **Login Rate Limiting**: 5 attempts per IP, 15-minute lockout
- **File Upload Restrictions**: PDF, Excel, ZIP, images only
- **Malware Scanning**: Basic signature detection
- **Security Headers**: CSP, HSTS, X-Frame-Options, etc.
- **Activity Monitoring**: Suspicious URL detection
- **Automated Backups**: Daily database backups with cleanup

## 📊 Performance Features

- **Image Optimization**: Custom sizes, lazy loading, quality control
- **Critical CSS**: Inlined above-the-fold styles
- **Resource Preloading**: Fonts and critical assets
- **Script Optimization**: Deferred loading for non-critical JS
- **Compression**: GZIP enabled via .htaccess and PHP
- **Caching**: Browser caching headers

## 🔍 SEO Features

- **Structured Data**: Organization, Website, Article, Breadcrumb schemas
- **Social Meta Tags**: OpenGraph and Twitter Cards
- **XML Sitemap**: Auto-generated if no plugin present
- **Robots.txt**: Optimized with proper directives
- **Canonical URLs**: Prevent duplicate content issues

## 🎯 Widget Areas

- **Primary Sidebar**: For pages and posts
- **Footer Widget Areas 1-4**: Four-column footer layout

### Custom Widgets
- **CCCM Recent Reports**: Display latest reports with metadata
- **CCCM Dashboard Links**: Show featured dashboards

## 🚀 Deployment

### Requirements
- **PHP**: 8.1 or higher
- **MySQL**: 8.0 or higher
- **WordPress**: 6.x
- **SSL Certificate**: Required for production
- **Memory**: 256MB minimum, 512MB recommended

### Quick Start
1. Follow `installation-guide.md` for basic setup
2. Activate the CCCM Somalia theme
3. Configure menus and widgets
4. Add sample content
5. Test all functionality

### Production Deployment
Follow the complete `docs/deploy-runbook.md` for production deployment with security hardening and performance optimization.

## 📚 Documentation

- **`docs/editor-guide.md`**: Complete user manual for content editors
- **`docs/deploy-runbook.md`**: Production deployment and maintenance guide
- **`installation-guide.md`**: Basic installation instructions

## 🔧 Customization

### Adding New Meta Fields
1. Register in `inc/meta.php`
2. Add meta box callback
3. Create template tag in `inc/template-tags.php`
4. Update admin columns in `inc/filters.php`

### Modifying Styles
- Main styles in `style.css`
- CCCM color variables defined in `:root`
- Responsive breakpoints: 768px (tablet), 1024px (desktop)

### Adding New Widgets
1. Create widget class in `inc/widgets.php`
2. Register with `register_widget()`
3. Add styles to `style.css`

## 🐛 Troubleshooting

### Common Issues
- **Dashboard not displaying**: Check iframe URL and embedding permissions
- **File downloads failing**: Verify file URLs and permissions
- **Forms not sending**: Check SMTP configuration and email settings
- **Search not working**: Verify content is published and indexed

### Debug Mode
Enable in `wp-config.php`:
```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

## 📞 Support

### Technical Issues
- Check error logs in `/wp-content/debug.log`
- Review security logs in database table `cccm_security_log`
- Test on staging environment first

### Content Management
- Refer to `docs/editor-guide.md`
- Use WordPress admin help tabs
- Contact technical support with screenshots

## 🔄 Updates & Maintenance

### Regular Tasks
- **WordPress Core**: Update within 48 hours
- **Security Updates**: Apply immediately  
- **Content Reviews**: Weekly
- **Backup Verification**: Monthly
- **Performance Monitoring**: Ongoing

### Monitoring
- **Uptime**: External monitoring service
- **Performance**: Core Web Vitals tracking
- **Security**: Failed login monitoring
- **Backups**: Automated daily backups

---

**Version**: 1.0  
**Last Updated**: January 2025  
**Domain**: https://som-imcccmcluster.com/  
**Support**: [Technical Support Contact]