<?php
/**
 * SEO Redirect Manager Module
 * 
 * @author Your Name
 * @copyright 2024
 * @license MIT
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

require_once dirname(__FILE__) . '/classes/SeoRedirect.php';

class SeoRedirectManager extends Module
{
    public function __construct()
    {
        $this->name = 'seoredirectmanager';
        $this->tab = 'seo';
        $this->version = '1.0.0';
        $this->author = 'Your Store';
        $this->need_instance = 0;
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('SEO Redirect Manager');
        $this->description = $this->l('Automatically manage URL redirects and preserve SEO rankings when changing friendly URLs');
        $this->ps_versions_compliancy = ['min' => '8.0.0', 'max' => _PS_VERSION_];
    }

    public function install()
    {
        include(dirname(__FILE__) . '/sql/install.php');
        
        return parent::install()
            && $this->installTab()
            && $this->registerHook('actionDispatcher')
            && $this->registerHook('actionProductUpdate')
            && $this->registerHook('actionCategoryUpdate')
            && $this->registerHook('actionObjectCmsUpdateAfter')
            && $this->registerHook('actionObjectCmsCategoryUpdateAfter')
            && $this->registerHook('actionObjectManufacturerUpdateAfter')
            && $this->registerHook('actionObjectSupplierUpdateAfter');
    }

    public function uninstall()
    {
        include(dirname(__FILE__) . '/sql/uninstall.php');
        
        return parent::uninstall() && $this->uninstallTab();
    }

    protected function installTab()
    {
        $tab = new Tab();
        $tab->class_name = 'AdminSeoRedirects';
        $tab->module = $this->name;
        $tab->id_parent = (int)Tab::getIdFromClassName('AdminParentShipping');
        $tab->position = Tab::getNewLastPosition($tab->id_parent);
        $tab->active = 1;
        
        foreach (Language::getLanguages(false) as $lang) {
            $tab->name[(int)$lang['id_lang']] = 'SEO Redirects';
        }
        
        return $tab->save();
    }

    protected function uninstallTab()
    {
        $id_tab = (int)Tab::getIdFromClassName('AdminSeoRedirects');
        if ($id_tab) {
            $tab = new Tab($id_tab);
            return $tab->delete();
        }
        return true;
    }

    /**
     * Hook to intercept requests and handle redirects
     */
    public function hookActionDispatcher($params)
    {
        $request_uri = $_SERVER['REQUEST_URI'];
        $parsed = parse_url($request_uri);
        $path = isset($parsed['path']) ? $parsed['path'] : '';
        
        // Remove base URI if present
        $base_uri = Context::getContext()->shop->getBaseURI();
        if (strpos($path, $base_uri) === 0) {
            $path = substr($path, strlen($base_uri));
        }
        
        // Remove leading slash
        $path = ltrim($path, '/');
        
        // Check if this URL has a redirect
        $redirect = $this->getRedirect($path);
        
        if ($redirect && $redirect['is_active']) {
            // Update hit counter
            $this->updateRedirectHits($redirect['id_seo_redirect']);
            
            // Perform redirect
            $redirect_code = ($redirect['redirect_type'] == '301') ? 301 : 302;
            $new_url = $redirect['new_url'];
            
            // Ensure new URL starts with /
            if (substr($new_url, 0, 1) !== '/' && !preg_match('#^https?://#', $new_url)) {
                $new_url = '/' . $new_url;
            }
            
            // Add base URI if not full URL
            if (!preg_match('#^https?://#', $new_url)) {
                $new_url = $base_uri . ltrim($new_url, '/');
            }
            
            // Add query string if present
            if (isset($parsed['query'])) {
                $new_url .= (strpos($new_url, '?') === false ? '?' : '&') . $parsed['query'];
            }
            
            header('Location: ' . $new_url, true, $redirect_code);
            exit;
        }
    }

    /**
     * Track product URL changes
     */
    public function hookActionProductUpdate($params)
    {
        if (!isset($params['product'])) {
            return;
        }
        
        $product = $params['product'];
        $id_product = (int)$product->id;
        
        foreach (Language::getLanguages(false) as $lang) {
            $id_lang = (int)$lang['id_lang'];
            
            $old_rewrite = Db::getInstance()->getValue(
                'SELECT link_rewrite 
                FROM `' . _DB_PREFIX_ . 'product_lang`
                WHERE id_product = ' . $id_product . ' 
                AND id_lang = ' . $id_lang
            );
            
            $new_rewrite = isset($product->link_rewrite[$id_lang]) ? $product->link_rewrite[$id_lang] : null;
            
            if ($old_rewrite && $new_rewrite && $old_rewrite != $new_rewrite) {
                $this->createAutoRedirect(
                    $old_rewrite,
                    $new_rewrite,
                    'product',
                    $id_product,
                    $id_lang
                );
            }
        }
    }

    /**
     * Track category URL changes
     */
    public function hookActionCategoryUpdate($params)
    {
        if (!isset($params['category'])) {
            return;
        }
        
        $category = $params['category'];
        $id_category = (int)$category->id;
        
        foreach (Language::getLanguages(false) as $lang) {
            $id_lang = (int)$lang['id_lang'];
            
            $old_rewrite = Db::getInstance()->getValue(
                'SELECT link_rewrite 
                FROM `' . _DB_PREFIX_ . 'category_lang`
                WHERE id_category = ' . $id_category . ' 
                AND id_lang = ' . $id_lang
            );
            
            $new_rewrite = isset($category->link_rewrite[$id_lang]) ? $category->link_rewrite[$id_lang] : null;
            
            if ($old_rewrite && $new_rewrite && $old_rewrite != $new_rewrite) {
                $this->createAutoRedirect(
                    $old_rewrite,
                    $new_rewrite,
                    'category',
                    $id_category,
                    $id_lang
                );
            }
        }
    }

    /**
     * Track CMS URL changes
     */
    public function hookActionObjectCmsUpdateAfter($params)
    {
        if (!isset($params['object'])) {
            return;
        }
        
        $cms = $params['object'];
        $id_cms = (int)$cms->id;
        
        foreach (Language::getLanguages(false) as $lang) {
            $id_lang = (int)$lang['id_lang'];
            
            $old_rewrite = Db::getInstance()->getValue(
                'SELECT link_rewrite 
                FROM `' . _DB_PREFIX_ . 'cms_lang`
                WHERE id_cms = ' . $id_cms . ' 
                AND id_lang = ' . $id_lang
            );
            
            $new_rewrite = isset($cms->link_rewrite[$id_lang]) ? $cms->link_rewrite[$id_lang] : null;
            
            if ($old_rewrite && $new_rewrite && $old_rewrite != $new_rewrite) {
                $this->createAutoRedirect(
                    'content/' . $old_rewrite,
                    'content/' . $new_rewrite,
                    'cms',
                    $id_cms,
                    $id_lang
                );
            }
        }
    }

    /**
     * Track CMS Category URL changes
     */
    public function hookActionObjectCmsCategoryUpdateAfter($params)
    {
        if (!isset($params['object'])) {
            return;
        }
        
        $cms_category = $params['object'];
        $id_cms_category = (int)$cms_category->id;
        
        foreach (Language::getLanguages(false) as $lang) {
            $id_lang = (int)$lang['id_lang'];
            
            $old_rewrite = Db::getInstance()->getValue(
                'SELECT link_rewrite 
                FROM `' . _DB_PREFIX_ . 'cms_category_lang`
                WHERE id_cms_category = ' . $id_cms_category . ' 
                AND id_lang = ' . $id_lang
            );
            
            $new_rewrite = isset($cms_category->link_rewrite[$id_lang]) ? $cms_category->link_rewrite[$id_lang] : null;
            
            if ($old_rewrite && $new_rewrite && $old_rewrite != $new_rewrite) {
                $this->createAutoRedirect(
                    'content/category/' . $old_rewrite,
                    'content/category/' . $new_rewrite,
                    'cms_category',
                    $id_cms_category,
                    $id_lang
                );
            }
        }
    }

    /**
     * Track Manufacturer URL changes
     */
    public function hookActionObjectManufacturerUpdateAfter($params)
    {
        if (!isset($params['object'])) {
            return;
        }
        
        $manufacturer = $params['object'];
        $id_manufacturer = (int)$manufacturer->id;
        
        $old_name = Db::getInstance()->getValue(
            'SELECT name 
            FROM `' . _DB_PREFIX_ . 'manufacturer`
            WHERE id_manufacturer = ' . $id_manufacturer
        );
        
        if ($old_name && $manufacturer->name && $old_name != $manufacturer->name) {
            $old_rewrite = Tools::str2url($old_name);
            $new_rewrite = Tools::str2url($manufacturer->name);
            
            if ($old_rewrite != $new_rewrite) {
                foreach (Language::getLanguages(false) as $lang) {
                    $id_lang = (int)$lang['id_lang'];
                    $this->createAutoRedirect(
                        'brand/' . $old_rewrite,
                        'brand/' . $new_rewrite,
                        'manufacturer',
                        $id_manufacturer,
                        $id_lang
                    );
                }
            }
        }
    }

    /**
     * Track Supplier URL changes
     */
    public function hookActionObjectSupplierUpdateAfter($params)
    {
        if (!isset($params['object'])) {
            return;
        }
        
        $supplier = $params['object'];
        $id_supplier = (int)$supplier->id;
        
        $old_name = Db::getInstance()->getValue(
            'SELECT name 
            FROM `' . _DB_PREFIX_ . 'supplier`
            WHERE id_supplier = ' . $id_supplier
        );
        
        if ($old_name && $supplier->name && $old_name != $supplier->name) {
            $old_rewrite = Tools::str2url($old_name);
            $new_rewrite = Tools::str2url($supplier->name);
            
            if ($old_rewrite != $new_rewrite) {
                foreach (Language::getLanguages(false) as $lang) {
                    $id_lang = (int)$lang['id_lang'];
                    $this->createAutoRedirect(
                        'supplier/' . $old_rewrite,
                        'supplier/' . $new_rewrite,
                        'supplier',
                        $id_supplier,
                        $id_lang
                    );
                }
            }
        }
    }

    /**
     * Create automatic redirect when URL changes
     */
    protected function createAutoRedirect($old_path, $new_path, $entity_type, $entity_id, $id_lang)
    {
        $lang_code = Language::getIsoById($id_lang);
        
        // Build full URLs
        $old_url = $lang_code . '/' . $old_path;
        $new_url = '/' . $lang_code . '/' . $new_path;
        
        // Check if redirect already exists
        $exists = Db::getInstance()->getValue(
            'SELECT id_seo_redirect 
            FROM `' . _DB_PREFIX_ . 'seo_redirect`
            WHERE old_url = "' . pSQL($old_url) . '"'
        );
        
        if ($exists) {
            // Update existing redirect
            Db::getInstance()->update('seo_redirect', [
                'new_url' => pSQL($new_url),
                'date_upd' => date('Y-m-d H:i:s'),
            ], 'id_seo_redirect = ' . (int)$exists);
        } else {
            // Insert new redirect
            $data = [
                'old_url' => pSQL($old_url),
                'new_url' => pSQL($new_url),
                'redirect_type' => '301',
                'entity_type' => pSQL($entity_type),
                'entity_id' => (int)$entity_id,
                'is_active' => 1,
                'auto_generated' => 1,
                'date_add' => date('Y-m-d H:i:s'),
                'date_upd' => date('Y-m-d H:i:s'),
            ];
            
            Db::getInstance()->insert('seo_redirect', $data);
        }
        
        // Log history
        $history = [
            'entity_type' => pSQL($entity_type),
            'entity_id' => (int)$entity_id,
            'old_rewrite' => pSQL($old_path),
            'new_rewrite' => pSQL($new_path),
            'id_lang' => (int)$id_lang,
            'date_add' => date('Y-m-d H:i:s'),
        ];
        
        Db::getInstance()->insert('seo_redirect_history', $history);
    }

    /**
     * Get redirect by old URL
     */
    protected function getRedirect($old_url)
    {
        return Db::getInstance()->getRow(
            'SELECT * 
            FROM `' . _DB_PREFIX_ . 'seo_redirect`
            WHERE old_url = "' . pSQL($old_url) . '"
            AND is_active = 1
            LIMIT 1'
        );
    }

    /**
     * Update redirect hit counter
     */
    protected function updateRedirectHits($id_redirect)
    {
        Db::getInstance()->execute(
            'UPDATE `' . _DB_PREFIX_ . 'seo_redirect`
            SET hits = hits + 1, 
                last_hit = "' . date('Y-m-d H:i:s') . '"
            WHERE id_seo_redirect = ' . (int)$id_redirect
        );
    }

    /**
     * Get module configuration page
     */
    public function getContent()
    {
        $output = '';
        
        if (Tools::isSubmit('submitBulkImport')) {
            $output .= $this->processBulkImport();
        }
        
        $output .= $this->displayInfo();
        $output .= $this->displayConfigurationForm();
        
        return $output;
    }

    protected function displayInfo()
    {
        return $this->displayInformation(
            $this->l('Manage your SEO redirects from: ') . 
            '<a href="' . $this->context->link->getAdminLink('AdminSeoRedirects') . '">' .
            $this->l('SEO Redirects Menu') . '</a>'
        );
    }

    protected function displayConfigurationForm()
    {
        $helper = new HelperForm();
        $helper->module = $this;
        $helper->name_controller = $this->name;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->currentIndex = AdminController::$currentIndex . '&configure=' . $this->name;
        $helper->submit_action = 'submitBulkImport';
        $helper->bootstrap = true;

        $helper->fields_value['bulk_redirects'] = '';

        return $helper->generateForm([
            [
                'form' => [
                    'legend' => [
                        'title' => $this->l('Quick Bulk Import'),
                        'icon' => 'icon-upload'
                    ],
                    'description' => $this->l('For full import features, use the SEO Redirects menu.'),
                    'input' => [
                        [
                            'type' => 'textarea',
                            'label' => $this->l('Redirects (one per line)'),
                            'name' => 'bulk_redirects',
                            'desc' => $this->l('Format: old-url => new-url'),
                            'rows' => 5,
                            'cols' => 100,
                        ],
                    ],
                    'submit' => [
                        'title' => $this->l('Import'),
                        'class' => 'btn btn-default pull-right'
                    ]
                ]
            ]
        ]);
    }

    protected function processBulkImport()
    {
        $bulk_redirects = Tools::getValue('bulk_redirects');
        $lines = explode("\n", $bulk_redirects);
        $imported = 0;
        
        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line) || substr($line, 0, 1) === '#') {
                continue;
            }
            
            if (preg_match('/^(.+?)\s*(?:=>|\t|  +)\s*(.+?)$/i', $line, $matches)) {
                $old_url = trim($matches[1]);
                $new_url = trim($matches[2]);
                
                $data = [
                    'old_url' => pSQL($old_url),
                    'new_url' => pSQL($new_url),
                    'redirect_type' => '301',
                    'is_active' => 1,
                    'auto_generated' => 0,
                    'date_add' => date('Y-m-d H:i:s'),
                    'date_upd' => date('Y-m-d H:i:s'),
                ];
                
                if (Db::getInstance()->insert('seo_redirect', $data, false, true, Db::REPLACE)) {
                    $imported++;
                }
            }
        }
        
        return $this->displayConfirmation(
            sprintf($this->l('Successfully imported %d redirects.'), $imported)
        );
    }
}