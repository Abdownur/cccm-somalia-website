# CCCM Cluster Somalia Website

A comprehensive WordPress website for the Camp Coordination and Camp Management (CCCM) Cluster in Somalia, designed to serve as a central hub for humanitarian information, reports, and resources.

## 🌟 Features

### Core Functionality
- **Reports Management**: Upload, categorize, and manage PDF, Excel, and ZIP reports
- **Interactive Dashboards**: Embed Power BI, R Shiny, and ArcGIS dashboards
- **Resource Library**: Organize training materials, SOPs, and guidelines
- **Progress Updates**: Share cluster activities and meeting minutes
- **Contact System**: Professional contact forms with email notifications

### Technical Features
- **Responsive Design**: Mobile-first approach with cross-device compatibility
- **File Upload System**: Secure file handling with validation and size limits
- **Download Tracking**: Analytics for file downloads and user engagement
- **Search Functionality**: Site-wide search across all content types
- **SEO Optimized**: Clean URLs, meta tags, and semantic HTML structure

## 🚀 Quick Start

### Prerequisites
- WordPress 6.0+
- PHP 8.1+
- MySQL 8.0+
- Modern web browser

### Installation
1. Upload the theme to your WordPress installation
2. Activate the "CCCM Cluster Somalia" theme
3. Run the setup script: `yoursite.com/complete-setup.php`
4. Configure your content and settings

## 📁 Project Structure

```
wp-content/themes/cccm-somalia/
├── style.css                 # Main stylesheet with responsive design
├── functions.php            # Theme functionality and custom post types
├── header.php              # Site header with navigation
├── footer.php              # Site footer
├── front-page.php          # Homepage template
├── archive-cccm_report.php # Reports archive with filtering
├── single-cccm_report.php  # Single report view
├── archive-cccm_dashboard.php # Dashboards archive
├── single-cccm_dashboard.php  # Single dashboard with iframe
├── page-contact.php        # Contact page with form
├── searchform.php          # Search form template
├── 404.php                 # Error page
└── js/main.js             # JavaScript functionality
```

## 🎨 Design System

### Color Palette
- **Primary Blue**: #2C3E50 (Headers, navigation)
- **Accent Blue**: #3C84BC (Links, buttons)
- **Light Blue**: #3498DB (Highlights)
- **Red Accent**: #E74C3C (Alerts, important items)
- **Orange Accent**: #F39C12 (Warnings, secondary actions)
- **Green Accent**: #27AE60 (Success, confirmations)
- **Light Gray**: #F8F9FC (Backgrounds, subtle elements)

### Typography
- **Headers**: Montserrat (Clean, professional)
- **Body Text**: Open Sans (Readable, accessible)
- **UI Elements**: Roboto (Modern, consistent)

## 📱 Responsive Breakpoints
- **Mobile**: 320px - 767px (Single column, touch-optimized)
- **Tablet**: 768px - 1023px (Two columns, hybrid interface)
- **Desktop**: 1024px - 1399px (Multi-column, full features)
- **Large Desktop**: 1400px+ (Expanded layouts)

## 🔧 Custom Post Types

### Reports (`cccm_report`)
- File attachments (PDF, Excel, ZIP)
- Categories (Monthly, Quarterly, Annual, Thematic)
- Automatic metadata (file size, type, upload date)
- Download tracking and analytics

### Dashboards (`cccm_dashboard`)
- Iframe URL for embedding external dashboards
- Dashboard type (Power BI, R Shiny, ArcGIS)
- Responsive iframe handling with error recovery
- Fullscreen and refresh controls

### Updates (`cccm_update`)
- Rich text content for progress updates
- Automatic timestamping and archival
- Search and filter functionality
- Meeting minutes attachment support

### Resources (`cccm_resource`)
- Multiple file format support
- Categorization system (Training, SOPs, Guidelines)
- Download tracking and analytics
- Search and filter functionality

## 🛡️ Security Features
- File type validation (PDF, Excel, ZIP only)
- Upload size limits and security checks
- CSRF protection with nonces
- Input sanitization and validation
- SQL injection prevention
- Secure file handling and storage

## 📊 Analytics & Tracking
- Download event logging with user IP
- Contact form submission tracking
- User engagement metrics
- Google Analytics integration ready
- Facebook Pixel support
- Custom analytics dashboard

## 🌐 SEO & Performance
- Semantic HTML5 structure
- Meta tags and Open Graph support
- Schema markup for rich snippets
- Optimized loading times
- Image lazy loading
- Caching support and CDN ready

## ♿ Accessibility
- WCAG 2.1 AA compliance
- Keyboard navigation support
- Screen reader compatibility
- High contrast mode support
- Focus indicators and skip links
- Touch-friendly interface (44px minimum)

## 🔍 Browser Support
- Chrome 90+ ✅
- Firefox 88+ ✅
- Safari 14+ ✅
- Edge 90+ ✅
- Mobile browsers (iOS Safari, Chrome Mobile) ✅

## 📱 Mobile Features
- Touch-optimized interface
- Swipe gestures support
- Mobile-first responsive design
- Optimized for slow connections
- Progressive Web App ready

## 🚀 Deployment Ready
- GitHub deployment guide included
- Custom domain configuration
- SSL/HTTPS support
- WordPress hosting compatible
- Environment configuration templates

## 📞 Support & Documentation

### Documentation
- [Installation Guide](docs/installation-guide.md)
- [User Manual](docs/user-manual.md)
- [Developer Guide](docs/developer-guide.md)
- [Deployment Guide](DEPLOYMENT-GUIDE.md)

### Contact
- **Website**: https://som-imcccmcluster.com
- **Email**: info@som-imcccmcluster.com
- **Support**: Available during business hours (Sunday-Thursday, 8 AM - 5 PM EAT)

## 🤝 Contributing
This project is maintained by the CCCM Cluster Somalia team. For technical issues or feature requests, please contact the development team.

## 📄 License
This project is developed for humanitarian purposes by the CCCM Cluster Somalia. All rights reserved.

## 🙏 Acknowledgments
- CCCM Cluster Somalia team
- Humanitarian partners and stakeholders
- WordPress community
- Open source contributors

---

**🎯 Ready for Production Deployment**
**Built with ❤️ for humanitarian impact in Somalia**