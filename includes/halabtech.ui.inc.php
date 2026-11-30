<?php
if (!function_exists("getHalabtechUISettings")) {
    function getHalabtechUISettings()
    {
        $defaults = [
            "enabled" => 1,
            "brand_name" => "HALABTECH SERVER",
            "support_email" => "info@halabtech.com",
            "telegram_url" => "https://telegram.me/HTSupport",
            "whatsapp_url" => "",
            "firmware_url" => "https://support.halabtech.com/",
            "android_app_url" => "https://play.google.com/store",
            "show_navbar_halabtech_links" => 1,
            "payment_page_url" => "pages/Payment",
            "disclaimer_page_url" => "pages/Disclaimer",
            "reseller_page_url" => "pages/DISTRIBUTOR",
            "offer_page_url" => "pages/Offer",
            "show_tickers" => 1,
            "ticker1_text" => "Welcome to our GSM & Server Platform — Instant Automated IMEI, FRP & Server Services 24/7!",
            "ticker1_bg" => "#dc185f",
            "ticker2_text" => "Fast & Reliable Reseller Pricing — Add Funds Instantly & Track Orders Live!",
            "ticker2_bg" => "#fbc200",
            "ticker3_text" => "Need Help? Join our Official Telegram Support Channel for Live Updates & Tool Activations.",
            "ticker3_bg" => "#01abbe",
            "show_hero" => 1,
            "hero_badge" => "2026 Special Offer",
            "hero_title" => "Trusted Distributor of Mobile Solutions & Software Tools",
            "hero_subtitle" => "Instant IMEI, FRP, Remote Control, Server Credits, and Digital Activations with automated API delivery.",
            "hero_btn_text" => "Place An Order",
            "hero_btn_url" => "resellerplaceorder/imei",
            "show_features" => 1,
            "features_heading" => "Why Choose Our Server?",
            "features_sub" => "Trusted Distributor of the Best Mobile Phone Solutions and Software Tools",
            "show_dashboard_2fa" => 1,
            "show_dashboard_balances" => 1,
            "show_dashboard_orders" => 1,
            "show_dashboard_announcements" => 1,
            "show_android_btn" => 1,
            "show_floating_help" => 1,
            "show_footer_newsletter" => 1,
            "show_payment_badges" => 1,
            "copyright_text" => "© " . date("Y") . " All rights reserved.",
        ];
        if (function_exists("dquery")) {
            $res = dquery("SELECT `value` FROM `tbl_configer` WHERE `attribute`='halabtech_ui' LIMIT 1");
            if ($res instanceof \mysqli_result && ($row = mysqli_fetch_assoc($res))) {
                $saved = @json_decode((string) $row["value"], true);
                if (is_array($saved)) {
                    return array_merge($defaults, $saved);
                }
            }
        }
        return $defaults;
    }
}
