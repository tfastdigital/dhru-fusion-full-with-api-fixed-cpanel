<?php
if (!isset($_SESSION["adminid"])) {
    exit;
}
require_once ROOTDIR . "/includes/halabtech.ui.inc.php";

$savedNotice = "";
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["save_ht_ui"])) {
    $current = getHalabtechUISettings();
    $checkboxes = [
        "enabled", "show_navbar_halabtech_links", "show_tickers", "show_hero", "show_features",
        "show_dashboard_2fa", "show_dashboard_balances", "show_dashboard_orders",
        "show_dashboard_announcements", "show_android_btn", "show_floating_help",
        "show_footer_newsletter", "show_payment_badges",
    ];
    $newData = [];
    foreach ($current as $k => $defaultVal) {
        if (in_array($k, $checkboxes, true)) {
            $newData[$k] = !empty($_POST[$k]) ? 1 : 0;
        } else {
            $newData[$k] = isset($_POST[$k]) ? trim((string) $_POST[$k]) : $defaultVal;
        }
    }
    $json = json_encode($newData, JSON_UNESCAPED_UNICODE);
    saveConfigers("halabtech_ui", $json);
    $savedNotice = "<div class=\"alert\" style=\"background:#d4edda;color:#155724;border:1px solid #c3e6cb;\">HalabTech Theme &amp; Homepage settings saved successfully.</div>";
}

