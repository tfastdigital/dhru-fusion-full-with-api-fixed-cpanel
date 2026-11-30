<?php
if (!isset($_SESSION["adminid"])) {
    exit;
}
if (!$_ff_onSUBMIT_FILTER && !$p) {
    include "serverservice.head.php";
}
echo "<div id=\"tabcontent\"> ";
if ($defaultpage) {
    include $defaultpage;
} else {
    include "serverservice.list.php";
}
echo "  </div>  ";
$fileverioncheck = "6.1.0";

?>