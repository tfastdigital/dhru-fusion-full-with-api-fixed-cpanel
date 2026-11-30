<?php
define("DEFINE_MY_ACCESS", true);
define("DEFINE_DHRU_FILE", true);
define("CLIENT", true);
define("SSLON", true);
require "../comm.php";
require "../includes/fun.inc.php";
require "../includes/client.area.inc.php";
installclient($pagetitle, $pageicon, $breadcrumbnav);
$serviceid = preg_replace("/[^0-9\\-a-zA-Z]/i", "", $serviceid);
if ($data = mysqli_fetch_assoc(dquery("SELECT `info` FROM `tbl_services_file` WHERE md5(id)='" . $serviceid . "'"))) {
    echo html_entity_decode($data["info"]);
}

?>