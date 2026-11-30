<!DOCTYPE html>
<!--[if lt IE 10]> <html  lang="en" class="iex"> <![endif]-->
<!--[if (gt IE 10)|!(IE)]><!-->
<html lang="en" class="no-js js">
<!--<![endif]-->
<head>

    {include file="templates/default/chunks/header-head.tpl"}
    {assign var=unique_id value=10|mt_rand:20000}

    {if $loggedin}
        {assign var=theme value=$userdetails.themesettings|json_decode:1}
    {/if}

    {if $theme.mode eq 'dark'}
        <link rel="stylesheet" href="templates/default/css/themes/dark.css?{$catchver}{$unique_id}" />
    {elseif $themecolor eq 'default'}
        <link rel="stylesheet" href="templates/default/css/themes/theme8.css?{$catchver}{$unique_id}" />
    {else}
        <link rel="stylesheet" href="templates/default/css/themes/{$themecolor}.css?{$catchver}{$unique_id}" />
    {/if}

    <link rel="stylesheet" href="templates/default/css/gsm-style.css?v={$unique_id}" />
    <link rel="stylesheet" href="templates/default/css/halabtech-ui.css?v={$unique_id}" />

    {$extrahtmlcode}

</head>

<body class="ht-theme {if $theme.mode eq 'dark'}ht-dark{/if} {$template} tpl-{$tpl} page-{if $page}{$page}{else}index{/if} {if $cart}cart{else}no-cart{/if}">
 
{$livehelp_code}

{$svgbg}

{include file="templates/default/chunks/pre-loader.tpl"}
{include file="templates/default/chunks/loader.tpl"}

<!-- Define Menu Functions (Hidden but available) -->
<div style="display:none">
    <fragment>
        {function name=afterloginmenu}
            <li class="nav-item dropdown d-block d-lg-none">
                <a  class="nav-link d-block d-lg-none dropdown-toggle" href="#"> {$lang.products}  <i class="fal fa-chevron-down"></i></a>
                {$listproducts}
            </li>
            {include file="templates/default/chunks/menu-reseller.tpl"}
            {include file="templates/default/chunks/menu-profile.tpl"}
        {/function}

        {function name=beforeloginmenu}
            <li class="nav-item">
                <div class="d-none d-lg-flex align-items-center  pl-3">
                    <a  class="nav-link   btn p-2 px-3  bg-secondary"    data-keyboard="true"   data-toggle="modal" data-target="#login" href="#">
                        <span class="lg-icon">
                            <i class="fas fa-lock"></i>
                        </span> {$lang.login}
                    </a>
                </div>
            </li>
        {/function}
    </fragment>
</div>

{if $ht_ui.show_tickers}
<div class="ht-ticker-wrap">
    {if $ht_ui.ticker1_text}
    <div class="ht-slider-row" style="background-color: {$ht_ui.ticker1_bg|default:'#dc185f'};">
        <div class="ht-marquee-track">{$ht_ui.ticker1_text}</div>
    </div>
    {/if}
    {if $ht_ui.ticker2_text}
    <div class="ht-slider-row" style="background-color: {$ht_ui.ticker2_bg|default:'#fbc200'};">
        <div class="ht-marquee-track">{$ht_ui.ticker2_text}</div>
    </div>
    {/if}
    {if $ht_ui.ticker3_text}
    <div class="ht-slider-row" style="background-color: {$ht_ui.ticker3_bg|default:'#01abbe'};">
        <div class="ht-marquee-track">{$ht_ui.ticker3_text}</div>
    </div>
    {/if}
</div>
{/if}

