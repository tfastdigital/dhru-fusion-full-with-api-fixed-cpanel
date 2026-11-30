<?php
if (!isset($_SESSION["adminid"])) {
    exit;
}
include "editsupplier.head.php";
echo "\n<div id=\"tabcontent\"> ";
if ($defaultloadpage) {
    include $defaultloadpage;
} else {
    include "editsupplier.overview.php";
}
echo "  </div>";
$fileverioncheck = "6.1.0";

?>