<?php
/**
 * Installation SQL
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

$sql = [];

$sql[] = 'CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'seo_redirect` (
    `id_seo_redirect` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `old_url` VARCHAR(255) NOT NULL,
    `new_url` VARCHAR(255) NOT NULL,
    `redirect_type` ENUM("301", "302") DEFAULT "301",
    `entity_type` VARCHAR(50) NULL,
    `entity_id` INT(11) NULL,
    `is_active` TINYINT(1) DEFAULT 1,
    `auto_generated` TINYINT(1) DEFAULT 0,
    `hits` INT(11) DEFAULT 0,
    `last_hit` DATETIME NULL,
    `date_add` DATETIME NOT NULL,
    `date_upd` DATETIME NOT NULL,
    PRIMARY KEY (`id_seo_redirect`),
    UNIQUE KEY `old_url` (`old_url`),
    KEY `entity` (`entity_type`, `entity_id`),
    KEY `active` (`is_active`),
    KEY `hits` (`hits`)
) ENGINE=' . _MYSQL_ENGINE_ . ' DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;';

$sql[] = 'CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'seo_redirect_history` (
    `id_history` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `entity_type` VARCHAR(50) NOT NULL,
    `entity_id` INT(11) NOT NULL,
    `old_rewrite` VARCHAR(255) NOT NULL,
    `new_rewrite` VARCHAR(255) NOT NULL,
    `id_lang` INT(11) NOT NULL,
    `date_add` DATETIME NOT NULL,
    PRIMARY KEY (`id_history`),
    KEY `entity` (`entity_type`, `entity_id`, `id_lang`)
) ENGINE=' . _MYSQL_ENGINE_ . ' DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;';

foreach ($sql as $query) {
    if (!Db::getInstance()->execute($query)) {
        return false;
    }
}

return true;