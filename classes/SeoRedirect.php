<?php
/**
 * SeoRedirect ObjectModel
 * File: classes/SeoRedirect.php
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

class SeoRedirect extends ObjectModel
{
    public $id_seo_redirect;
    public $old_url;
    public $new_url;
    public $redirect_type;
    public $entity_type;
    public $entity_id;
    public $is_active;
    public $auto_generated;
    public $hits;
    public $last_hit;
    public $date_add;
    public $date_upd;

    public static $definition = [
        'table' => 'seo_redirect',
        'primary' => 'id_seo_redirect',
        'fields' => [
            'old_url' => [
                'type' => self::TYPE_STRING,
                'validate' => 'isString',
                'required' => true,
                'size' => 255
            ],
            'new_url' => [
                'type' => self::TYPE_STRING,
                'validate' => 'isString',
                'required' => true,
                'size' => 255
            ],
            'redirect_type' => [
                'type' => self::TYPE_STRING,
                'validate' => 'isString',
                'values' => ['301', '302'],
                'default' => '301'
            ],
            'entity_type' => [
                'type' => self::TYPE_STRING,
                'validate' => 'isString',
                'size' => 50
            ],
            'entity_id' => [
                'type' => self::TYPE_INT,
                'validate' => 'isUnsignedInt'
            ],
            'is_active' => [
                'type' => self::TYPE_BOOL,
                'validate' => 'isBool',
                'default' => '1'
            ],
            'auto_generated' => [
                'type' => self::TYPE_BOOL,
                'validate' => 'isBool',
                'default' => '0'
            ],
            'hits' => [
                'type' => self::TYPE_INT,
                'validate' => 'isUnsignedInt',
                'default' => '0'
            ],
            'last_hit' => [
                'type' => self::TYPE_DATE,
                'validate' => 'isDateFormat'
            ],
            'date_add' => [
                'type' => self::TYPE_DATE,
                'validate' => 'isDate'
            ],
            'date_upd' => [
                'type' => self::TYPE_DATE,
                'validate' => 'isDate'
            ],
        ],
    ];

    /**
     * Check if a redirect exists for a given old URL
     */
    public static function getByOldUrl($old_url)
    {
        $id = Db::getInstance()->getValue(
            'SELECT id_seo_redirect 
            FROM `' . _DB_PREFIX_ . 'seo_redirect`
            WHERE old_url = "' . pSQL($old_url) . '"'
        );

        if ($id) {
            return new self($id);
        }

        return false;
    }

    /**
     * Get all redirects for a specific entity
     */
    public static function getByEntity($entity_type, $entity_id)
    {
        $results = Db::getInstance()->executeS(
            'SELECT * 
            FROM `' . _DB_PREFIX_ . 'seo_redirect`
            WHERE entity_type = "' . pSQL($entity_type) . '" 
            AND entity_id = ' . (int)$entity_id
        );

        $redirects = [];
        foreach ($results as $result) {
            $redirects[] = new self($result['id_seo_redirect']);
        }

        return $redirects;
    }

    /**
     * Get top redirects by hits
     */
    public static function getTopRedirects($limit = 10)
    {
        return Db::getInstance()->executeS(
            'SELECT * 
            FROM `' . _DB_PREFIX_ . 'seo_redirect`
            WHERE hits > 0
            ORDER BY hits DESC 
            LIMIT ' . (int)$limit
        );
    }

    /**
     * Get redirects that haven't been hit in X days
     */
    public static function getUnusedRedirects($days = 180)
    {
        $date_limit = date('Y-m-d H:i:s', strtotime('-' . (int)$days . ' days'));
        
        return Db::getInstance()->executeS(
            'SELECT * 
            FROM `' . _DB_PREFIX_ . 'seo_redirect`
            WHERE (last_hit IS NULL OR last_hit < "' . pSQL($date_limit) . '")
            AND auto_generated = 0
            ORDER BY date_add DESC'
        );
    }

    /**
     * Increment hit counter
     */
    public function incrementHits()
    {
        $this->hits++;
        $this->last_hit = date('Y-m-d H:i:s');
        
        return Db::getInstance()->execute(
            'UPDATE `' . _DB_PREFIX_ . 'seo_redirect`
            SET hits = hits + 1, 
                last_hit = "' . pSQL($this->last_hit) . '"
            WHERE id_seo_redirect = ' . (int)$this->id
        );
    }

    /**
     * Delete all redirects for an entity
     */
    public static function deleteByEntity($entity_type, $entity_id)
    {
        return Db::getInstance()->execute(
            'DELETE FROM `' . _DB_PREFIX_ . 'seo_redirect`
            WHERE entity_type = "' . pSQL($entity_type) . '" 
            AND entity_id = ' . (int)$entity_id
        );
    }
}