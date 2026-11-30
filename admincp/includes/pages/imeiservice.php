<?php
if (!isset($_SESSION["adminid"])) {
    exit;
}
if (!$_ff_onSUBMIT_FILTER && !$p) {
    include "imeiservice.head.php";
}
if (!$p) {
    echo "<div id=\"tabcontent\"> ";
}
if ($defaultpage) {
    include $defaultpage;
} else {
    include "imeiservice.list.php";
}
echo "  </div>\n";
$fileverioncheck = "6.1.0";

?>