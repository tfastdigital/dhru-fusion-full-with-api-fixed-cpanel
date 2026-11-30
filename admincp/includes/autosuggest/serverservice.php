<?php
include "autosuggest.fun.php";
if (!$_SESSION["adminid"]) {
    exit;
}
autoSuggestoutput("SELECT `id`,`service_name` as username FROM `tbl_server_log` WHERE `service_name` LIKE '" . $input . "%'");

?>