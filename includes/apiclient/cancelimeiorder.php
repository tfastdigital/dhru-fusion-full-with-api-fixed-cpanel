<?php
defined("DEFINE_MY_ACCESS") || exit("<h1 style=\"color: #C00; text-align: center;\"><strong>Restricted Access</strong></h1>");
$checkParameter[] = "ID";
$apiresults = checkParameters($checkParameter);
$parameters = $apiresults;
require ROOTDIR . "/includes/imeiservices.fun.php";
$oid = descape($parameters["ID"]);
$cancelorderid = md5($oid);
if (cancelOrderIMEI($cancelorderid)) {
    $apiresults["SUCCESS"] = $lng_languag["ordercancel"];
} else {
    $apiresults["ERROR"] = $lng_languag["alreadycanceled"];
}
echo " ";

?>