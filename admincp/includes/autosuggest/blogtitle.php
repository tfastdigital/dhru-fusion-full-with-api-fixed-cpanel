<?php
include "autosuggest.fun.php";
if (!$_SESSION["adminid"]) {
    exit;
}
autoSuggestoutput("SELECT `id`,`title` as username FROM `tbl_blogposts` WHERE `title` LIKE '" . $input . "%'");

?>