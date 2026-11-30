<?php
function CheckLincense($licensekey = "", $localkey = "", $forcechk = false)
{
    return [
        "status" => "Active",
        "registeredname" => "Self-Hosted",
        "productname" => "Dhru Fusion",
        "checkdate" => date("Ymd"),
    ];
}