<div class="ht-header-top">
    <div class="container d-flex flex-wrap align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            {if $ht_ui.telegram_url}
                <a href="{$ht_ui.telegram_url}" target="_blank" class="mr-3"><i class="fab fa-telegram-plane mr-1"></i> Telegram Support</a>
            {/if}
            {if $ht_ui.support_email}
                <a href="mailto:{$ht_ui.support_email}"><i class="fas fa-envelope mr-1"></i> {$ht_ui.support_email}</a>
            {/if}
        </div>
        <div class="d-flex align-items-center">
            {include file="templates/default/chunks/currency-language.tpl"}
            <div class="dropdown ml-3">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown" title="Theme &amp; Layout">
                    <i class="fas fa-cog"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right p-2">
                    <h6 class="dropdown-header">Theme Mode</h6>
                    <a class="dropdown-item" href="#" onclick="$('body').removeClass('ht-dark');return false;"><i class="fas fa-sun mr-1"></i> Light Mode</a>
                    <a class="dropdown-item" href="#" onclick="$('body').addClass('ht-dark');return false;"><i class="fas fa-moon mr-1"></i> Dark Mode</a>
                </div>
            </div>
        </div>
    </div>
</div>

<nav class="navbar navbar-expand-lg navbar-dark ht-header-bottom">
    <div class="container">
        <button class="btn btn-link text-white p-0 mr-2 ht-drawer-open" type="button" aria-label="Open menu" title="Menu">
            <i class="fas fa-bars" style="font-size:18px;"></i>
        </button>
        <a class="navbar-brand" href="index.php">
            {if $logo}<img src="{$logo}" style="max-height: 36px;" alt="{$ht_ui.brand_name}" />{else}{$ht_ui.brand_name|default:'HALABTECH SERVER'}{/if}
        </a>
        <button class="navbar-toggler ht-drawer-open" type="button" aria-label="Open menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="htMainNav">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item {if $currentpage eq 'index'}active{/if}">
                    <a class="nav-link" href="{if $loggedin}main{else}index.php{/if}">Home</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">Reseller Pricing</a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="resellerpricing/imei">IMEI Service</a>
                        <a class="dropdown-item" href="resellerpricing/server">Server Service</a>
                        <a class="dropdown-item" href="resellerpricing/file">File Service</a>
                        <a class="dropdown-item" href="resellerpricing/remote">Remote Service</a>
                    </div>
                </li>
                {if $loggedin}
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">Place an order</a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="resellerplaceorder/imei">IMEI Service</a>
                        <a class="dropdown-item" href="resellerplaceorder/server">Server &amp; Card &amp; Games Service</a>
                        <a class="dropdown-item" href="resellerplaceorder/file">File Service</a>
                        <a class="dropdown-item" href="resellerplaceorder/remote">Remote Service</a>
                    </div>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">Order History</a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="orders/imei/status/all">IMEI Orders</a>
                        <a class="dropdown-item" href="orders/action/newserver/status/all">Server Orders</a>
                        <a class="dropdown-item" href="orders/action/file/status/all">File Orders</a>
                        <a class="dropdown-item" href="orders/action/remote/status/all">Remote Orders</a>
                    </div>
                </li>
                {/if}
                {if $ht_ui.show_navbar_halabtech_links}
                <li class="nav-item"><a class="nav-link" href="{$ht_ui.payment_page_url|default:'pages/Payment'}">Payment Method</a></li>
                <li class="nav-item"><a class="nav-link" href="{$ht_ui.disclaimer_page_url|default:'pages/Disclaimer'}">Disclaimer</a></li>
                <li class="nav-item"><a class="nav-link" href="{$ht_ui.reseller_page_url|default:'pages/DISTRIBUTOR'}">Be A Reseller &#9889;</a></li>
                <li class="nav-item"><a class="nav-link" href="{$ht_ui.offer_page_url|default:'pages/Offer'}">Offer</a></li>
                {else}
                <li class="nav-item"><a class="nav-link" href="{$ht_ui.firmware_url|default:'#'}" target="_blank">All Firmware</a></li>
                <li class="nav-item"><a class="nav-link" href="contactus">Contact Us</a></li>
                {/if}
            </ul>
            <div class="d-flex align-items-center my-2 my-lg-0">
                {if $loggedin}
                    <a class="btn btn-sm btn-outline-light mr-2" href="addfunds"><i class="fas fa-plus mr-1"></i> +Add Funds</a>
                    <div class="dropdown">
                        <a href="#" class="btn btn-sm ht-btn-crimson dropdown-toggle" data-toggle="dropdown">
                            <i class="fas fa-user-circle mr-1"></i> {$userdetails.firstname|default:$userdetails.username} &middot; {$userdetails.currency.prefix} {$userdetails.credit.credit|default:0}
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="main"><i class="fas fa-tachometer-alt mr-1"></i> Dashboard</a>
                            <a class="dropdown-item" href="settings/profile"><i class="fas fa-user mr-1"></i> Profile</a>
                            <a class="dropdown-item" href="settings/statement"><i class="fas fa-list-alt mr-1"></i> My Statement</a>
                            <a class="dropdown-item" href="settings/voucher"><i class="fas fa-ticket-alt mr-1"></i> Recharge Voucher</a>
                            <a class="dropdown-item" href="settings/myservice"><i class="fas fa-server mr-1"></i> Service Status</a>
                            <a class="dropdown-item" href="settings/ticket"><i class="fas fa-life-ring mr-1"></i> My Tickets</a>
                            <a class="dropdown-item" href="settings/invoice"><i class="fas fa-file-invoice mr-1"></i> My Invoice</a>
                            <a class="dropdown-item" href="addfunds"><i class="fas fa-plus-circle mr-1"></i> +Add Funds</a>
                            <a class="dropdown-item" href="support"><i class="fas fa-headset mr-1"></i> Submit Ticket</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-danger" href="logout"><i class="fas fa-sign-out-alt mr-1"></i> Logout</a>
                        </div>
                    </div>
                {else}
                    <a class="btn btn-sm ht-btn-crimson mr-2" data-toggle="modal" data-target="#login" href="#">
                        <i class="fas fa-lock mr-1"></i> {$lang.login|default:'Login'}
                    </a>
                    <a class="btn btn-sm btn-outline-light" href="register">Register</a>
                {/if}
            </div>
        </div>
    </div>
