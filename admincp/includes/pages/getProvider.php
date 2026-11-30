<?php
define("DEFINE_MY_ACCESS", true);
define("DEFINE_DHRU_FILE", true);
define("ADMIN", true);
require_once "../../../comm.php";
require_once "imeiservice.fun.inc.php";
echo getProviderDropdown($cid, "", $serviceid, "providerId2");

?>