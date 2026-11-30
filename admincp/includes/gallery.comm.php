<?php
namespace licince;

require_once "fun.inc.php";

class licince
{
}

function getLicenseDetails($call_from_internal = false, $force_check = false)
{
    global $licinfo;
    $licinfo = [
        "status" => "Active",
        "item_id" => "",
        "registration_date" => date("Y-m-d"),
        "product_token" => "NO-LICENSE-MODE",
        "addons" => [
            ["name" => "White Label", "status" => "Active", "billingcycle" => "One Time", "next_due_date" => "2099-12-31"],
            ["name" => "Messenger Notification", "status" => "Active", "billingcycle" => "One Time", "next_due_date" => "2099-12-31"],
            ["name" => "E-commerce", "status" => "Active", "billingcycle" => "One Time", "next_due_date" => "2099-12-31"],
            ["name" => "Remove Branding", "status" => "Active", "billingcycle" => "One Time", "next_due_date" => "2099-12-31"],
            ["name" => "Reseller Store", "status" => "Active", "billingcycle" => "One Time", "next_due_date" => "2099-12-31"],
            ["name" => "Support and Maintenance", "status" => "Active", "billingcycle" => "One Time", "next_due_date" => "2099-12-31"],
            ["name" => "Live Chat", "status" => "Active", "billingcycle" => "One Time", "next_due_date" => "2099-12-31"],
            ["name" => "SMS", "status" => "Active", "billingcycle" => "One Time", "next_due_date" => "2099-12-31"],
            ["name" => "POS", "status" => "Active", "billingcycle" => "One Time", "next_due_date" => "2099-12-31"],
            ["name" => "Mobile Edition", "status" => "Active", "billingcycle" => "One Time", "next_due_date" => "2099-12-31"],
        ],
        "version" => ["release" => "8.1"],
    ];
    return $licinfo;
}

function updateLicenseLocalKey($product_token)
{
    return "NO-LICENSE-MODE";
}

function updateLicensePublicKeys()
{
    return "NO-LICENSE-MODE";
}

function mainChd19k521($licensekey = "", $localkey = "", $forcechk = false, $checksum = false)
{
    return [
        "status" => "Active",
        "checksum" => base64_encode("{}"),
        "_lickey" => $licensekey ?: "NO-LICENSE-MODE",
    ];
}

function mainChd19k521_old($licensekey = "", $localkey = "", $forcechk = false, $checksum = false)
{
    return mainChd19k521($licensekey, $localkey, $forcechk, $checksum);
}

function checkSupport()
{
    return true;
}

function reqaddon($reqAddon, $retun = false)
{
    return true;
}

function chkLite($service = "IMEI")
{
    return true;
}

function chkLitePlus()
{
    return true;
}