</nav>

<!-- HalabTech Slide-Out Navigation Drawer -->
<div id="htDrawerBackdrop" class="ht-drawer-backdrop"></div>
<aside id="htSideDrawer" class="ht-drawer" aria-hidden="true">
    <div class="ht-drawer-header">
        <button type="button" class="ht-drawer-close" aria-label="Close menu"><i class="fas fa-arrow-left"></i></button>
        <div class="ht-drawer-avatar">
            {if $loggedin}
                {$userdetails.firstname|default:$userdetails.username|substr:0:1|upper}
            {else}
                <i class="fas fa-user"></i>
            {/if}
        </div>
        <div class="ht-drawer-user">
            {if $loggedin}
                <div class="ht-drawer-name">{$userdetails.firstname|default:$userdetails.username}</div>
                <div class="ht-drawer-email">{$userdetails.email|default:$userdetails.username}</div>
            {else}
                <div class="ht-drawer-name">{$ht_ui.brand_name|default:'HALABTECH SERVER'}</div>
                <div class="ht-drawer-email">Guest &middot; <a href="#" data-toggle="modal" data-target="#login" class="text-white text-underline ht-drawer-close-trigger">Login</a></div>
            {/if}
        </div>
    </div>
    <div class="ht-drawer-body">
        {if $loggedin}
            <a class="ht-drawer-item" href="main"><span>Client Area</span><i class="fas fa-chevron-right"></i></a>
            <div class="ht-drawer-section">PLACE AN ORDER</div>
            <a class="ht-drawer-item" href="resellerplaceorder/imei"><span>IMEI &amp; Remote Service</span><i class="fas fa-chevron-right"></i></a>
            <a class="ht-drawer-item" href="resellerplaceorder/server"><span>Server &amp; Card &amp; Games Service</span><i class="fas fa-chevron-right"></i></a>
            <a class="ht-drawer-item" href="resellerplaceorder/file"><span>File Service</span><i class="fas fa-chevron-right"></i></a>
            <div class="ht-drawer-section">ORDER HISTORY</div>
            <a class="ht-drawer-item" href="orders/imei/status/all"><span>IMEI Orders</span><i class="fas fa-chevron-right"></i></a>
            <a class="ht-drawer-item" href="orders/action/newserver/status/all"><span>Server Orders</span><i class="fas fa-chevron-right"></i></a>
            <a class="ht-drawer-item" href="orders/action/file/status/all"><span>File Orders</span><i class="fas fa-chevron-right"></i></a>
            <a class="ht-drawer-item" href="orders/action/remote/status/all"><span>Remote Orders</span><i class="fas fa-chevron-right"></i></a>
        {/if}
        <div class="ht-drawer-section">SERVICES &amp; INFO</div>
        <a class="ht-drawer-item" href="resellerpricing/imei"><span>Reseller Pricing</span><i class="fas fa-chevron-right"></i></a>
        <a class="ht-drawer-item" href="{$ht_ui.payment_page_url|default:'pages/Payment'}"><span>Payment Method</span><i class="fas fa-chevron-right"></i></a>
        <a class="ht-drawer-item" href="{$ht_ui.firmware_url|default:'#'}" target="_blank"><span>All Firmware</span><i class="fas fa-chevron-right"></i></a>
        <a class="ht-drawer-item" href="{$ht_ui.disclaimer_page_url|default:'pages/Disclaimer'}"><span>Disclaimer</span><i class="fas fa-chevron-right"></i></a>
        <a class="ht-drawer-item" href="{$ht_ui.reseller_page_url|default:'pages/DISTRIBUTOR'}"><span>Be A Reseller &#9889;</span><i class="fas fa-chevron-right"></i></a>
        <a class="ht-drawer-item" href="{$ht_ui.offer_page_url|default:'pages/Offer'}"><span>Offer</span><i class="fas fa-chevron-right"></i></a>
        {if $loggedin}
            <div class="ht-drawer-section">ACCOUNT</div>
            <a class="ht-drawer-item" href="addfunds"><span>+Add Funds</span><i class="fas fa-chevron-right"></i></a>
            <a class="ht-drawer-item" href="settings/profile"><span>Profile</span><i class="fas fa-chevron-right"></i></a>
            <a class="ht-drawer-item" href="settings/statement"><span>My Statement</span><i class="fas fa-chevron-right"></i></a>
            <a class="ht-drawer-item" href="settings/voucher"><span>Recharge Voucher</span><i class="fas fa-chevron-right"></i></a>
            <a class="ht-drawer-item" href="settings/myservice"><span>Service Status</span><i class="fas fa-chevron-right"></i></a>
            <a class="ht-drawer-item" href="settings/ticket"><span>My Tickets</span><i class="fas fa-chevron-right"></i></a>
            <a class="ht-drawer-item" href="settings/invoice"><span>My Invoice</span><i class="fas fa-chevron-right"></i></a>
            <a class="ht-drawer-item text-danger" href="logout"><span>Logout</span><i class="fas fa-chevron-right"></i></a>
        {else}
            <div class="ht-drawer-section">ACCOUNT</div>
            <a class="ht-drawer-item ht-drawer-close-trigger" data-toggle="modal" data-target="#login" href="#"><span>Login</span><i class="fas fa-chevron-right"></i></a>
            <a class="ht-drawer-item" href="register"><span>Register</span><i class="fas fa-chevron-right"></i></a>
        {/if}
    </div>
</aside>
<script>
(function () {
    var drawer = document.getElementById('htSideDrawer');
    var backdrop = document.getElementById('htDrawerBackdrop');
    if (!drawer || !backdrop) return;
    function openDrawer() {
        drawer.classList.add('open');
        backdrop.classList.add('open');
        drawer.setAttribute('aria-hidden', 'false');
    }
    function closeDrawer() {
        drawer.classList.remove('open');
        backdrop.classList.remove('open');
        drawer.setAttribute('aria-hidden', 'true');
    }
    document.querySelectorAll('.ht-drawer-open').forEach(function (el) {
        el.addEventListener('click', function (e) { e.preventDefault(); openDrawer(); });
    });
    document.querySelectorAll('.ht-drawer-close, .ht-drawer-close-trigger').forEach(function (el) {
        el.addEventListener('click', closeDrawer);
    });
    backdrop.addEventListener('click', closeDrawer);
})();
</script>

<div class="container py-4">
    {if !$currentpage|in_array:['index']}
        <nav aria-label="breadcrumb" class="mb-3">
            <div class="small text-muted">{$breadcrumbnav|default:$nav}</div>
        </nav>
    {/if}
    <div>
