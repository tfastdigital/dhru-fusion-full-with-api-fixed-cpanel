<?php
if (!isset($_SESSION["adminid"])) {
    exit;
}
include "utilities.system.head.php";
echo " \n<div id=\"tabcontent\"> ";
if ($loaddefaultpage) {
    include $loaddefaultpage;
} else {
    include "utilities.systemsummary.php";
}
echo "  </div>\n";
$fileverioncheck = "6.1.0";

?>