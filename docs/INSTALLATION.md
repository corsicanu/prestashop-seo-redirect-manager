# Installation Guide

## Prerequisites

- PrestaShop 8.0.0 or higher
- PHP 7.4+ (PHP 8.0+ recommended)
- MySQL 5.6+ or MariaDB 10.1+
- FTP/SFTP access or file manager
- Admin access to PrestaShop back office

## Installation Methods

### Method 1: PrestaShop Module Installer (Recommended)

1. Download the latest release ZIP from [Releases](https://github.com/corsicanu/prestashop-seo-redirect-manager/releases)
2. Go to **Modules > Module Manager** in PrestaShop admin
3. Click **Upload a module**
4. Select the downloaded ZIP file
5. Click **Install**
6. Configure the module if needed

### Method 2: Manual Upload via FTP

1. Download and extract the module
2. Connect to your server via FTP/SFTP
3. Upload the `seoredirectmanager` folder to `/modules/`
4. Set correct permissions (755 for folders, 644 for files)
5. Go to **Modules > Module Manager** in admin
6. Find "SEO Redirect Manager"
7. Click **Install**

### Method 3: Git Clone (For Developers)

```bash
cd /path/to/prestashop/modules/
git clone https://github.com/corsicanu/prestashop-seo-redirect-manager.git seoredirectmanager
```

Then install from PrestaShop admin.

## Post-Installation

### 1. Verify Installation

Check that:
- Module appears in Modules > Module Manager
- "SEO Redirects" menu appears under Shipping
- Database tables created: `ps_seo_redirect` and `ps_seo_redirect_history`

### 2. Configure Permissions

If you don't see the menu:
1. Go to **Advanced Parameters > Team**
2. Select your profile
3. Find "SEO Redirects" in permissions
4. Enable View, Add, Edit, Delete
5. Save

### 3. Test the Module

1. Go to a product and change its friendly URL
2. Go to **SEO Redirects** menu
3. Verify the redirect was created automatically
4. Test the old URL - should redirect to new URL

## Troubleshooting Installation

### Module won't install

**Error**: Database table creation failed

**Solution**:
```sql
-- Run in phpMyAdmin
DROP TABLE IF EXISTS `ps_seo_redirect`;
DROP TABLE IF EXISTS `ps_seo_redirect_history`;
```
Then reinstall.

### Can't see the menu

**Problem**: "SEO Redirects" not in menu

**Solution**: 
1. Clear PrestaShop cache
2. Check permissions (see above)
3. Try uninstall/reinstall

### Hooks not working

**Problem**: Redirects not being created automatically

**Solution**:
1. Uninstall module
2. Clear cache
3. Reinstall module
4. This re-registers all hooks

## Upgrade from Previous Version

```bash
# Backup first!
cp -r modules/seoredirectmanager modules/seoredirectmanager.backup

# Upload new version
# Uninstall old version (keeps database)
# Install new version
```

Your redirects will be preserved during upgrade.

## Uninstallation

### Keep Data (Recommended)

1. Go to module configuration
2. Export your redirects (optional backup)
3. Uninstall module
4. Database tables remain intact
5. Reinstalling restores all redirects

### Remove Everything

Edit `sql/uninstall.php` to uncomment DROP TABLE statements, then uninstall.

## System Requirements Check

Run this in PrestaShop's root:

```bash
php -v  # Check PHP version (need 7.4+)
mysql --version  # Check MySQL version
```

For permissions:
```bash
find modules/seoredirectmanager -type d -exec chmod 755 {} \;
find modules/seoredirectmanager -type f -exec chmod 644 {} \;
```

## Next Steps

After installation:
1. Read the [User Guide](USER_GUIDE.md)
2. Import any existing redirects
3. Test with URL changes
4. Monitor statistics

## Getting Help

- [GitHub Issues](https://github.com/corsicanu/prestashop-seo-redirect-manager/issues)
- [Documentation](https://github.com/corsicanu/prestashop-seo-redirect-manager/wiki)
- [Discussions](https://github.com/corsicanu/prestashop-seo-redirect-manager/discussions)
