{**
 * Statistics Panel Template
 * File: views/templates/admin/stats_panel.tpl
 *}

<div class="panel">
    <div class="panel-heading">
        <i class="icon-bar-chart"></i> {l s='Redirect Statistics' mod='seoredirectmanager'}
    </div>
    <div class="row">
        <div class="col-lg-3">
            <div class="alert alert-info">
                <p class="text-center">
                    <strong style="font-size: 32px;">{$total_redirects|escape:'html':'UTF-8'}</strong><br>
                    {l s='Total Redirects' mod='seoredirectmanager'}
                </p>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="alert alert-success">
                <p class="text-center">
                    <strong style="font-size: 32px;">{$active_redirects|escape:'html':'UTF-8'}</strong><br>
                    {l s='Active Redirects' mod='seoredirectmanager'}
                </p>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="alert alert-warning">
                <p class="text-center">
                    <strong style="font-size: 32px;">{$auto_redirects|escape:'html':'UTF-8'}</strong><br>
                    {l s='Auto-Generated' mod='seoredirectmanager'}
                </p>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="alert alert-info">
                <p class="text-center">
                    <strong style="font-size: 32px;">{$total_hits|escape:'html':'UTF-8'}</strong><br>
                    {l s='Total Hits' mod='seoredirectmanager'}
                </p>
            </div>
        </div>
    </div>
</div>