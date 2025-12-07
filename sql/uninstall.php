<?php
/**
 * Uninstallation SQL
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

// Optionally keep data - comment these out to preserve redirects
$sql = [];
$sql[] = 'DROP TABLE IF EXISTS `' . _DB_PREFIX_ . 'seo_redirect`';
$sql[] = 'DROP TABLE IF EXISTS `' . _DB_PREFIX_ . 'seo_redirect_history`';

foreach ($sql as $query) {
    Db::getInstance()->execute($query);
}

return true;