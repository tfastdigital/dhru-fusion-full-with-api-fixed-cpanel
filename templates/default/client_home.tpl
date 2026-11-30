<div class="dashboard-content pt-2">

    {if $notification.success}
        <div class="alert alert-success border-0 shadow-sm mb-4">{$notification.success}</div>
    {elseif $notification.error}
        <div class="alert alert-danger border-0 shadow-sm mb-4">{$notification.error}</div>
    {elseif $notification.info}
        <div class="alert alert-info border-0 shadow-sm mb-4">{$notification.info}</div>
    {/if}

    {if $ht_ui.show_dashboard_2fa && !$userdetails.twofa}
        <div class="alert ht-alert-2fa d-flex align-items-center justify-content-between mb-4">
            <div><i class="fas fa-shield-alt mr-2"></i><strong>Two-Factor Authentication is disabled.</strong> Protect your account and balance.</div>
            <a href="settings/action/logins/towstep/true" class="btn btn-sm btn-light font-weight-bold">Enable</a>
        </div>
    {/if}

    {assign var="available" value=$userstats.imeiservice.total.4+$userstats.fileservice.total.4+$userstats.serverservice.total.4}
    {assign var="pending" value=$userstats.imeiservice.total.0+$userstats.fileservice.total.0+$userstats.serverservice.total.0+$userstats.imeiservice.total.1+$userstats.fileservice.total.1+$userstats.serverservice.total.1}
    {assign var="rejected" value=$userstats.imeiservice.total.2+$userstats.fileservice.total.2+$userstats.serverservice.total.2}
    {assign var="total" value=$userstats.imeiservice.totalorder+$userstats.fileservice.totalorder+$userstats.serverservice.totalorder}

    {if $ht_ui.show_dashboard_balances}
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="ht-card">
                <div class="ht-card-title">{$lang.yourcurrentbalance|default:'Your Current Balance'}</div>
                <div class="ht-card-value text-success mb-2">
                    {$userdetails.currency.prefix} {$userdetails.credit.credit|default:0|string_format:"%.2f"} {$userdetails.currency.suffix}
                </div>
                <a href="addfunds" class="btn btn-sm ht-btn-crimson"><i class="fas fa-plus-circle mr-1"></i> Buy Credit</a>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="ht-card">
                <div class="ht-card-title">Unpaid Balance</div>
                <div class="ht-card-value">{$userdetails.currency.prefix} {$userdetails.credit.unpaid|default:0|string_format:"%.2f"}</div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="ht-card">
                <div class="ht-card-title">Total Receipts</div>
                <div class="ht-card-value">{$userdetails.currency.prefix} {$userdetails.credit.totalreceipts|default:0|string_format:"%.2f"}</div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="ht-card">
                <div class="ht-card-title">Locked Amount</div>
                <div class="ht-card-value text-warning">{$userdetails.currency.prefix} {$userdetails.credit.locked|default:0|string_format:"%.2f"}</div>
            </div>
        </div>
    </div>
    {/if}

    <div class="row">
        {if $ht_ui.show_dashboard_orders}
        <div class="col-lg-8 mb-4">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="ht-card" onclick="window.location.href='{$imeiorderavailable|default:'imeiorders.php'}'" style="cursor:pointer">
                        <div class="ht-card-title">{$lang.orderprocessuccess|default:'Orders process successfully'}</div>
                        <div class="ht-card-value text-success">{$available|default:0} <small class="text-muted">/ {$total|default:0}</small></div>
                        <div class="progress mt-2" style="height:6px;"><div class="progress-bar bg-success" style="width:100%"></div></div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="ht-card" onclick="window.location.href='{$imeiorderpending|default:'imeiorders.php'}'" style="cursor:pointer">
                        <div class="ht-card-title">{$lang.orderinproces|default:'Orders in process'}</div>
                        <div class="ht-card-value text-warning">{$pending|default:0} <small class="text-muted">/ {$total|default:0}</small></div>
                        <div class="progress mt-2" style="height:6px;"><div class="progress-bar bg-warning" style="width:50%"></div></div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="ht-card" onclick="window.location.href='{$imeiorderrejected|default:'imeiorders.php'}'" style="cursor:pointer">
                        <div class="ht-card-title">{$lang.orderprocesfail|default:'Orders process fails'}</div>
                        <div class="ht-card-value text-danger">{$rejected|default:0} <small class="text-muted">/ {$total|default:0}</small></div>
                        <div class="progress mt-2" style="height:6px;"><div class="progress-bar bg-danger" style="width:100%"></div></div>
                    </div>
                </div>
            </div>

            {if $ht_ui.show_android_btn}
                <div class="mt-2">
                    <a href="{$ht_ui.android_app_url|default:'#'}" class="btn ht-btn-android">
                        <i class="fab fa-android mr-2"></i> Android App
                    </a>
                </div>
            {/if}
        </div>
        {/if}

        {if $ht_ui.show_dashboard_announcements}
        <div class="col-lg-4 mb-4">
            <div class="ht-card">
                <div class="ht-card-title"><i class="fas fa-bullhorn mr-1 text-danger"></i> Announcements</div>
                <div style="max-height:240px;overflow-y:auto;">
                    {if $news}
                        {foreach from=$news item=n}
                            <div class="border-bottom pb-2 mb-2">
                                <div class="small text-muted">{$n.date}</div>
                                <div class="font-weight-bold small">{$n.title}</div>
                            </div>
                        {/foreach}
                    {else}
                        <p class="text-muted small mb-0">No recent announcements.</p>
                    {/if}
                </div>
            </div>
        </div>
        {/if}
    </div>
</div>
