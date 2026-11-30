<?php
if (!isset($_SESSION["adminid"])) {
    exit;
}
include "testimonial.head.php";
echo "<div id=\"tabcontent\"> ";
if ($laoddefaultpage) {
    include $laoddefaultpage;
    $laoddefaultpage = NULL;
} else {
    include "listtestimonial.php";
}
echo " </div>\n";
$fileverioncheck = "6.1.0";

?>