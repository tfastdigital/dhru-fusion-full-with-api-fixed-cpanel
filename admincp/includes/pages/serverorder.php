<?php
include "serverorder.head.php";
echo "\n\n<div id=\"tabcontent\"> ";
if ($laoddefaultpage) {
    include $laoddefaultpage;
} else {
    include "serverorder.new.php";
}
echo "  </div>\n";
$fileverioncheck = "6.1.0";

?>