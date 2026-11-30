<?php
if (!isset($_SESSION["adminid"])) {
    exit;
}
include "admin.head.php";
echo " <div id=\"tabcontent\"> ";
if ($page == "adminroles") {
    include "adminroles.php";
} else {
    if ($loaddefault) {
        include $loaddefault;
    } else {
        include "adminlist.php";
    }
}
echo "  </div>\n";
$fileverioncheck = "6.1.0";

?>