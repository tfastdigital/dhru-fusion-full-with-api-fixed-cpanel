<?php
include "autosuggest.fun.php";
if (!$_SESSION["adminid"]) {
    exit;
}
autoSuggestoutput("SELECT `id`,`username` FROM `tbl_admin` WHERE `username` LIKE '" . $input . "%'");

?>