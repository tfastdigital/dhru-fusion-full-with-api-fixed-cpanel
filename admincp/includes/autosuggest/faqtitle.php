<?php
include "autosuggest.fun.php";
if (!$_SESSION["adminid"]) {
    exit;
}
autoSuggestoutput("SELECT `id`,`title` FROM `tbl_FAQ` WHERE `title` LIKE '" . $input . "%'");

?>