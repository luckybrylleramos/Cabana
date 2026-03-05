# WordPress Installation Troubleshooting Guide

## Issue: "WordPress Not Installed" Error

If you're seeing the error message:
> **WordPress Not Installed - This theme requires WordPress to be properly installed and configured.**

This means WordPress core files are missing from your installation.

## Root Cause

The WordPress directory at `C:\laragon\www\wordpress\` contains only the theme files but is missing the core WordPress files, including:
- `wp-admin/`
- `wp-includes/`
- `wp-config.php`
- `wp-load.php`
- `index.php` (WordPress main index)
- And other core WordPress files

## Solution: Install WordPress Properly

### Option 1: Fresh WordPress Installation (Recommended)

1. **Download WordPress**
   - Go to https://wordpress.org/download/
   - Download the latest WordPress version

2. **Remove Current Files**
   ```bash
   cd C:\laragon\www
   rm -r wordpress  # or delete the folder manually
   ```

3. **Extract WordPress**
   - Extract the WordPress zip file to `C:\laragon\www\wordpress`
   - This will create the proper directory structure

4. **Restore Theme Files**
   - Backup your Cabana theme folder: `C:\laragon\www\wordpress\wp-content\themes\Cabana\`
   - After fresh installation, ensure the Cabana theme is in `wp-content/themes/Cabana/`

5. **Configure WordPress**
   - Create/update `wp-config.php` with database credentials
   - Visit `http://localhost/wordpress` and complete the installation
   - Activate the Cabana theme through WordPress admin

### Option 2: Manual WordPress Setup

1. **Download WordPress** from https://wordpress.org/download/
2. **Copy WordPress files** to `C:\laragon\www\wordpress\`
3. **Preserve your theme**:
   ```
   C:\laragon\www\wordpress\wp-content\themes\Cabana\
   ```
4. **Configure Database**:
   - Create a new MySQL database (via Laragon or phpMyAdmin)
   - Create a `wp-config.php` in the WordPress root directory
   - Add database credentials to wp-config.php

5. **Complete Installation**:
   - Access `http://localhost/wordpress` in your browser
   - Follow the WordPress installation wizard
   - Login to admin dashboard
   - Go to Appearance > Themes
   - Activate "Cabana Real Estate" theme

## Troubleshooting Checklist

- [ ] WordPress files (wp-admin, wp-includes) are in `C:\laragon\www\wordpress\`
- [ ] `wp-config.php` exists in the WordPress root directory
- [ ] Database is created and configured in `wp-config.php`
- [ ] Laragon is running (MySQL and PHP services)
- [ ] Theme is in: `C:\laragon\www\wordpress\wp-content\themes\Cabana\`
- [ ] Theme is activated in WordPress admin (Appearance > Themes)
- [ ] You're accessing via proper URL: `http://localhost/wordpress` (not direct file path)

## Using Laragon

If you're using Laragon Local Development Environment:

1. **Start Laragon Services**
   - Open Laragon
   - Click "Start All" to start Apache and MySQL

2. **Access WordPress**
   - Click the "WordPress" button in Laragon (if available)
   - Or visit `http://localhost/wordpress` in your browser

3. **Database Setup**
   - Laragon includes phpMyAdmin
   - Create a database for WordPress
   - Add credentials to `wp-config.php`

## After WordPress Installation

1. **Login to Dashboard**
   - Visit `http://localhost/wordpress/wp-admin`
   - Use credentials you created during installation

2. **Activate Cabana Theme**
   - Go to Appearance > Themes
   - Find "Cabana Real Estate"
   - Click "Activate"

3. **Initial Setup**
   - Follow the setup guide: `SETUP.md` in the theme directory
   - Create required pages (Home, Properties, About, Contact)
   - Configure menus
   - Add properties and developers

## Common Issues

### Issue: Database Connection Error
- Ensure MySQL is running in Laragon
- Check wp-config.php database credentials
- Create the database in phpMyAdmin if it doesn't exist

### Issue: Blank Page or 404 Errors
- Ensure WordPress rewrite rules are correct
- Go to Settings > Permalinks and click "Save Changes"
- Check .htaccess file exists (if using Apache)

### Issue: Theme Not Showing Content
- Activate theme in WordPress admin
- Ensure pages are created and published
- Check page templates are assigned correctly

## Getting Help

If you continue to experience issues:
1. Check WordPress system requirements in REQUIREMENTS.md
2. Ensure PHP and MySQL versions meet requirements
3. Check WordPress error logs in wp-content/debug.log
4. Verify Laragon services are running
5. Try disabling other plugins/themes (if you have any)

## Contact & Support

For theme-specific issues, refer to:
- DEVELOPER-DOCS.md
- README.md
- SETUP.md

