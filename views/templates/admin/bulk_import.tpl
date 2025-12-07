{**
 * Bulk Import Template
 * File: views/templates/admin/bulk_import.tpl
 *}

<div class="panel">
    <div class="panel-heading">
        <i class="icon-upload"></i> {l s='Bulk Import Redirects' mod='seoredirectmanager'}
    </div>
    
    <form action="{$action_url|escape:'html':'UTF-8'}" method="post" class="defaultForm form-horizontal">
        <div class="form-wrapper">
            <div class="form-group">
                <label class="control-label col-lg-3">
                    {l s='Format Guide' mod='seoredirectmanager'}
                </label>
                <div class="col-lg-9">
                    <div class="alert alert-info">
                        <h4>{l s='Supported Formats:' mod='seoredirectmanager'}</h4>
                        <ul>
                            <li><code>old-url => new-url</code> {l s='(Arrow notation)' mod='seoredirectmanager'}</li>
                            <li><code>old-url    new-url</code> {l s='(Tab or multiple spaces)' mod='seoredirectmanager'}</li>
                        </ul>
                        <h4>{l s='Examples:' mod='seoredirectmanager'}</h4>
                        <pre style="background: white; padding: 10px; border: 1px solid #ddd;">en/old-product-123 => /en/new-product
en/discontinued-item => /en/replacement-product
de/alte-seite => /de/neue-seite</pre>
                        <p><strong>{l s='Tips:' mod='seoredirectmanager'}</strong></p>
                        <ul>
                            <li>{l s='One redirect per line' mod='seoredirectmanager'}</li>
                            <li>{l s='Lines starting with # are ignored (comments)' mod='seoredirectmanager'}</li>
                            <li>{l s='All redirects will be created as 301 (permanent)' mod='seoredirectmanager'}</li>
                            <li>{l s='Duplicate old URLs will be updated with new targets' mod='seoredirectmanager'}</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label class="control-label col-lg-3 required">
                    {l s='Redirects' mod='seoredirectmanager'}
                </label>
                <div class="col-lg-9">
                    <textarea name="bulk_redirects" rows="15" class="form-control" required="required"
                        placeholder="en/old-url-1 => /en/new-url-1{"\n"}en/old-url-2 => /en/new-url-2"></textarea>
                    <p class="help-block">
                        {l s='Paste your redirects here, one per line' mod='seoredirectmanager'}
                    </p>
                </div>
            </div>
        </div>
        
        <div class="panel-footer">
            <button type="submit" name="submitBulkImportForm" class="btn btn-default pull-right">
                <i class="process-icon-upload"></i> {l s='Import Redirects' mod='seoredirectmanager'}
            </button>
            <a href="{$smarty.server.HTTP_REFERER|escape:'html':'UTF-8'}" class="btn btn-default">
                <i class="process-icon-cancel"></i> {l s='Cancel' mod='seoredirectmanager'}
            </a>
        </div>
    </form>
</div>

<div class="panel">
    <div class="panel-heading">
        <i class="icon-file-text"></i> {l s='Export Old URLs' mod='seoredirectmanager'}
    </div>
    <div class="alert alert-warning">
        <h4>{l s='Before changing URLs:' mod='seoredirectmanager'}</h4>
        <ol>
            <li>{l s='Export your current URLs from the database' mod='seoredirectmanager'}</li>
            <li>{l s='Change your product/category rewrites' mod='seoredirectmanager'}</li>
            <li>{l s='The module will automatically create redirects' mod='seoredirectmanager'}</li>
        </ol>
        <p><strong>{l s='SQL to export current product URLs:' mod='seoredirectmanager'}</strong></p>
        <p class="help-block">{l s='Note: Replace PREFIX_ with your database prefix (e.g., ps_)' mod='seoredirectmanager'}</p>
        <pre style="background: white; padding: 10px; border: 1px solid #ddd;">SELECT CONCAT(l.iso_code, '/', pl.link_rewrite) as old_url, p.id_product
FROM PREFIX_product_lang pl
INNER JOIN PREFIX_lang l ON pl.id_lang = l.id_lang
INNER JOIN PREFIX_product p ON pl.id_product = p.id_product
WHERE p.active = 1
ORDER BY p.id_product, l.id_lang;</pre>
    </div>
</div>