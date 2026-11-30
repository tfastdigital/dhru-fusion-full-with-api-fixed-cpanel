<?php
if (!isset($_SESSION["adminid"])) {
    exit;
}
include "knowledgebase.head.php";
echo " \n<div id=\"tabcontent\"> ";
if ($loaddefaultpage) {
    include $loaddefaultpage;
} else {
    include "knowledgebase.php";
}
echo "  </div>\n";
$fileverioncheck = "6.1.0";

?>