<?php
namespace licince;

class licince
{
}

function mainChk($licensekey = "", $localkey = "", $forcechk = false, $checksum = false)
{
    return [
        "status" => "Active",
        "item_id" => "",
        "registration_date" => date("Y-m-d"),
        "addons" => [],
        "version" => ["release" => "8.1"],
        "_lickey" => $licensekey ?: "STANDALONE",
    ];
}
