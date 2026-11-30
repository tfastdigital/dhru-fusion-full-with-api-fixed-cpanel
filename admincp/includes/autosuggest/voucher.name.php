<?php
include "autosuggest.fun.php";
if (!$_SESSION["adminid"]) {
    exit;
}
autoSuggestoutput("SELECT `id`,DECODE(code,'9486') as code FROM `tbl_voucher` WHERE `code` LIKE '" . $input . "%'");

?>