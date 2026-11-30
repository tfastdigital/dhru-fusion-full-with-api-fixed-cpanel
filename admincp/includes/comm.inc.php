<?php
namespace Licnce;

class Licince
{
}

function mainChk51($licensekey = "", $localkey = "", $forcechk = false, $checksum = false)
{
    return [
        "status" => "Active",
        "item_id" => "",
        "registration_date" => date("Y-m-d"),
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
        "_lickey" => $licensekey ?: "STANDALONE",
    ];
}
