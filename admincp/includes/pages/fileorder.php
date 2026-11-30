<?php
if (!isset($_SESSION["adminid"])) {
    exit;
}
include "fileorder.head.php";
echo "\n\n<div id=\"tabcontent\"> ";
if ($laoddefaultpage) {
    include $laoddefaultpage;
} else {
    include "fileorder.new.php";
}
echo "  </div>\n";
$fileverioncheck = "6.1.0";

?>