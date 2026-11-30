<?php
include "autosuggest.fun.php";
if (!$_SESSION["adminid"]) {
    exit;
}
autoSuggestoutput("SELECT `id`,`service_name` as username FROM `tbl_services_imei` WHERE `service_name` LIKE '%" . $input . "%' and useasserver=0");

?>