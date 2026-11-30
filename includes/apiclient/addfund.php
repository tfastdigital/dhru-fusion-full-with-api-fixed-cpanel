<?php
defined("DEFINE_MY_ACCESS") || exit("<h1 style=\"color: #C00; text-align: center;\"><strong>Restricted Access</strong></h1>");
$AccoutInfo["minimum"] = $config["AddFundsMinimum"];
$AccoutInfo["maximum"] = $config["AddFundsMaximum"];
$AccoutInfo["balance"] = $config["AddFundsMaximumBalance"];
if (!function_exists(getGateways)) {
    include ROOTDIR . "/includes/gateway.fun.php";
}
$gateways = getGateways();
$apiresults["SUCCESS"][] = ["DETAILS" => $AccoutInfo, "GATEWAY" => $gateways];

?>