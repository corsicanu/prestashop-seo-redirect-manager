# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2024-12-08

### Added
- Initial release
- Automatic redirect creation for products, categories, CMS pages
- Back office management interface with CRUD operations
- Bulk import functionality for multiple redirects
- Statistics dashboard with hit tracking
- Support for 301 and 302 redirects
- Entity tracking (products, categories, CMS, manufacturers, suppliers)
- Cleanup tools for old unused redirects
- Multi-language support
- History logging of URL changes
- Export functionality for .htaccess
- PrestaShop 8.2+ compatibility

### Security
- SQL injection prevention with pSQL()
- XSS protection via Smarty escaping
- Directory listing prevention
- Permission-based access control

## [Unreleased]

### Planned
- CSV export functionality
- Redirect chains detection
- Regex redirect support
- Import from Google Search Console
- Analytics integration
- Performance optimization for large redirect lists

---

[1.0.0]: https://github.com/corsicanu/prestashop-seo-redirect-manager/releases/tag/v1.0.0
