<?php
include "autosuggest.fun.php";
if (!$_SESSION["adminid"]) {
    exit;
}
autoSuggestoutput("SELECT `id`,`group_name` FROM `tbl_admin_access_group` WHERE `group_name` LIKE '%" . $input . "%'");

?>