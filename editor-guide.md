# CCCM Cluster Somalia Website - Editor Guide

## Table of Contents
1. [Getting Started](#getting-started)
2. [Adding Reports](#adding-reports)
3. [Managing Dashboards](#managing-dashboards)
4. [Publishing Updates](#publishing-updates)
5. [Uploading Resources](#uploading-resources)
6. [Menu Management](#menu-management)
7. [Widget Configuration](#widget-configuration)
8. [Best Practices](#best-practices)

## Getting Started

### Accessing the Admin Area
1. Navigate to `https://som-imcccmcluster.com/wp-admin/`
2. Enter your username and password
3. Click "Log In"

### Dashboard Overview
After logging in, you'll see the WordPress dashboard with custom menu items for CCCM content:
- **Reports** - Manage PDF, Excel, and ZIP report files
- **Dashboards** - Embed Power BI, R Shiny, and ArcGIS dashboards
- **Progress Updates** - Publish meeting minutes and cluster updates
- **Resources** - Upload training materials, SOPs, and guidelines

## Adding Reports

### Step 1: Create New Report
1. Click **Reports** → **Add New** in the admin menu
2. Enter a descriptive title (e.g., "Monthly Displacement Report - January 2024")
3. Add a summary in the content editor describing the report's key findings

### Step 2: Fill Report Details
In the **Report Details** section below the editor:

**File URL**: Enter the direct link to your report file
- Upload files to a secure location first
- Ensure the URL is accessible (e.g., `https://som-imcccmcluster.com/wp-content/uploads/reports/monthly-report-jan-2024.pdf`)

**Publication Date**: Select the official publication date of the report

**Partner Organization**: Enter the name of the organization that produced the report
- Examples: "UNHCR", "IOM", "NRC", "CCCM Cluster Somalia"

**Language**: Select the primary language of the report
- Options: English, Somali, Arabic, Other

**File Size**: Enter the file size for user reference
- Format: "2.5 MB", "1.2 GB", etc.

**Keywords**: Add comma-separated keywords for better searchability
- Example: "displacement, camps, coordination, Somalia, humanitarian"

### Step 3: Categorize Report
In the **Report Categories** section:
- Select appropriate categories: Monthly, Quarterly, Annual, or Thematic
- You can select multiple categories if applicable

### Step 4: Publish
1. Click **Publish** to make the report live immediately
2. Or click **Save Draft** to save for later publication

## Managing Dashboards

### Step 1: Create New Dashboard
1. Click **Dashboards** → **Add New**
2. Enter a clear title (e.g., "Somalia Displacement Tracking Dashboard")
3. Write a description explaining what data the dashboard shows

### Step 2: Configure Dashboard Settings
In the **Dashboard Details** section:

**Embed URL**: Enter the iframe URL for your dashboard
- **Power BI**: Use the embed URL from Power BI service
- **R Shiny**: Use the direct application URL
- **ArcGIS**: Use the dashboard sharing URL
- Ensure the URL allows iframe embedding

**Platform**: Select the dashboard platform
- Options: Power BI, Tableau, Google Data Studio, R Shiny, ArcGIS, Other

**Featured Dashboard**: Check this box to display the dashboard in featured sections on the homepage

### Step 3: Test Dashboard
1. Use **Preview** to test that the dashboard loads correctly
2. Check that it displays properly on mobile devices
3. Verify all interactive elements work

### Step 4: Publish
Click **Publish** to make the dashboard available to visitors

## Publishing Updates

### Step 1: Create New Update
1. Click **Progress Updates** → **Add New**
2. Enter a descriptive title (e.g., "Weekly Coordination Meeting - Mogadishu Hub")
3. Write the full update content using the editor

### Step 2: Add Update Details
In the **Update Details** section:

**Event Date**: Select the date when the event/meeting occurred

**Location**: Enter the location where the event took place
- Examples: "Mogadishu", "Baidoa", "Virtual Meeting", "Field Office"

**Status**: Select the appropriate status
- **Published**: Standard updates visible to all
- **Urgent**: High-priority updates highlighted in red
- **Draft**: Not yet ready for publication
- **Archived**: Older updates moved to archive

**Attachments**: Upload any supporting documents
- Meeting minutes, presentations, photos
- Supported formats: PDF, Excel, ZIP, images

### Step 3: Format Content
Use the editor toolbar to:
- Add headings for different sections
- Create bullet points for action items
- Insert links to related resources
- Add images if relevant

### Step 4: Publish
Click **Publish** to make the update visible on the website

## Uploading Resources

### Step 1: Create New Resource
1. Click **Resources** → **Add New**
2. Enter a clear title (e.g., "CCCM Coordination Handbook 2024")
3. Add a description explaining the resource's purpose and contents

### Step 2: Configure Resource Settings
In the **Resource Details** section:

**Resource Type**: Select the appropriate category
- **SOP**: Standard Operating Procedures
- **Guidance**: Guidelines and best practices
- **Training**: Training materials and curricula
- **Template**: Forms and document templates
- **Tool**: Software tools and applications
- **Other**: Miscellaneous resources

**File URL**: Enter the direct link to the resource file

**File Size**: Enter the file size for user reference

### Step 3: Categorize Resource
In the **Resource Categories** section:
- Select from: Training, SOPs, Guidelines, Tools
- Choose the most appropriate category

### Step 4: Publish
Click **Publish** to make the resource available for download

## Menu Management

### Accessing Menu Settings
1. Go to **Appearance** → **Menus**
2. Select "Primary Menu" to edit the main navigation

### Adding Menu Items
1. Select items from the left panel:
   - **Pages**: Static pages like Contact, About
   - **Custom Links**: External websites
   - **Reports, Dashboards, etc.**: Archive pages for content types

2. Click **Add to Menu**
3. Drag items to reorder them
4. Create dropdown menus by dragging items slightly to the right under parent items

### Menu Best Practices
- Keep the main menu to 6-7 items maximum
- Use clear, descriptive labels
- Test menu functionality on mobile devices
- Ensure all links work correctly

## Widget Configuration

### Accessing Widgets
1. Go to **Appearance** → **Widgets**
2. You'll see widget areas for:
   - **Primary Sidebar**: Appears on pages and posts
   - **Footer Widget Areas 1-4**: Four columns in the footer

### Adding Widgets
1. Drag widgets from the left panel to widget areas
2. Configure each widget's settings
3. Click **Save** to apply changes

### Recommended Widgets
**Sidebar**:
- CCCM Recent Reports
- Search
- CCCM Dashboard Links

**Footer**:
- Contact information
- Quick links menu
- Newsletter signup
- Social media links

## Best Practices

### Content Writing
- **Use clear, descriptive titles** that explain what the content contains
- **Write concise summaries** that highlight key information
- **Include relevant keywords** for better searchability
- **Keep language professional** but accessible
- **Use bullet points** for easy scanning

### File Management
- **Use descriptive filenames** (e.g., "CCCM-Monthly-Report-Jan-2024.pdf")
- **Keep file sizes reasonable** (under 10MB when possible)
- **Test download links** before publishing
- **Organize files** in logical folder structures

### SEO Optimization
- **Include location keywords** (Somalia, Mogadishu, etc.)
- **Use humanitarian terminology** appropriately
- **Add alt text to images** for accessibility
- **Create internal links** between related content

### Accessibility
- **Use proper heading structure** (H1, H2, H3)
- **Provide alternative text** for images
- **Ensure sufficient color contrast**
- **Test with keyboard navigation**

### Security
- **Use strong passwords** with mixed characters
- **Log out when finished** editing
- **Only upload trusted files** from verified sources
- **Report suspicious activity** immediately

### Mobile Optimization
- **Preview content on mobile** before publishing
- **Keep titles concise** for mobile displays
- **Test dashboard responsiveness**
- **Ensure buttons are touch-friendly**

## Troubleshooting

### Common Issues

**Dashboard not displaying**:
- Check that the embed URL is correct
- Verify the dashboard allows iframe embedding
- Test the URL in a separate browser tab

**File download not working**:
- Confirm the file URL is accessible
- Check file permissions
- Verify the file hasn't been moved or deleted

**Images not showing**:
- Ensure images are uploaded to the media library
- Check that image URLs are correct
- Verify image file formats are supported

**Search not finding content**:
- Check that content is published (not draft)
- Verify keywords are included in titles and descriptions
- Allow time for search indexing

### Getting Help
- **Check the WordPress Codex**: https://codex.wordpress.org/
- **Contact technical support**: Include screenshots and error messages
- **Test changes on staging site** before applying to live site

## Quick Reference

### Keyboard Shortcuts
- **Ctrl+S** (Cmd+S on Mac): Save draft
- **Ctrl+Shift+Alt+M**: Toggle distraction-free writing
- **Alt+Shift+H**: Help
- **Alt+Shift+T**: Insert More tag

### File Size Limits
- **Maximum upload**: 64MB
- **Recommended size**: Under 10MB for better user experience
- **Supported formats**: PDF, Excel (.xlsx, .xls), ZIP, JPG, PNG, GIF

### Content Guidelines
- **Title length**: 60 characters or less for SEO
- **Description length**: 150-160 characters for search results
- **Image dimensions**: 1200x630px for social sharing
- **Dashboard preview**: 400x300px recommended

---

*This guide is updated regularly. Last updated: [Current Date]*
*For technical support, contact: [Support Email]*