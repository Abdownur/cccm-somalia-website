# CCCM Somalia Website - Deployment Guide

## 🚀 Quick Deployment to GitHub Pages / Custom Domain

### Prerequisites
- GitHub account
- Custom domain (optional)
- Basic knowledge of WordPress hosting

## 📁 Project Structure
```
cccm-somalia-website/
├── wp-content/themes/cccm-somalia/    # Custom WordPress theme
├── docs/                              # Documentation
├── .htaccess                          # Apache configuration
├── wp-config.php                      # WordPress configuration
├── README.md                          # Project overview
└── DEPLOYMENT-GUIDE.md               # This file
```

## 🌐 Deployment Options

### Option 1: WordPress Hosting (Recommended)
1. **Upload to WordPress Host:**
   - Upload entire project to your WordPress hosting
   - Import database if needed
   - Activate the CCCM Somalia theme

2. **Configure Domain:**
   - Point your custom domain to hosting
   - Update WordPress URL in wp-config.php
   - Set up SSL certificate

### Option 2: GitHub Repository + WordPress Hosting
1. **Create GitHub Repository:**
   ```bash
   git init
   git add .
   git commit -m "Initial commit - CCCM Somalia Website"
   git branch -M main
   git remote add origin https://github.com/yourusername/cccm-somalia-website.git
   git push -u origin main
   ```

2. **Deploy from GitHub:**
   - Clone repository to your WordPress hosting
   - Set up automatic deployments (optional)

## ⚙️ Configuration Steps

### 1. WordPress Configuration
Update `wp-config.php` with your database details:
```php
define('DB_NAME', 'your_database_name');
define('DB_USER', 'your_username');
define('DB_PASSWORD', 'your_password');
define('DB_HOST', 'localhost');
```

### 2. Domain Configuration
Update the site URL:
```php
define('WP_HOME','https://som-imcccmcluster.com');
define('WP_SITEURL','https://som-imcccmcluster.com');
```

### 3. Theme Activation
1. Go to WordPress Admin → Appearance → Themes
2. Activate "CCCM Cluster Somalia" theme
3. Run the setup script: `https://yoursite.com/complete-setup.php`

## 🔧 Post-Deployment Setup

### 1. Create Sample Content
Run the setup script to create:
- Sample reports (PDF, Excel, ZIP)
- Dashboard placeholders
- Contact page
- Navigation menus

### 2. Configure Custom Post Types
The theme automatically registers:
- **Reports** (`cccm_report`)
- **Dashboards** (`cccm_dashboard`) 
- **Updates** (`cccm_update`)
- **Resources** (`cccm_resource`)

### 3. Set Up Menus
1. Go to Appearance → Menus
2. Create "Primary Menu" with:
   - Home
   - Reports
   - Dashboards
   - Updates
   - Resources
   - Contact

### 4. Configure Widgets
Add widgets to:
- Footer areas
- Sidebar (if used)

## 📊 Features Included

### ✅ Completed Features
- [x] Responsive WordPress theme
- [x] Custom post types for Reports, Dashboards, Updates
- [x] File upload system with validation
- [x] Download tracking and analytics
- [x] Contact form with email notifications
- [x] Search functionality
- [x] Mobile-responsive design
- [x] Dashboard iframe integration
- [x] CCCM Somalia branding

### 🔄 Ready for Content
- Reports management system
- Dashboard embedding (Power BI, R Shiny, ArcGIS)
- Contact form processing
- Newsletter signup
- File download tracking

## 🛡️ Security Features
- File type validation
- Secure file uploads
- CSRF protection
- Input sanitization
- SQL injection prevention

## 📱 Mobile Optimization
- Mobile-first responsive design
- Touch-friendly interface
- Optimized for all screen sizes
- Fast loading on mobile networks

## 🎨 Customization

### Colors (CSS Variables)
```css
:root {
    --cccm-dark-blue: #2C3E50;
    --cccm-blue-accent: #3C84BC;
    --cccm-light-blue: #3498DB;
    --cccm-red-accent: #E74C3C;
    --cccm-orange-accent: #F39C12;
    --cccm-green-accent: #27AE60;
    --cccm-light-gray: #F8F9FC;
}
```

### Typography
- **Headers:** Montserrat
- **Body:** Open Sans
- **UI Elements:** Roboto

## 🔍 SEO Optimization
- Semantic HTML structure
- Meta tags support
- Schema markup ready
- Fast loading times
- Mobile-friendly

## 📈 Analytics Integration
- Google Analytics ready
- Download tracking
- Contact form submissions
- User engagement metrics

## 🚨 Troubleshooting

### Common Issues
1. **Theme not activating:** Check file permissions
2. **Uploads not working:** Verify upload directory permissions
3. **Contact form not sending:** Check email configuration
4. **Dashboards not loading:** Verify iframe URLs

### Support
- Check documentation in `/docs/` folder
- Review error logs in WordPress admin
- Contact technical support if needed

## 📞 Contact Information
- **Website:** https://som-imcccmcluster.com
- **Email:** info@som-imcccmcluster.com
- **Technical Support:** Available during business hours

---

## 🎯 Next Steps After Deployment

1. **Add Real Content:**
   - Upload actual reports
   - Configure real dashboard URLs
   - Update contact information

2. **Set Up Analytics:**
   - Install Google Analytics
   - Configure download tracking
   - Set up monitoring

3. **Optimize Performance:**
   - Enable caching
   - Optimize images
   - Configure CDN

4. **Security Hardening:**
   - Install security plugins
   - Set up backups
   - Configure SSL

5. **User Training:**
   - Train staff on content management
   - Provide documentation
   - Set up support procedures

**🎉 Your CCCM Somalia website is ready for deployment!**