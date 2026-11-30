<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
require_once "../includes/currency.fun.php";
$mgs = getCurrencyRates();
logActivityGlobal("Currency Rate Auto : \n\n " . $msg, "currency", "", "admin");
echo "reload: " . $mgs . " ";

?>