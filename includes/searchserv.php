<?php
define("DEFINE_MY_ACCESS", true);
define("DEFINE_DHRU_FILE", true);
define("CLIENT", true);
define("SSLON", true);
require "../comm.php";
require "fun.inc.php";
require "client.area.inc.php";
installclient($pagetitle, $pageicon, $breadcrumbnav);
if ($debug) {
    echo "debug:";
}
require "imeiservices.fun.php";
$tempalte_ver["imeiservicelist"] = getIMEIServices("", "c81e728d9d4c2f636f067f89cc14862c");
$tempalte_ver["imeiservicegroup"] = getIMEIServiceGroup();

?>