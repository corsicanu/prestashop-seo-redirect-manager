<?php
/**
 * Admin Controller for SEO Redirects
 * File: controllers/admin/AdminSeoRedirectsController.php
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

require_once _PS_MODULE_DIR_ . 'seoredirectmanager/classes/SeoRedirect.php';

class AdminSeoRedirectsController extends ModuleAdminController
{
    public function __construct()
    {
        $this->bootstrap = true;
        $this->table = 'seo_redirect';
        $this->className = 'SeoRedirect';
        $this->identifier = 'id_seo_redirect';
        $this->lang = false;
        $this->addRowAction('edit');
        $this->addRowAction('delete');
        
        $this->bulk_actions = [
            'delete' => [
                'text' => $this->l('Delete selected'),
                'icon' => 'icon-trash',
                'confirm' => $this->l('Delete selected items?')
            ],
            'enableSelection' => [
                'text' => $this->l('Enable selection'),
                'icon' => 'icon-power-off text-success'
            ],
            'disableSelection' => [
                'text' => $this->l('Disable selection'),
                'icon' => 'icon-power-off text-danger'
            ]
        ];

        $this->fields_list = [
            'id_seo_redirect' => [
                'title' => $this->l('ID'),
                'align' => 'center',
                'class' => 'fixed-width-xs'
            ],
            'old_url' => [
                'title' => $this->l('Old URL'),
                'filter_key' => 'a!old_url'
            ],
            'new_url' => [
                'title' => $this->l('New URL'),
                'filter_key' => 'a!new_url'
            ],
            'redirect_type' => [
                'title' => $this->l('Type'),
                'align' => 'center',
                'class' => 'fixed-width-xs',
                'type' => 'select',
                'list' => [
                    '301' => '301 (Permanent)',
                    '302' => '302 (Temporary)'
                ],
                'filter_key' => 'a!redirect_type'
            ],
            'entity_type' => [
                'title' => $this->l('Entity Type'),
                'align' => 'center',
                'class' => 'fixed-width-sm'
            ],
            'auto_generated' => [
                'title' => $this->l('Auto'),
                'align' => 'center',
                'active' => 'status',
                'type' => 'bool',
                'class' => 'fixed-width-xs',
                'orderby' => false
            ],
            'hits' => [
                'title' => $this->l('Hits'),
                'align' => 'center',
                'class' => 'fixed-width-xs'
            ],
            'last_hit' => [
                'title' => $this->l('Last Hit'),
                'type' => 'datetime',
                'align' => 'center'
            ],
            'is_active' => [
                'title' => $this->l('Active'),
                'align' => 'center',
                'active' => 'status',
                'type' => 'bool',
                'class' => 'fixed-width-xs',
                'orderby' => false
            ],
        ];

        parent::__construct();
    }

    public function renderForm()
    {
        $this->fields_form = [
            'legend' => [
                'title' => $this->l('Redirect'),
                'icon' => 'icon-link'
            ],
            'input' => [
                [
                    'type' => 'text',
                    'label' => $this->l('Old URL'),
                    'name' => 'old_url',
                    'required' => true,
                    'desc' => $this->l('The old URL path (without domain). Example: en/old-product-name'),
                    'col' => 6
                ],
                [
                    'type' => 'text',
                    'label' => $this->l('New URL'),
                    'name' => 'new_url',
                    'required' => true,
                    'desc' => $this->l('The new URL path or full URL. Example: /en/new-product-name'),
                    'col' => 6
                ],
                [
                    'type' => 'select',
                    'label' => $this->l('Redirect Type'),
                    'name' => 'redirect_type',
                    'required' => true,
                    'options' => [
                        'query' => [
                            ['id' => '301', 'name' => '301 - Permanent Redirect (SEO Recommended)'],
                            ['id' => '302', 'name' => '302 - Temporary Redirect']
                        ],
                        'id' => 'id',
                        'name' => 'name'
                    ],
                    'desc' => $this->l('301 redirects are recommended for SEO as they transfer page authority'),
                    'col' => 3
                ],
                [
                    'type' => 'switch',
                    'label' => $this->l('Active'),
                    'name' => 'is_active',
                    'required' => false,
                    'is_bool' => true,
                    'values' => [
                        [
                            'id' => 'active_on',
                            'value' => 1,
                            'label' => $this->l('Enabled')
                        ],
                        [
                            'id' => 'active_off',
                            'value' => 0,
                            'label' => $this->l('Disabled')
                        ]
                    ]
                ]
            ],
            'submit' => [
                'title' => $this->l('Save'),
            ]
        ];

        return parent::renderForm();
    }

    public function renderList()
    {
        // Add custom toolbar buttons
        $this->toolbar_btn['new'] = [
            'href' => self::$currentIndex . '&add' . $this->table . '&token=' . $this->token,
            'desc' => $this->l('Add new redirect')
        ];

        $this->toolbar_btn['import'] = [
            'href' => self::$currentIndex . '&bulkImport&token=' . $this->token,
            'desc' => $this->l('Bulk Import'),
            'icon' => 'process-icon-upload'
        ];

        $this->toolbar_btn['cleanup'] = [
            'href' => self::$currentIndex . '&cleanup&token=' . $this->token,
            'desc' => $this->l('Clean Old Redirects'),
            'icon' => 'process-icon-eraser'
        ];

        // Add statistics panel
        $this->context->smarty->assign([
            'total_redirects' => $this->getTotalRedirects(),
            'active_redirects' => $this->getActiveRedirects(),
            'auto_redirects' => $this->getAutoRedirects(),
            'total_hits' => $this->getTotalHits(),
        ]);

        $stats_panel = $this->context->smarty->fetch(
            _PS_MODULE_DIR_ . 'seoredirectmanager/views/templates/admin/stats_panel.tpl'
        );

        return $stats_panel . parent::renderList();
    }

    public function initProcess()
    {
        if (Tools::isSubmit('bulkImport')) {
            $this->action = 'bulkImport';
        } elseif (Tools::isSubmit('cleanup')) {
            $this->action = 'cleanup';
        } else {
            parent::initProcess();
        }
    }

    public function processBulkImport()
    {
        $this->context->smarty->assign([
            'action_url' => self::$currentIndex . '&submitBulkImportForm&token=' . $this->token,
        ]);

        $this->content = $this->context->smarty->fetch(
            _PS_MODULE_DIR_ . 'seoredirectmanager/views/templates/admin/bulk_import.tpl'
        );
    }

    public function processCleanup()
    {
        // Delete redirects with 0 hits that are older than 6 months
        $date_limit = date('Y-m-d H:i:s', strtotime('-6 months'));
        
        $deleted = Db::getInstance()->execute(
            'DELETE FROM `' . _DB_PREFIX_ . 'seo_redirect`
            WHERE hits = 0 
            AND auto_generated = 0
            AND date_add < "' . pSQL($date_limit) . '"'
        );

        if ($deleted) {
            $this->confirmations[] = $this->l('Old unused redirects have been deleted.');
        } else {
            $this->informations[] = $this->l('No old redirects to clean up.');
        }
    }

    public function postProcess()
    {
        if (Tools::isSubmit('submitBulkImportForm')) {
            return $this->processSubmitBulkImport();
        }

        return parent::postProcess();
    }

    protected function processSubmitBulkImport()
    {
        $bulk_redirects = Tools::getValue('bulk_redirects');
        $lines = explode("\n", $bulk_redirects);
        $imported = 0;
        $errors = [];

        foreach ($lines as $line_num => $line) {
            $line = trim($line);
            if (empty($line) || substr($line, 0, 1) === '#') {
                continue;
            }

            // Support multiple formats: => or tab or multiple spaces
            if (preg_match('/^(.+?)\s*(?:=>|\t|  +)\s*(.+?)$/i', $line, $matches)) {
                $old_url = trim($matches[1]);
                $new_url = trim($matches[2]);

                // Validate URLs
                if (empty($old_url) || empty($new_url)) {
                    $errors[] = sprintf($this->l('Line %d: Empty URL found'), $line_num + 1);
                    continue;
                }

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
                } else {
                    $errors[] = sprintf($this->l('Line %d: Database error'), $line_num + 1);
                }
            } else {
                $errors[] = sprintf($this->l('Line %d: Invalid format'), $line_num + 1);
            }
        }

        if ($imported > 0) {
            $this->confirmations[] = sprintf($this->l('Successfully imported %d redirects.'), $imported);
        }

        if (!empty($errors)) {
            $this->errors = array_merge($this->errors, array_slice($errors, 0, 10)); // Show max 10 errors
            if (count($errors) > 10) {
                $this->errors[] = sprintf($this->l('...and %d more errors'), count($errors) - 10);
            }
        }

        $this->redirect_after = self::$currentIndex . '&token=' . $this->token;
    }

    protected function getTotalRedirects()
    {
        return (int)Db::getInstance()->getValue('SELECT COUNT(*) FROM `' . _DB_PREFIX_ . 'seo_redirect`');
    }

    protected function getActiveRedirects()
    {
        return (int)Db::getInstance()->getValue(
            'SELECT COUNT(*) FROM `' . _DB_PREFIX_ . 'seo_redirect` WHERE is_active = 1'
        );
    }

    protected function getAutoRedirects()
    {
        return (int)Db::getInstance()->getValue(
            'SELECT COUNT(*) FROM `' . _DB_PREFIX_ . 'seo_redirect` WHERE auto_generated = 1'
        );
    }

    protected function getTotalHits()
    {
        return (int)Db::getInstance()->getValue('SELECT SUM(hits) FROM `' . _DB_PREFIX_ . 'seo_redirect`');
    }

    public function processBulkEnableSelection()
    {
        foreach (Tools::getValue($this->table . 'Box') as $id) {
            $redirect = new SeoRedirect((int)$id);
            $redirect->is_active = 1;
            $redirect->update();
        }
        
        $this->redirect_after = self::$currentIndex . '&conf=5&token=' . $this->token;
    }

    public function processBulkDisableSelection()
    {
        foreach (Tools::getValue($this->table . 'Box') as $id) {
            $redirect = new SeoRedirect((int)$id);
            $redirect->is_active = 0;
            $redirect->update();
        }
        
        $this->redirect_after = self::$currentIndex . '&conf=5&token=' . $this->token;
    }
}