$ui = getHalabtechUISettings();
$h = function ($v) {
    return htmlspecialchars((string) $v, ENT_QUOTES, "UTF-8");
};
?>
<div class="container-fluid py-3">
    <h3 class="mb-3">HalabTech Theme &amp; Homepage Controls</h3>
    <?php echo $savedNotice; ?>
    <form method="post" action="main2.php?page=halabtechsettings">
        <input type="hidden" name="save_ht_ui" value="1" />

        <div class="card mb-3">
            <div class="card-header fw-bold">General &amp; Branding</div>
            <div class="card-body row g-3">
                <div class="col-md-12">
                    <label><input type="checkbox" name="enabled" value="1" <?php echo $ui["enabled"] ? "checked" : ""; ?> /> Enable HalabTech User UI &amp; Homepage Theme</label>
                </div>
                <div class="col-md-4"><label class="form-label">Brand Name</label><input class="form-control" name="brand_name" value="<?php echo $h($ui["brand_name"]); ?>" /></div>
                <div class="col-md-4"><label class="form-label">Support Email</label><input class="form-control" name="support_email" value="<?php echo $h($ui["support_email"]); ?>" /></div>
                <div class="col-md-4"><label class="form-label">Telegram URL</label><input class="form-control" name="telegram_url" value="<?php echo $h($ui["telegram_url"]); ?>" /></div>
                <div class="col-md-4"><label class="form-label">WhatsApp URL</label><input class="form-control" name="whatsapp_url" value="<?php echo $h($ui["whatsapp_url"]); ?>" /></div>
                <div class="col-md-4"><label class="form-label">All Firmware URL</label><input class="form-control" name="firmware_url" value="<?php echo $h($ui["firmware_url"]); ?>" /></div>
                <div class="col-md-4"><label class="form-label">Android App URL</label><input class="form-control" name="android_app_url" value="<?php echo $h($ui["android_app_url"]); ?>" /></div>
                <div class="col-md-12 pt-2">
                    <label><input type="checkbox" name="show_navbar_halabtech_links" value="1" <?php echo $ui["show_navbar_halabtech_links"] ? "checked" : ""; ?> /> Show HalabTech Navbar Pages (Payment Method, Disclaimer, Be A Reseller, Offer)</label>
                </div>
                <div class="col-md-3"><label class="form-label">Payment Method URL</label><input class="form-control" name="payment_page_url" value="<?php echo $h($ui["payment_page_url"]); ?>" /></div>
                <div class="col-md-3"><label class="form-label">Disclaimer URL</label><input class="form-control" name="disclaimer_page_url" value="<?php echo $h($ui["disclaimer_page_url"]); ?>" /></div>
                <div class="col-md-3"><label class="form-label">Be A Reseller URL</label><input class="form-control" name="reseller_page_url" value="<?php echo $h($ui["reseller_page_url"]); ?>" /></div>
                <div class="col-md-3"><label class="form-label">Offer Page URL</label><input class="form-control" name="offer_page_url" value="<?php echo $h($ui["offer_page_url"]); ?>" /></div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header fw-bold">Top Announcement Tickers (3 Marquee Strips)</div>
            <div class="card-body row g-3">
                <div class="col-md-12">
                    <label><input type="checkbox" name="show_tickers" value="1" <?php echo $ui["show_tickers"] ? "checked" : ""; ?> /> Show Top Announcement Tickers</label>
                </div>
                <div class="col-md-9"><label class="form-label">Ticker 1 Text</label><input class="form-control" name="ticker1_text" value="<?php echo $h($ui["ticker1_text"]); ?>" /></div>
                <div class="col-md-3"><label class="form-label">Ticker 1 Color</label><input class="form-control" name="ticker1_bg" value="<?php echo $h($ui["ticker1_bg"]); ?>" /></div>
                <div class="col-md-9"><label class="form-label">Ticker 2 Text</label><input class="form-control" name="ticker2_text" value="<?php echo $h($ui["ticker2_text"]); ?>" /></div>
                <div class="col-md-3"><label class="form-label">Ticker 2 Color</label><input class="form-control" name="ticker2_bg" value="<?php echo $h($ui["ticker2_bg"]); ?>" /></div>
                <div class="col-md-9"><label class="form-label">Ticker 3 Text</label><input class="form-control" name="ticker3_text" value="<?php echo $h($ui["ticker3_text"]); ?>" /></div>
                <div class="col-md-3"><label class="form-label">Ticker 3 Color</label><input class="form-control" name="ticker3_bg" value="<?php echo $h($ui["ticker3_bg"]); ?>" /></div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header fw-bold">Homepage Hero &amp; 8 Feature Cards</div>
            <div class="card-body row g-3">
                <div class="col-md-6"><label><input type="checkbox" name="show_hero" value="1" <?php echo $ui["show_hero"] ? "checked" : ""; ?> /> Show Hero Banner</label></div>
                <div class="col-md-6"><label><input type="checkbox" name="show_features" value="1" <?php echo $ui["show_features"] ? "checked" : ""; ?> /> Show 8 Feature Cards</label></div>
                <div class="col-md-4"><label class="form-label">Hero Badge</label><input class="form-control" name="hero_badge" value="<?php echo $h($ui["hero_badge"]); ?>" /></div>
                <div class="col-md-8"><label class="form-label">Hero Title</label><input class="form-control" name="hero_title" value="<?php echo $h($ui["hero_title"]); ?>" /></div>
                <div class="col-md-12"><label class="form-label">Hero Subtitle</label><input class="form-control" name="hero_subtitle" value="<?php echo $h($ui["hero_subtitle"]); ?>" /></div>
                <div class="col-md-4"><label class="form-label">Hero Button Text</label><input class="form-control" name="hero_btn_text" value="<?php echo $h($ui["hero_btn_text"]); ?>" /></div>
                <div class="col-md-8"><label class="form-label">Hero Button URL</label><input class="form-control" name="hero_btn_url" value="<?php echo $h($ui["hero_btn_url"]); ?>" /></div>
                <div class="col-md-6"><label class="form-label">Features Heading</label><input class="form-control" name="features_heading" value="<?php echo $h($ui["features_heading"]); ?>" /></div>
                <div class="col-md-6"><label class="form-label">Features Subheading</label><input class="form-control" name="features_sub" value="<?php echo $h($ui["features_sub"]); ?>" /></div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header fw-bold">Dashboard Widgets &amp; Footer Controls</div>
            <div class="card-body row g-2">
                <div class="col-md-4"><label><input type="checkbox" name="show_dashboard_2fa" value="1" <?php echo $ui["show_dashboard_2fa"] ? "checked" : ""; ?> /> 2FA Disabled Banner</label></div>
                <div class="col-md-4"><label><input type="checkbox" name="show_dashboard_balances" value="1" <?php echo $ui["show_dashboard_balances"] ? "checked" : ""; ?> /> Balance &amp; Receipt Cards</label></div>
                <div class="col-md-4"><label><input type="checkbox" name="show_dashboard_orders" value="1" <?php echo $ui["show_dashboard_orders"] ? "checked" : ""; ?> /> Order Stats &amp; Progress Bars</label></div>
                <div class="col-md-4"><label><input type="checkbox" name="show_dashboard_announcements" value="1" <?php echo $ui["show_dashboard_announcements"] ? "checked" : ""; ?> /> Announcements Widget</label></div>
                <div class="col-md-4"><label><input type="checkbox" name="show_android_btn" value="1" <?php echo $ui["show_android_btn"] ? "checked" : ""; ?> /> Android App Button</label></div>
                <div class="col-md-4"><label><input type="checkbox" name="show_floating_help" value="1" <?php echo $ui["show_floating_help"] ? "checked" : ""; ?> /> Floating Telegram Help Widget</label></div>
                <div class="col-md-4"><label><input type="checkbox" name="show_footer_newsletter" value="1" <?php echo $ui["show_footer_newsletter"] ? "checked" : ""; ?> /> Footer Newsletter Column</label></div>
                <div class="col-md-4"><label><input type="checkbox" name="show_payment_badges" value="1" <?php echo $ui["show_payment_badges"] ? "checked" : ""; ?> /> Footer Payment Badges</label></div>
                <div class="col-md-12 mt-2"><label class="form-label">Footer Copyright Text</label><input class="form-control" name="copyright_text" value="<?php echo $h($ui["copyright_text"]); ?>" /></div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary px-4">Save HalabTech Theme Settings</button>
    </form>
</div>
<?php
$fileverioncheck = "6.1.0";
