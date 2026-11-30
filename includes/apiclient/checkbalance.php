<?php
defined("DEFINE_MY_ACCESS") || exit("<h1 style=\"color: #C00; text-align: center;\"><strong>Restricted Access</strong></h1>");
$checkParameter[] = "FUND";
$apiresults = checkParameters($checkParameter);
if ($config["AddFundsMaximumBalance"] <= $UserDetails["credit"]["credit"] + $apiresults["FUND"]) {
    $apiresults["ERROR"][] = ["message" => "Check your credit limit"];
} else {
    $apiresults["SUCCESS"][] = ["message" => "Allow to add balance"];
}

?>