<?php
defined("DEFINE_MY_ACCESS") || exit("<h1 style=\"color: #C00; text-align: center;\"><strong>Restricted Access</strong></h1>");
$checkParameter[] = "ID";
$apiresults = checkParameters($checkParameter);
$parameters = $apiresults;
require ROOTDIR . "/includes/imeiservices.fun.php";
$oid = descape($parameters["ID"]);
$cancelorderid = md5(trim($oid));
if (verifyOrderIMEI($cancelorderid)) {
    $apiresults["SUCCESS"] = "Order sent for verification";
} else {
    $apiresults["ERROR"] = "Order not sent for verification !";
}
echo " ";

?>