<?php
include "autosuggest.fun.php";
if (!$_SESSION["adminid"]) {
    exit;
}
autoSuggestoutput("SELECT `id`,`username` FROM `tblUsers` WHERE `username` LIKE '" . $input . "%'");

?>