<?php
define("DEFINE_MY_ACCESS", true);
define("DEFINE_DHRU_FILE", true);
include "../../../comm.php";
require ROOTDIR . "/includes/fun.inc.php";
include ROOTDIR . "/includes/gateway.fun.php";
include ROOTDIR . "/includes/invoice.fun.php";
$GATEWAY = loadGatewayModule("webmoney");
$ReturnBody = file_get_contents("php://input");
logTransaction("webmoney", $ReturnBody, "Received", "", "", $_POST["custom"]);

?>