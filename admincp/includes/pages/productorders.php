<?php
//licince\reqaddon("E-commerce");
include "productsorder.head.php";
echo "    <div id=\"tabcontent\"> ";
if ($laoddefaultpage) {
    include $laoddefaultpage;
    $laoddefaultpage = NULL;
} else {
    include "productsorder.pending.php";
}
echo "  </div>\n";
$fileverioncheck = "6.1.0";

?>